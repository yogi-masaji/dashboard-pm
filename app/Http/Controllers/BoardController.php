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

        // [BARU] Menambahkan daftar unit default saat board dibuat
        $defaultUnits = ['pcs', 'time', 'set', 'meter', 'unit', 'titik', 'pkg'];

        $boardData = [
            'divisions' => [],
            'timeline' => [],
            'labels' => $defaultLabels,
            'units' => $defaultUnits // Menyimpan daftar unit
        ];


        foreach ($divisions as $division) {
            $boardData['divisions'][] = [
                'id_division' => $division->id_division,
                'division' => $division->division,
                // Create new lists with unique IDs for each division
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

        $userDivision = $user->division;
        $filteredDivisions = array_filter($boardData['divisions'], function ($division) use ($userDivision) {
            return $division['division'] === $userDivision;
        });

        $responseData = [
            'id' => $board->id,
            'name' => $board->name,
            'created_by' => $board->created_by,
            'data' => [
                'divisions' => array_values($filteredDivisions),
                'labels' => $boardData['labels'] ?? [],
                'units' => $boardData['units'] ?? [], // [BARU] Kirim data unit ke frontend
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
        // Cukup kembalikan data board apa adanya.
        // Frontend akan menangani data mentah ini untuk Gantt.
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

        if (isset($clientData['divisions']) && count($clientData['divisions']) > 0) {
            $clientDivisionData = $clientData['divisions'][0];
            $userDivisionName = $clientDivisionData['division'];

            $divisionIndex = -1;
            foreach ($serverData['divisions'] as $key => $division) {
                if ($division['division'] === $userDivisionName) {
                    $divisionIndex = $key;
                    break;
                }
            }

            if ($divisionIndex !== -1) {
                $serverData['divisions'][$divisionIndex]['lists'] = $clientDivisionData['lists'];
            }
        }

        if (isset($clientData['labels'])) {
            $serverData['labels'] = $clientData['labels'];
        }

        // [BARU] Update data unit jika ada perubahan
        if (isset($clientData['units'])) {
            $serverData['units'] = $clientData['units'];
        }

        $board->data = $serverData;
        $board->save();

        $responseData = $board->toArray();
        $userDivision = $user->division;

        $filteredDivisions = array_filter($responseData['data']['divisions'], function ($division) use ($userDivision) {
            return $division['division'] === $userDivision;
        });

        $responseData['data']['divisions'] = array_values($filteredDivisions);
        $responseData['data']['units'] = $serverData['units'] ?? []; // [BARU] Pastikan unit terkirim kembali

        return response()->json($responseData);
    }


    /**
     * Store a new card in a specific list.
     */
    public function storeCard(Request $request, Board $board, $listId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'division_id' => 'required|integer',
            'qty' => 'nullable|numeric',      // [BARU] Validasi untuk qty
            'unit' => 'nullable|string|max:50' // [BARU] Validasi untuk unit
        ]);

        $data = $board->data;
        $divisionFound = false;
        $listFound = false;

        $newCard = [
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'description' => '',
            'qty' => $validated['qty'] ?? null,   // [BARU] Simpan qty
            'unit' => $validated['unit'] ?? null, // [BARU] Simpan unit
            'members' => [],
            'labels' => [],
            'start_date' => null,
            'due_date' => null,
            'progress' => 0, // Inisialisasi progress
            'is_completed' => false,
            'comments' => [],
            'activities' => [
                [
                    'user' => Auth::user()->name,
                    'text' => 'created this card.',
                    'timestamp' => now()->toIso8601String(),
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
            if ($user->role !== 'Manajer' && $user->division !== $division['division']) {
                // Skip divisi lain jika bukan Manajer.
                // Pengecekan otorisasi utama ada di frontend, ini sbg pengaman.
                // Timeline akan memvalidasi ini di client-side.
            }

            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;

                        // Pengecekan otorisasi yang lebih ketat
                        if ($user->role !== 'Manajer' && $user->division !== $division['division']) {
                            return response()->json(['message' => 'Unauthorized to edit this card.'], 403);
                        }

                        // Update semua field yang ada di request
                        foreach ($request->all() as $key => $value) {
                            // Validasi khusus untuk progress dan qty
                            if ($key === 'progress' || $key === 'qty') {
                                $card[$key] = is_numeric($value) ? $value : null;
                            } else {
                                $card[$key] = $value;
                            }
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
}
