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

        $boardData = [
            'divisions' => [],
            'timeline' => [],
            'labels' => $defaultLabels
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
     * Display the specified resource.
     * Filters board data based on user's role and division.
     */
    public function show($id)
    {
        $board = Board::findOrFail($id);
        $user = Auth::user();
        $boardData = $board->data;

        if ($user->role === 'Manajer') {
            return response()->json($board);
        }

        $userDivision = $user->division;
        $filteredDivisions = array_filter($boardData['divisions'], function ($division) use ($userDivision) {
            return $division['division'] === $userDivision;
        });

        // Ensure labels are always included
        if (!isset($boardData['labels'])) {
            $boardData['labels'] = [];
        }

        $responseData = [
            'id' => $board->id,
            'name' => $board->name,
            'created_by' => $board->created_by,
            'data' => [
                'divisions' => array_values($filteredDivisions),
                'timeline' => $boardData['timeline'] ?? [],
                'labels' => $boardData['labels'],
            ],
            'created_at' => $board->created_at,
            'updated_at' => $board->updated_at,
        ];

        return response()->json($responseData);
    }

    /**
     * Update the entire board's data structure.
     * Primarily used for drag-and-drop state persistence and label management.
     */
    public function update(Request $request, $id)
    {
        $board = Board::findOrFail($id);
        $user = Auth::user();
        $clientData = $request->input('data');
        $serverData = $board->data;

        if ($user->role === 'Manajer') {
            // A manager can overwrite the entire board data.
            $board->data = $clientData;
        } else {
            // For non-managers, merge changes to prevent data loss of other divisions.
            // The client will only send data for their own division.
            if (isset($clientData['divisions']) && count($clientData['divisions']) > 0) {
                $clientDivisionData = $clientData['divisions'][0];
                $userDivisionName = $clientDivisionData['division'];

                // Find the index of the user's division in the full server data.
                $divisionIndex = -1;
                foreach ($serverData['divisions'] as $key => $division) {
                    if ($division['division'] === $userDivisionName) {
                        $divisionIndex = $key;
                        break;
                    }
                }

                // If the division exists on the server, update it.
                if ($divisionIndex !== -1) {
                    // Only update the lists within that division, as this is what drag-and-drop affects.
                    $serverData['divisions'][$divisionIndex]['lists'] = $clientDivisionData['lists'];
                }
            }

            // Also handle potential label updates.
            if (isset($clientData['labels'])) {
                $serverData['labels'] = $clientData['labels'];
            }

            // Assign the merged data back to the board.
            $board->data = $serverData;
        }


        $board->save();

        // Return the full board data for managers, or filtered for others
        if ($user->role === 'Manajer') {
            return response()->json($board);
        } else {
            // Re-filter the data before sending it back to the user
            $userDivision = $user->division;
            $filteredDivisions = array_filter($board->data['divisions'], function ($division) use ($userDivision) {
                return $division['division'] === $userDivision;
            });
            $board->data['divisions'] = array_values($filteredDivisions);
            return response()->json($board);
        }
    }


    /**
     * Store a new card in a specific list.
     */
    public function storeCard(Request $request, Board $board, $listId)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'division_id' => 'required|integer'
        ]);

        $data = $board->data;
        $divisionFound = false;
        $listFound = false;

        $newCard = [
            'id' => (string) Str::uuid(),
            'title' => $validated['title'],
            'description' => '',
            'members' => [],
            'labels' => [],
            'start_date' => null,
            'due_date' => null,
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
     * This is more efficient than updating the whole board for minor changes.
     */
    public function updateCard(Request $request, Board $board, $cardId)
    {
        $user = Auth::user();
        $data = $board->data;
        $cardFound = false;

        foreach ($data['divisions'] as &$division) {
            // A non-manager can only edit cards in their own division.
            if ($user->role !== 'Manajer' && $user->division !== $division['division']) {
                continue;
            }

            foreach ($division['lists'] as &$list) {
                foreach ($list['cards'] as &$card) {
                    if ($card['id'] == $cardId) {
                        $cardFound = true;

                        // Dynamically update fields that are present in the request.
                        // This is more robust as it adds keys if they don't exist.
                        foreach ($request->all() as $key => $value) {
                            $card[$key] = $value;
                        }

                        // Break out of all loops once the card is found and updated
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

        // Find the updated card to return it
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
