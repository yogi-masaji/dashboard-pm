<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BoardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // For simplicity, all users can see all board names.
        // Authorization for viewing content is handled in the show() method.
        $boards = Board::latest()->get(['id', 'name']);
        return response()->json($boards);
    }

    /**
     * Get all relevant users, grouped by division for the member assignment feature.
     */
    public function getUsersByDivision()
    {
        $users = User::where('role', '!=', 'Manajer')
            ->select('id', 'name', 'division')
            ->get()
            ->groupBy('division');

        return response()->json($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->role !== 'Manajer') {
            return response()->json(['message' => 'Only Managers can create boards.'], 403);
        }

        $request->validate(['name' => 'required|string|max:255']);

        $divisions = Division::all();

        $defaultLabels = [
            ['id' => 'label-' . Str::uuid(), 'name' => 'Enhancement', 'color' => '#3b82f6'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Documentation', 'color' => '#8b5cf6'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Bug', 'color' => '#ef4444'],
            ['id' => 'label-' . Str::uuid(), 'name' => 'Feature', 'color' => '#10b981']
        ];

        $defaultUnits = ['pcs', 'time', 'set', 'meter', 'unit', 'titik', 'pkg'];

        $boardData = [
            'divisions' => [],
            'timeline' => [],
            'labels' => $defaultLabels,
            'units' => $defaultUnits
        ];


        foreach ($divisions as $division) {
            $boardData['divisions'][] = [
                'id_division' => $division->id_division,
                'division' => $division->division,
                'lists' => [
                    ['id' => "list-" . Str::uuid(), 'title' => 'To Do', 'cards' => []],
                    ['id' => "list-" . Str::uuid(), 'title' => 'In Progress', 'cards' => []],
                    ['id' => "list-" . Str::uuid(), 'title' => 'Done', 'cards' => []],
                ],
            ];
        }

        $board = Board::create([
            'name' => $request->name,
            'created_by' => Auth::id(),
            'data' => $boardData,
        ]);

        return response()->json($board, 201);
    }

    /**
     * Display the specified resource, filtered by user's division.
     */
    public function show($id)
    {
        $board = Board::findOrFail($id);
        $user = Auth::user();
        $boardData = $board->data;

        // [MODIFIKASI] Jika role adalah Manajer, tampilkan semua divisi. Jika tidak, filter berdasarkan divisi user.
        if ($user->role === 'Manajer') {
            $filteredDivisions = $boardData['divisions'];
        } else {
            $userDivision = $user->division;
            $filteredDivisions = array_filter($boardData['divisions'], function ($division) use ($userDivision) {
                return $division['division'] === $userDivision;
            });
        }

        $responseData = [
            'id' => $board->id,
            'name' => $board->name,
            'created_by' => $board->created_by,
            'data' => [
                'divisions' => array_values($filteredDivisions ?? []),
                'labels' => $boardData['labels'] ?? [],
                'units' => $boardData['units'] ?? [],
            ],
            'created_at' => $board->created_at,
            'updated_at' => $board->updated_at,
        ];

        return response()->json($responseData);
    }


    /**
     * [BARU] Display the full board resource without division filtering.
     * Diperlukan untuk Gantt Chart Timeline.
     */
    public function showFull($id)
    {
        $board = Board::findOrFail($id);
        return response()->json($board);
    }


    /**
     * Update the entire board's data structure.
     */
    public function update(Request $request, $id)
    {
        $board = Board::findOrFail($id);
        $user = Auth::user();
        $clientData = $request->input('data');
        $serverData = $board->data;

        // [MODIFIKASI] Manajer bisa update semua divisi, user biasa hanya divisi mereka
        if ($user->role === 'Manajer') {
            // Manajer dapat mengupdate seluruh struktur board (misal memindahkan card antar divisi)
            if (isset($clientData['divisions'])) {
                $serverData['divisions'] = $clientData['divisions'];
            }
        } else {
            // User biasa hanya bisa mengupdate list di dalam divisinya sendiri
            if (isset($clientData['divisions']) && count($clientData['divisions']) > 0) {
                $clientDivisionData = $clientData['divisions'][0];
                $userDivisionName = $clientDivisionData['division'];

                if ($user->division === $userDivisionName) {
                    $divisionIndex = -1;
                    foreach ($serverData['divisions'] as $key => $division) {
                        if ($division['division'] === $userDivisionName) {
                            $divisionIndex = $key;
                            break;
                        }
                    }
                    if ($divisionIndex !== -1) {
                        // Ganti data divisi yang spesifik
                        $serverData['divisions'][$divisionIndex] = $clientDivisionData;
                    }
                } else {
                    return response()->json(['message' => 'Unauthorized action.'], 403);
                }
            }
        }


        if (isset($clientData['labels'])) {
            $serverData['labels'] = $clientData['labels'];
        }

        if (isset($clientData['units'])) {
            $serverData['units'] = $clientData['units'];
        }

        $board->data = $serverData;
        $board->save();

        // Kembalikan data yang sudah di-refresh dan difilter lagi sesuai role
        return $this->show($id);
    }


    /**
     * Store a new card in a specific list.
     */
    public function storeCard(Request $request, Board $board, $listId)
    {
        // [MODIFIKASI] Validasi diperluas untuk menerima semua data dari modal
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'division_id' => 'required|integer',
            'qty' => 'nullable|numeric',
            'unit' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'members' => 'nullable|array',
            'labels' => 'nullable|array',
            'start_date' => 'nullable|date_format:Y-m-d',
            'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'progress' => 'nullable|integer|min:0|max:100',
            'priority' => 'nullable|string|in:urgent,high,normal,low', // [BARU] Validasi priority
        ]);

        $data = $board->data;
        $divisionFound = false;
        $listFound = false;

        // [MODIFIKASI] Objek kartu baru diisi dengan semua data tervalidasi
        $newCard = [
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? '',
            'qty' => $validated['qty'] ?? null,
            'unit' => $validated['unit'] ?? null,
            'members' => $validated['members'] ?? [],
            'labels' => $validated['labels'] ?? [],
            'start_date' => $validated['start_date'] ?? null,
            'due_date' => $validated['due_date'] ?? null,
            'progress' => $validated['progress'] ?? 0,
            'priority' => $validated['priority'] ?? null, // [BARU] Tambahkan priority
            'is_completed' => false,
            'comments' => [], // Komentar ditambahkan terpisah
            'checklist' => [], // [BARU] Tambahkan array checklist kosong
            'activities' => [
                [
                    'user' => Auth::user()->name,
                    'text' => 'created this card.',
                    'timestamp' => now()->toIso8601String(), // [PERBAIKAN] Typo: 801 -> 8601
                ]
            ],
        ];

        foreach ($data['divisions'] as &$division) {
            if ($division['id_division'] == $validated['division_id']) {
                $divisionFound = true;
                foreach ($division['lists'] as &$list) {
                    if ($list['id'] == $listId) {
                        $listFound = true;
                        array_push($list['cards'], $newCard);
                        break;
                    }
                }
                break;
            }
        }

        if (!$divisionFound || !$listFound) {
            return response()->json(['message' => 'List or Division not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($newCard, 201);
    }

    /**
     * Update a specific card's details (title, description, members, etc.).
     */
    public function updateCard(Request $request, Board $board, $cardId)
    {
        $user = Auth::user();
        $data = $board->data;
        $cardFound = false;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;

                        if ($user->role !== 'Manajer' && $user->division !== $division['division']) {
                            return response()->json(['message' => 'Unauthorized to edit this card.'], 403);
                        }

                        // [LOGIC BARU] Mencegah update manual progress untuk kartu perakitan
                        // ATAU jika kartu sudah memiliki checklist
                        $hasChecklist = isset($card['checklist']); // Cek apakah properti checklist ada
                        if ((Str::startsWith($card['title'], 'Perakitan Asset') || $hasChecklist) && $request->has('progress')) {
                            $requestData = $request->all();
                            unset($requestData['progress']); // Hapus progress dari request
                            $request->replace($requestData);
                        }

                        foreach ($request->all() as $key => $value) {
                            // [MODIFIKASI] Handle 'priority' saat null
                            if ($key === 'priority') {
                                $card[$key] = $value; // Terima null atau string
                            } elseif ($key === 'progress' || $key === 'qty') {
                                $card[$key] = is_numeric($value) ? $value : null;
                            } else {
                                $card[$key] = $value;
                            }
                        }

                        // [BARU] Inisialisasi checklist jika belum ada (misal saat menambah checklist pertama kali)
                        if ($request->has('checklist') && !isset($card['checklist'])) {
                            $card['checklist'] = $request->input('checklist');
                            // Langsung hitung progress saat checklist pertama kali dibuat
                            $this->recalculateCardProgress($card);
                        }

                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        $updatedCard = null;
        foreach ($board->data['divisions'] as $division) {
            foreach ($division['lists'] as $list) {
                foreach ($list['cards'] as $card) {
                    if ($card['id'] == $cardId) {
                        $updatedCard = $card;
                        break 3;
                    }
                }
            }
        }

        return response()->json($updatedCard);
    }

    /**
     * Add a comment to a card.
     */
    public function storeComment(Request $request, Board $board, $cardId)
    {
        $validated = $request->validate(['text' => 'required|string']);

        $data = $board->data;
        $cardFound = false;

        $newComment = [
            'id' => (string) Str::uuid(),
            'user' => Auth::user()->name,
            'text' => $validated['text'],
            'timestamp' => now()->toIso8601String(),
        ];

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;
                        if (!isset($card['comments'])) {
                            $card['comments'] = [];
                        }
                        array_unshift($card['comments'], $newComment);
                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($newComment, 201);
    }

    /**
     * [BARU] Delete a specific card.
     */
    public function destroyCard(Request $request, Board $board, $cardId)
    {
        $user = Auth::user();
        $data = $board->data;
        $cardFound = false;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as $key => $card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;

                        // Otorisasi: Hanya Manajer atau user dari divisi yg sama
                        if ($user->role !== 'Manajer' && $user->division !== $division['division']) {
                            return response()->json(['message' => 'Unauthorized to delete this card.'], 403);
                        }

                        // Hapus kartu dari array
                        array_splice($list['cards'], $key, 1);
                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json(['message' => 'Card deleted successfully.'], 200);
    }

    /**
     * [BARU] Update a specific comment.
     */
    public function updateComment(Request $request, Board $board, $cardId, $commentId)
    {
        $validated = $request->validate(['text' => 'required|string']);
        $user = Auth::user();
        $data = $board->data;
        $commentFound = false;
        $updatedComment = null;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        if (!isset($card['comments'])) {
                            continue;
                        }
                        foreach ($card['comments'] as &$comment) {
                            if ($comment['id'] == $commentId) {
                                $commentFound = true;

                                // Otorisasi: Hanya user yg buat komen
                                if ($comment['user'] !== $user->name) {
                                    return response()->json(['message' => 'Unauthorized to edit this comment.'], 403);
                                }

                                $comment['text'] = $validated['text'];
                                $updatedComment = $comment;
                                break 4;
                            }
                        }
                    }
                }
            }
        }

        if (!$commentFound) {
            return response()->json(['message' => 'Comment not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($updatedComment, 200);
    }

    /**
     * [BARU] Delete a specific comment.
     */
    public function destroyComment(Request $request, Board $board, $cardId, $commentId)
    {
        $user = Auth::user();
        $data = $board->data;
        $commentFound = false;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        if (!isset($card['comments'])) {
                            continue;
                        }
                        foreach ($card['comments'] as $key => &$comment) {
                            if ($comment['id'] == $commentId) {
                                $commentFound = true;

                                // Otorisasi: Manajer atau user yg buat komen
                                if ($user->role !== 'Manajer' && $comment['user'] !== $user->name) {
                                    return response()->json(['message' => 'Unauthorized to delete this comment.'], 403);
                                }

                                array_splice($card['comments'], $key, 1);
                                break 4;
                            }
                        }
                    }
                }
            }
        }

        if (!$commentFound) {
            return response()->json(['message' => 'Comment not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json(null, 204);
    }

    // --- [BARU] FUNGSI HELPER UNTUK CHECKLIST ---

    /**
     * Helper untuk menghitung ulang progress kartu berdasarkan checklist.
     */
    private function recalculateCardProgress(&$card)
    {
        if (isset($card['checklist']) && count($card['checklist']) > 0) {
            $totalItems = count($card['checklist']);
            $completedItems = 0;
            foreach ($card['checklist'] as $item) {
                // [MODIFIKASI] Hitung berdasarkan status 'complete'
                if (isset($item['status']) && $item['status'] === 'complete') {
                    $completedItems++;
                }
            }
            $card['progress'] = round(($completedItems / $totalItems) * 100);
        } else {
            // Jika checklist kosong (misal item terakhir dihapus), progress kembali ke 0
            $card['progress'] = 0;
        }
    }


    /**
     * [BARU] Tambah item checklist baru ke kartu.
     */
    public function storeChecklistItem(Request $request, Board $board, $cardId)
    {
        // [MODIFIKASI] Validasi untuk field baru
        $validated = $request->validate([
            'text' => 'required|string|max:255',
            'priority' => 'nullable|string|in:urgent,high,normal,low',
            'due_date' => 'nullable|date_format:Y-m-d',
        ]);

        $data = $board->data;
        $cardFound = false;
        $updatedCard = null;

        // [MODIFIKASI] Tambahkan field baru ke item
        $newItem = [
            'id' => (string) Str::uuid(),
            'text' => $validated['text'],
            'is_completed' => false,
            'status' => 'no_action', // [MODIFIKASI] Ubah default status menjadi 'no_action'
            'priority' => $validated['priority'] ?? null, // [BARU]
            'due_date' => $validated['due_date'] ?? null, // [BARU]
        ];

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;
                        if (!isset($card['checklist'])) {
                            $card['checklist'] = [];
                        }
                        array_push($card['checklist'], $newItem);
                        $this->recalculateCardProgress($card); // Hitung ulang progress
                        $updatedCard = $card;
                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($updatedCard); // Kembalikan kartu yg terupdate (termasuk progress baru)
    }

    /**
     * [BARU] Update item checklist (teks atau status).
     */
    public function updateChecklistItem(Request $request, Board $board, $cardId, $checklistItemId)
    {
        // [MODIFIKASI] Validasi untuk field baru
        $validated = $request->validate([
            'text' => 'nullable|string|max:255',
            'is_completed' => 'nullable|boolean',
            // [MODIFIKASI] Tambah validasi status 'no_action'
            'status' => 'nullable|string|in:no_action,pending,on_progress,complete',
            'priority' => 'nullable|string|in:urgent,high,normal,low',
            'due_date' => 'nullable|date_format:Y-m-d|nullable', // Izinkan null
        ]);

        $data = $board->data;
        $cardFound = false;
        $updatedCard = null;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;
                        if (isset($card['checklist'])) {
                            foreach ($card['checklist'] as &$item) {
                                if ($item['id'] == $checklistItemId) {

                                    if ($request->has('text')) {
                                        $item['text'] = $validated['text'];
                                    }
                                    if ($request->has('priority')) {
                                        $item['priority'] = $validated['priority'];
                                    }
                                    if ($request->has('due_date')) {
                                        $item['due_date'] = $validated['due_date'];
                                    }

                                    // [MODIFIKASI] Logika baru untuk Status dan is_completed
                                    if ($request->has('status')) {
                                        $item['status'] = $validated['status'];
                                        $item['is_completed'] = ($validated['status'] === 'complete');
                                    } elseif ($request->has('is_completed')) {
                                        // Handle toggle checkbox lama (jika masih ada)
                                        // Jika dicentang -> complete, jika tidak -> kembali ke no_action
                                        $item['is_completed'] = $validated['is_completed'];
                                        $item['status'] = $validated['is_completed'] ? 'complete' : 'no_action';
                                    }
                                    // [AKHIR MODIFIKASI]

                                    break;
                                }
                            }
                            $this->recalculateCardProgress($card); // Hitung ulang progress
                            $updatedCard = $card;
                        }
                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($updatedCard);
    }

    /**
     * [BARU] Hapus item checklist dari kartu.
     */
    public function destroyChecklistItem(Request $request, Board $board, $cardId, $checklistItemId)
    {
        $data = $board->data;
        $cardFound = false;
        $updatedCard = null;

        foreach ($data['divisions'] as &$division) {
            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;
                        if (isset($card['checklist'])) {
                            $card['checklist'] = array_values(array_filter($card['checklist'], function ($item) use ($checklistItemId) {
                                return $item['id'] != $checklistItemId;
                            }));
                            $this->recalculateCardProgress($card); // Hitung ulang progress
                            $updatedCard = $card;
                        }
                        break 3;
                    }
                }
            }
        }

        if (!$cardFound) {
            return response()->json(['message' => 'Card not found.'], 404);
        }

        $board->data = $data;
        $board->save();

        return response()->json($updatedCard);
    }
}
