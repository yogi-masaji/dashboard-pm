@extends('Kanban.app')

@section('title', 'Kanban Board')
@section('navbar-title', 'Board')

@push('styles')
    {{-- Library & CSS khusus untuk Kanban --}}
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
    <style>
        .header-actions {
            margin-left: 20px;
        }

        .add-card-form {
            display: none;
            padding: 5px;
            border-radius: 0 0 8px 8px;
        }

        .add-card-form textarea {
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 8px;
            margin-bottom: 8px;
            resize: vertical;
            min-height: 60px;
            box-sizing: border-box;
        }

        .add-card-form-details {
            display: flex;
            gap: 8px;
            margin-bottom: 8px;
        }

        .add-card-form-details .qty-input {
            width: 70px;
        }

        .add-card-form-details .unit-select {
            flex-grow: 1;
        }

        .add-card-form-actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .card-qty-unit {
            font-size: 12px;
            color: #4b5563;
            background-color: #e5e7eb;
            padding: 2px 8px;
            border-radius: 4px;
            font-weight: 500;
            white-space: nowrap;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-top: 8px;
        }

        .card-meta-right {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .ts-control {
            border-color: #dfe1e6 !important;
            border-radius: 4px !important;
            padding: 6px 10px !important;
            background-color: #fafbfc;
        }

        .ts-dropdown {
            z-index: 20;
        }

        .column {
            border-radius: 12px;
            overflow: hidden;
            width: 280px;
            /* [MODIFIKASI] Menetapkan lebar kolom yang konsisten */
            flex-shrink: 0;
            /* [MODIFIKASI] Mencegah kolom menyusut */
        }

        .column-title-wrapper {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .column-title-icon {
            flex-shrink: 0;
        }

        .column.to-do {
            background-color: #f1f5f9;
        }

        .column.to-do .column-header {
            color: #475569;
        }

        .column.in-progress {
            background-color: #e0f2fe;
        }

        .column.in-progress .column-header {
            color: #0369a1;
        }

        .column.done {
            background-color: #f0fdf4;
        }

        .column.done .column-header {
            color: #16a34a;
        }

        /* [BARU] Styles untuk Tampilan Manajer */
        .kanban-board {
            display: flex;
            gap: 16px;
            overflow-x: auto;
            /* Memungkinkan scroll horizontal */
            padding-bottom: 16px;
            /* Memberi ruang untuk scrollbar */
            align-items: flex-start;
            /* Jaga agar bagian atas wrapper sejajar */
        }

        .division-wrapper {
            flex-shrink: 0;
            /* Mencegah wrapper menyusut */
            display: flex;
            flex-direction: column;
            gap: 12px;
            background-color: #f8fafc;
            /* Warna latar belakang untuk membedakan */
            padding: 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .division-header {
            font-size: 16px;
            font-weight: 600;
            color: #1e293b;
            padding: 4px 8px;
            border-bottom: 2px solid #cbd5e1;
            margin-bottom: 4px;
        }

        .division-columns {
            display: flex;
            gap: 16px;
        }
    </style>
@endpush

@section('content')
    <div class="content-header">
        <h2 class="board-title" id="board-title">Loading...</h2>
    </div>
    <div class="header-actions">
        <div class="dropdown" id="view-switcher-dropdown">
            <button class="btn btn-primary dropdown-toggle">
                <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7"></rect>
                    <rect x="14" y="3" width="7" height="7"></rect>
                    <rect x="14" y="14" width="7" height="7"></rect>
                    <rect x="3" y="14" width="7" height="7"></rect>
                </svg>
                <span>Board</span>
                <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
            <div class="dropdown-menu">
                <a id="kanban-view-link" href="{{ route('kanban.view', ['board_id' => $board_id]) }}">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7"></rect>
                        <rect x="14" y="3" width="7" height="7"></rect>
                        <rect x="14" y="14" width="7" height="7"></rect>
                        <rect x="3" y="14" width="7" height="7"></rect>
                    </svg>
                    Board
                </a>
                <a id="timeline-view-link" href="{{ route('timeline.view', ['board_id' => $board_id]) }}">
                    <svg class="icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2">
                        </rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Timeline
                </a>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="kanban-board" id="kanban-board">
            {{-- Konten board akan dirender oleh JavaScript --}}
        </div>
    </div>

    <!-- Modal-modal tetap di sini karena spesifik untuk halaman Kanban -->
    <div id="createBoardModal" class="modal">
        <div class="modal-content" style="max-width: 400px; background: #f4f5f7; color: var(--text-dark);">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color);">
                <h3 class="modal-header-title">Create Board</h3>
                <button class="close-btn" style="color: #42526e;" onclick="closeModal('createBoardModal')">&times;</button>
            </div>
            <div class="modal-body" style="display:block;">
                <input type="text" class="input-field" id="newBoardName" placeholder="Enter board title..."
                    style="background: #fafbfc; border-color: var(--border-color); color: var(--text-dark);">
            </div>
            <div class="modal-actions"
                style="background: #f4f5f7; padding: 10px 16px; border-top: 1px solid var(--border-color);">
                <button class="btn btn-secondary" onclick="closeModal('createBoardModal')">Cancel</button>
                <button class="btn btn-primary" id="createBoardSubmitBtn">Create</button>
            </div>
        </div>
    </div>
    <div id="cardModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div id="modalCardTitle" class="modal-header-title">Loading card...</div>
                <button class="close-btn" onclick="closeModal('cardModal')">&times;</button>
            </div>
            <div class="modal-body">
                <div class="modal-main-content">
                    <div class="modal-section">
                        <div class="section-title">Title</div><input type="text" class="input-field" id="cardTitle">
                    </div>
                    <div class="modal-section">
                        <div class="section-title">Description</div>
                        <textarea class="textarea-field" id="cardDescription" placeholder="Add a more detailed description..."></textarea>
                    </div>
                    <div class="modal-section members-section" style="position: relative;">
                        <div class="section-title">PIC</div>
                        <div class="pills-container" id="selectedMembersDisplay"></div>
                        <div class="dropdown-menu" id="membersDropdown"><input type="text" class="dropdown-search"
                                id="membersSearch" placeholder="Search members...">
                            <div id="membersListContainer"></div>
                        </div>
                    </div>
                    <div class="modal-section labels-section" style="position: relative;">
                        <div class="section-title">Labels</div>
                        <div class="pills-container" id="selectedLabelsDisplay"></div>
                    </div>
                    <div class="modal-section" style="display: flex; gap: 16px;">
                        <div style="flex-basis: 120px;">
                            <div class="section-title">Quantity</div><input type="number" class="input-field"
                                id="cardQty" placeholder="e.g. 10">
                        </div>
                        <div style="flex-grow: 1;">
                            <div class="section-title">Unit</div><select id="cardUnit"
                                placeholder="Select or create a unit..."></select>
                        </div>
                    </div>
                    <div class="modal-section">
                        <div class="section-title">Dates</div><input type="text" class="input-field"
                            id="dateRangePicker" placeholder="Select start - end date">
                    </div>
                    <div class="modal-section progress-section">
                        <div class="section-title">Progress</div>
                        <div class="progress-container"><input type="range" min="0" max="100"
                                value="0" class="progress-slider" id="cardProgress"><span class="progress-value"
                                id="cardProgressValue">0%</span></div>
                    </div>
                    {{-- [DIHAPUS] Tombol Mark as Complete dipindahkan ke dalam logika createCardElement --}}
                </div>
                <div class="modal-sidebar">
                    <div class="section-title" style="margin-top: 20px;">Comments</div>
                    <div class="comment-input-area">
                        <textarea class="textarea-field" id="newCommentText" placeholder="Write a comment..." style="margin-bottom: 10px;"></textarea><button class="btn btn-primary" id="addCommentBtn">Comment</button>
                    </div>
                    <div id="commentsContainer" style="margin-top: 20px;"></div>
                    <div class="sidebar-header-container">
                        <div class="section-title">Activity</div><button class="btn btn-secondary" id="toggleDetailsBtn"
                            style="padding: 4px 8px; font-size: 12px;">Hide details</button>
                    </div>
                    <div id="activityContainer" class="activity-container hidden" style="margin-top: 20px;"></div>
                </div>
            </div>
        </div>
    </div>
    <div id="labelsModal" class="modal">
        <div class="labels-modal-content">
            <div class="labels-modal-header">
                <h3>Labels</h3><button class="close-btn" onclick="closeModal('labelsModal')">&times;</button>
            </div>
            <div class="labels-modal-body">
                <div class="labels-list-container">
                    <div id="labelsListFull"></div>
                </div><button class="create-label-btn-full" onclick="openEditLabelModal(null)">Create a new label</button>
            </div>
        </div>
    </div>
    <div id="editLabelModal" class="modal">
        <div class="edit-label-modal-content">
            <div class="edit-label-header"><button class="back-btn" onclick="backToLabels()">&lt;</button>
                <div class="edit-label-title" id="editLabelTitle">Create label</div><button class="close-btn"
                    onclick="closeModal('editLabelModal')">&times;</button>
            </div>
            <div class="edit-label-body">
                <div class="section-title">Preview</div>
                <div class="label-preview" id="labelPreview">Label preview</div>
                <div class="section-title">Title</div><input type="text" class="input-field" id="labelTitleInput">
                <div class="section-title" style="margin-top: 20px;">Colors</div>
                <div class="color-grid" id="colorGrid"></div>
            </div>
            <div class="edit-label-actions"><button class="btn btn-primary" id="saveLabelBtn">Save</button><button
                    class="btn btn-danger" id="deleteLabelBtn" style="display: none;">Delete</button></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // --- [PERBAIKAN] Mendefinisikan route URL di satu tempat ---
        const ROUTES = {
            boards_index: '{{ route('api.boards.index') }}',
            boards_store: '{{ route('api.boards.store') }}',
            users_by_division: '{{ route('api.users.by_division') }}',
            boards_show: '{{ route('api.boards.show', ['id' => ':id']) }}',
            boards_update: '{{ route('api.boards.update', ['id' => ':id']) }}',
            cards_store: '{{ route('api.boards.lists.cards.store', ['board' => ':board', 'listId' => ':listId']) }}',
            cards_update: '{{ route('api.boards.cards.update', ['board' => ':board', 'cardId' => ':cardId']) }}',
            comments_store: '{{ route('api.boards.cards.comments.store', ['board' => ':board', 'cardId' => ':cardId']) }}',
            kanban_view: '{{ route('kanban.view', ['board_id' => ':id']) }}',
            timeline_view: '{{ route('timeline.view', ['board_id' => ':id']) }}',
        };
        const USER = {
            role: '{{ Auth::user()->role }}',
            division: '{{ Auth::user()->division }}',
            name: '{{ Auth::user()->name }}'
        };
        const initialBoardId = '{{ $board_id ?? null }}';
        let pollingInterval = null;
        let appState = {
            boards: [],
            activeBoard: null,
            activeBoardId: null,
            allMembers: {},
            currentCard: null,
            datePicker: null,
            cardUnitPicker: null,
            editingLabelId: null,
            availableLabels: [],
            availableUnits: [],
            colorPalette: [
                '#10b981', '#3b82f6', '#8b5cf6', '#ef4444', '#f59e0b', '#ec4899',
                '#06b6d4', '#6b7280', '#d946ef', '#f97316', '#84cc16', '#22c55e'
            ]
        };
        const api = {
            async request(method, url, data = null) {
                const options = {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    }
                };
                if (data) {
                    options.body = JSON.stringify(data);
                }
                const response = await fetch(url, options);
                if (!response.ok) {
                    const errorData = await response.json();
                    console.error('API Error:', errorData);
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            },
            get(url) {
                return this.request('GET', url);
            },
            post(url, data) {
                return this.request('POST', url, data);
            },
            put(url, data) {
                return this.request('PUT', url, data);
            }
        };
        const debounce = (func, delay) => {
            let timeout;
            return (...args) => {
                clearTimeout(timeout);
                timeout = setTimeout(() => func.apply(this, args), delay);
            };
        };
        document.addEventListener('DOMContentLoaded', initializeApp);
        async function initializeApp() {
            if (localStorage.getItem('sidebarState') === 'collapsed') {
                document.querySelector('.app-container').classList.add('sidebar-collapsed');
            }
            setupEventListeners();
            setInterval(updateTimestamps, 30000);
            if (USER.role !== 'Manajer') {
                document.querySelector('.create-board').classList.add('disabled');
            }
            try {
                await loadInitialData();
                const boardToLoad = initialBoardId || localStorage.getItem('lastActiveBoardId') || (appState.boards[0]
                    ?.id);
                if (boardToLoad) {
                    await switchBoard(boardToLoad);
                } else {
                    renderEmptyState();
                }
            } catch (error) {
                console.error("Initialization failed:", error);
                document.getElementById('board-title').textContent = "Error loading data.";
            }
        }
        async function loadInitialData() {
            const [boards, members] = await Promise.all([api.get(ROUTES.boards_index), api.get(ROUTES
                .users_by_division)]);
            appState.boards = boards;
            appState.allMembers = members;
            renderSidebar();
        }

        function setupEventListeners() {
            document.getElementById('sidebar-toggle').addEventListener('click', () => {
                const container = document.querySelector('.app-container');
                container.classList.toggle('sidebar-collapsed');
                localStorage.setItem('sidebarState', container.classList.contains('sidebar-collapsed') ?
                    'collapsed' : 'expanded');
            });
            document.querySelector('.create-board').addEventListener('click', () => openModal('createBoardModal'));
            document.getElementById('createBoardSubmitBtn').addEventListener('click', handleCreateBoard);
            document.getElementById('cardTitle').addEventListener('input', debounce(() => saveCardDetails({
                title: document.getElementById('cardTitle').value
            }), 500));
            document.getElementById('cardDescription').addEventListener('input', debounce(() => saveCardDetails({
                description: document.getElementById('cardDescription').value
            }), 500));
            document.getElementById('cardQty').addEventListener('input', debounce(() => saveCardDetails({
                qty: document.getElementById('cardQty').value ? Number(document.getElementById('cardQty')
                    .value) : null
            }), 500));
            document.getElementById('addCommentBtn').addEventListener('click', handleAddComment);
            document.getElementById('membersSearch').addEventListener('input', (e) => filterMembersDropdown(e.target
                .value));
            document.getElementById('toggleDetailsBtn').addEventListener('click', (e) => {
                const container = document.getElementById('activityContainer');
                container.classList.toggle('hidden');
                e.target.textContent = container.classList.contains('hidden') ? 'Show details' : 'Hide details';
            });
            document.getElementById('saveLabelBtn').addEventListener('click', saveLabelChanges);
            document.getElementById('deleteLabelBtn').addEventListener('click', deleteLabel);
            const progressSlider = document.getElementById('cardProgress');
            progressSlider.addEventListener('input', () => {
                document.getElementById('cardProgressValue').textContent = `${progressSlider.value}%`;
            });
            progressSlider.addEventListener('change', debounce(() => saveCardDetails({
                progress: parseInt(progressSlider.value, 10)
            }), 500));
            document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const parentDropdown = this.closest('.dropdown');
                    const wasOpen = parentDropdown.classList.contains('show');
                    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
                    if (!wasOpen) {
                        parentDropdown.classList.add('show');
                    }
                });
            });
            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal')) {
                    closeModal(e.target.id);
                }
                const membersDropdown = document.getElementById('membersDropdown');
                if (membersDropdown && !membersDropdown.contains(e.target) && !e.target.closest(
                        '.members-section')) {
                    membersDropdown.classList.remove('show');
                }
                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });
            });
        }

        function stopPolling() {
            if (pollingInterval) {
                clearInterval(pollingInterval);
                pollingInterval = null;
            }
        }

        function startPolling() {
            stopPolling();
            pollingInterval = setInterval(async () => {
                if (!appState.activeBoardId) return;
                const isModalOpen = document.getElementById('cardModal').style.display === 'flex';
                const isDragging = document.querySelector('.sortable-ghost');
                const isEditing = document.querySelector('.card-title-edit[style*="display: block"]') ||
                    document.querySelector('.column-title-input[style*="display: block"]');
                const isAddCardFormOpen = document.querySelector('.add-card-form[style*="display: block"]');
                if (isModalOpen || isDragging || isEditing || isAddCardFormOpen) {
                    return;
                }
                try {
                    const url = ROUTES.boards_show.replace(':id', appState.activeBoardId);
                    const latestBoardData = await api.get(url);
                    if (JSON.stringify(appState.activeBoard.data) !== JSON.stringify(latestBoardData.data)) {
                        appState.activeBoard = latestBoardData;
                        const scrollPositions = {};
                        document.querySelectorAll('.cards-container').forEach(container => {
                            const listId = container.closest('.column')?.dataset.listId;
                            if (listId) scrollPositions[listId] = container.scrollTop;
                        });
                        renderActiveBoard();
                        document.querySelectorAll('.cards-container').forEach(container => {
                            const listId = container.closest('.column')?.dataset.listId;
                            if (listId && scrollPositions[listId] !== undefined) container.scrollTop =
                                scrollPositions[listId];
                        });
                    }
                } catch (error) {
                    console.error('Error during polling:', error);
                    stopPolling();
                }
            }, 7000);
        }

        function updateViewSwitcherLinks() {
            if (appState.activeBoardId) {
                const kanbanLink = document.getElementById('kanban-view-link');
                const timelineLink = document.getElementById('timeline-view-link');
                if (kanbanLink) kanbanLink.href = ROUTES.kanban_view.replace(':id', appState.activeBoardId);
                if (timelineLink) timelineLink.href = ROUTES.timeline_view.replace(':id', appState.activeBoardId);
            }
        }
        async function switchBoard(boardId) {
            stopPolling();
            if (!appState.boards.find(b => b.id == boardId)) {
                boardId = appState.boards[0]?.id;
            }
            if (!boardId) {
                renderEmptyState();
                return;
            }
            appState.activeBoardId = boardId;
            localStorage.setItem('lastActiveBoardId', boardId);
            const fullUrl = ROUTES.kanban_view.replace(':id', boardId);
            const relativeUrl = new URL(fullUrl, window.location.origin).pathname;
            if (window.location.pathname !== relativeUrl) {
                window.history.pushState({
                    path: relativeUrl
                }, '', relativeUrl);
            }
            try {
                const url = ROUTES.boards_show.replace(':id', boardId);
                appState.activeBoard = await api.get(url);
                appState.availableLabels = appState.activeBoard.data.labels || [];
                appState.availableUnits = appState.activeBoard.data.units || [];
                renderActiveBoard();
                renderSidebar();
                updateViewSwitcherLinks();
                startPolling();
            } catch (error) {
                console.error(`Failed to load board ${boardId}:`, error);
                alert('Could not load the selected board.');
            }
        }

        function renderSidebar() {
            const nav = document.getElementById('sidebar-nav');
            nav.querySelectorAll('.sidebar-nav-item:not(.create-board)').forEach(el => el.remove());
            appState.boards.forEach(board => {
                const link = document.createElement('a');
                link.className = `sidebar-nav-item ${board.id == appState.activeBoardId ? 'active' : ''}`;
                link.textContent = board.name;
                link.onclick = () => switchBoard(board.id);
                nav.appendChild(link);
            });
        }

        function renderEmptyState() {
            document.getElementById('board-title').textContent = "No Boards Found";
            document.getElementById('kanban-board').innerHTML =
                `<p style="text-align:center; padding: 20px;">Create a new board to get started.</p>`;
        }
        async function handleCreateBoard() {
            const boardName = document.getElementById('newBoardName').value.trim();
            if (!boardName) return;
            try {
                const newBoard = await api.post(ROUTES.boards_store, {
                    name: boardName
                });
                closeModal('createBoardModal');
                document.getElementById('newBoardName').value = '';
                appState.boards.push(newBoard);
                await switchBoard(newBoard.id);
            } catch (error) {
                alert('Could not create board.');
            }
        }

        function renderActiveBoard() {
            if (!appState.activeBoard) return;
            document.getElementById('board-title').textContent = appState.activeBoard.name;
            const boardEl = document.getElementById('kanban-board');
            boardEl.innerHTML = ''; // Kosongkan board sebelum render ulang

            // [MODIFIKASI] Tampilan berbeda untuk Manajer dan user biasa
            if (USER.role === 'Manajer') {
                // Tampilan Manajer: Grup kolom berdasarkan divisi
                (appState.activeBoard.data.divisions || []).forEach(division => {
                    const divisionWrapper = document.createElement('div');
                    divisionWrapper.className = 'division-wrapper';

                    const divisionHeader = document.createElement('h3');
                    divisionHeader.className = 'division-header';
                    divisionHeader.textContent = division.division;
                    divisionWrapper.appendChild(divisionHeader);

                    const columnsContainer = document.createElement('div');
                    columnsContainer.className = 'division-columns';
                    columnsContainer.dataset.divisionId = division.id_division; // Penting untuk D&D

                    (division.lists || []).forEach(list => {
                        const columnEl = createColumnElement(list, division);
                        columnsContainer.appendChild(columnEl);
                    });

                    divisionWrapper.appendChild(columnsContainer);
                    boardEl.appendChild(divisionWrapper);
                });
            } else {
                // Tampilan User Biasa: Langsung tampilkan kolom dari divisi mereka
                const division = appState.activeBoard.data.divisions[0];
                if (division) {
                    (division.lists || []).forEach(list => {
                        const columnEl = createColumnElement(list, division);
                        boardEl.appendChild(columnEl);
                    });
                }
                // Tambahkan form "Add Column" hanya untuk user biasa
                const addColumnContainer = document.createElement('div');
                addColumnContainer.id = 'add-column-container';
                addColumnContainer.innerHTML = `
                    <button id="add-column-btn">+ Add another list</button>
                    <div id="add-column-form" style="display: none;">
                        <input type="text" id="new-column-name" placeholder="Enter list title...">
                        <div>
                            <button class="btn btn-primary" id="add-column-submit">Add list</button>
                            <button class="btn btn-secondary" id="add-column-cancel">✕</button>
                        </div>
                    </div>
                `;
                boardEl.appendChild(addColumnContainer);
                document.getElementById('add-column-btn').addEventListener('click', showAddColumnForm);
                document.getElementById('add-column-cancel').addEventListener('click', hideAddColumnForm);
                document.getElementById('add-column-submit').addEventListener('click', handleAddColumn);
            }
            initializeDragAndDrop();
        }

        function createColumnElement(list, division) {
            const column = document.createElement('div');
            column.className = 'column';
            column.dataset.listId = list.id;
            column.dataset.divisionId = division.id_division;
            column.dataset.divisionName = division.division;
            const listTitleLower = list.title.toLowerCase();
            let titleIcon = '';
            if (listTitleLower.includes('in progress')) {
                column.classList.add('in-progress');
                titleIcon =
                    `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="column-title-icon"><path d="M21 12a9 9 0 1 1-6.219-8.56"></path></svg>`;
            } else if (listTitleLower.includes('done') || listTitleLower.includes('complete')) {
                column.classList.add('done');
                titleIcon =
                    `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="column-title-icon"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>`;
            } else if (listTitleLower.includes('to do')) {
                column.classList.add('to-do');
                titleIcon =
                    `<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="column-title-icon"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="3"></circle></svg>`;
            }
            const isLockedTitle = listTitleLower.includes('in progress') || listTitleLower.includes('done') ||
                listTitleLower.includes('complete');
            column.innerHTML =
                `<div class="column-header"><div class="column-title-wrapper">${titleIcon}<span class="column-title">${list.title.toUpperCase()}</span>${!isLockedTitle ? `<input type="text" class="column-title-input" value="${list.title.toUpperCase()}">` : ''}</div><span class="card-count">${list.cards.length}</span></div><div class="cards-container"></div><div class="add-card-form"><textarea placeholder="Enter a title for this card..."></textarea><div class="add-card-form-details"><input type="number" class="input-field qty-input" placeholder="Qty"><select class="unit-select" placeholder="Select unit..."></select></div><div class="add-card-form-actions"><button class="btn btn-primary">Add card</button><button class="btn btn-secondary close-form">✕</button></div></div><div class="add-card-button">+ Add a card</div>`;
            const cardsContainer = column.querySelector('.cards-container');
            list.cards.forEach(card => cardsContainer.appendChild(createCardElement(card, list)));
            const addCardButton = column.querySelector('.add-card-button');
            const addCardForm = column.querySelector('.add-card-form');
            const closeFormButton = column.querySelector('.close-form');
            const submitCardButton = addCardForm.querySelector('.btn-primary');
            const textarea = addCardForm.querySelector('textarea');
            const qtyInput = addCardForm.querySelector('.qty-input');
            const unitSelect = addCardForm.querySelector('.unit-select');
            let tomSelectInstance = null;
            addCardButton.onclick = () => {
                if (USER.role !== 'Manajer' && USER.division !== column.dataset.divisionName) {
                    alert(`You can only add cards to your own division (${USER.division}).`);
                    return;
                }
                addCardButton.style.display = 'none';
                addCardForm.style.display = 'block';
                textarea.focus();
                if (!tomSelectInstance) {
                    const options = appState.availableUnits.map(unit => ({
                        value: unit,
                        text: unit
                    }));
                    tomSelectInstance = new TomSelect(unitSelect, {
                        create: true,
                        items: [],
                        options: options
                    });
                }
            };
            closeFormButton.onclick = () => {
                addCardForm.style.display = 'none';
                addCardButton.style.display = 'block';
                textarea.value = '';
                qtyInput.value = '';
                if (tomSelectInstance) {
                    tomSelectInstance.clear();
                }
            };
            submitCardButton.onclick = async () => {
                const title = textarea.value.trim();
                const qty = qtyInput.value;
                const unit = tomSelectInstance.getValue();
                if (!title) {
                    textarea.focus();
                    return;
                }
                if (unit && !appState.availableUnits.includes(unit)) {
                    appState.availableUnits.push(unit);
                    appState.activeBoard.data.units = appState.availableUnits;
                    await saveBoardState();
                }
                try {
                    const url = ROUTES.cards_store.replace(':board', appState.activeBoardId).replace(':listId',
                        column.dataset.listId);
                    const newCard = await api.post(url, {
                        title,
                        division_id: column.dataset.divisionId,
                        qty: qty || null,
                        unit: unit || null
                    });
                    const divisionData = appState.activeBoard.data.divisions.find(d => d.id_division == column
                        .dataset.divisionId);
                    const listData = divisionData.lists.find(l => l.id == column.dataset.listId);
                    listData.cards.push(newCard);
                    renderActiveBoard();
                } catch (error) {
                    alert("Could not create card.");
                }
            };
            const titleSpan = column.querySelector('.column-title');
            if (!isLockedTitle) {
                titleSpan.onclick = () => editListTitle(column);
            } else {
                titleSpan.style.cursor = 'default';
            }
            return column;
        }

        function createCardElement(card, list) {
            const cardEl = document.createElement('div');
            cardEl.className = `card ${card.is_completed ? 'completed' : ''}`;
            cardEl.dataset.cardId = card.id;
            cardEl.onclick = (e) => {
                if (e.target.closest('.card-complete-marker') || e.target.closest('.card-title-edit')) return;
                openCardModal(card.id);
            };
            const labelsHTML = (card.labels || []).map(labelData => {
                const labelInfo = appState.availableLabels.find(l => l.id === labelData.id) || labelData;
                return `<div class="label-pill-sm" style="background-color:${labelInfo.color}">${labelInfo.name}</div>`
            }).join('');
            const assigneesHTML = (card.members || []).map(member =>
                `<div class="assignee-avatar" style="background-color: ${stringToColor(member.name)}" title="${member.name}">${getInitials(member.name)}</div>`
            ).join('');
            const startDate = card.start_date ? new Date(card.start_date) : null;
            const dueDate = card.due_date ? new Date(card.due_date) : null;
            const isOverdue = dueDate && new Date(dueDate.toDateString()) < new Date(new Date().toDateString());
            let dateHTML = '';
            if (startDate || dueDate) {
                const startStr = startDate ? startDate.toLocaleDateString('en-GB', {
                    month: 'short',
                    day: 'numeric'
                }) : '';
                const dueStr = dueDate ? dueDate.toLocaleDateString('en-GB', {
                    month: 'short',
                    day: 'numeric'
                }) : '';
                const dateText = [startStr, dueStr].filter(Boolean).join(' - ');
                dateHTML = `<div class="card-date-range ${isOverdue ? 'overdue' : ''}">${dateText}</div>`;
            }
            const commentsCount = (card.comments || []).length;
            const commentsHTML = commentsCount > 0 ?
                `<div class="card-footer"><svg width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2z"></path></svg><span>${commentsCount}</span></div>` :
                '';
            const qtyUnitHTML = (card.qty && card.unit) ? `<span class="card-qty-unit">${card.qty} ${card.unit}</span>` :
                '';

            // [LOGIC BARU] Tampilkan marker complete hanya jika di kolom 'Done'
            const listTitleLower = list.title.toLowerCase();
            const completeMarkerHTML = listTitleLower.includes('done') ?
                `<div class="card-complete-marker" onclick="toggleCardComplete(event, '${card.id}')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>` :
                '';

            cardEl.innerHTML =
                `<div class="card-header"><div class="card-title-container"><div class="card-title">${card.title}</div><div class="card-labels">${labelsHTML}</div><textarea class="card-title-edit">${card.title}</textarea></div>${completeMarkerHTML}</div><div class="card-meta"><div class="card-assignees">${assigneesHTML}</div><div class="card-meta-right">${qtyUnitHTML} ${dateHTML}</div></div>${commentsHTML}`;

            const titleDiv = cardEl.querySelector('.card-title');
            const titleEdit = cardEl.querySelector('.card-title-edit');
            titleDiv.addEventListener('click', (e) => {
                e.stopPropagation();
                editCardTitle(titleDiv, titleEdit);
            });
            return cardEl;
        }

        function showAddColumnForm() {
            document.getElementById('add-column-btn').style.display = 'none';
            document.getElementById('add-column-form').style.display = 'block';
            document.getElementById('new-column-name').focus();
        }

        function hideAddColumnForm() {
            document.getElementById('add-column-form').style.display = 'none';
            document.getElementById('add-column-btn').style.display = 'block';
            document.getElementById('new-column-name').value = '';
        }
        async function handleAddColumn() {
            const input = document.getElementById('new-column-name');
            const newTitle = input.value.trim();
            if (!newTitle) return;
            // Hanya user biasa yang bisa lewat sini, jadi selalu divisi pertama
            const division = appState.activeBoard.data.divisions[0];
            if (!division) {
                alert('No division found to add the list to.');
                return;
            }
            const newList = {
                id: `list-${Date.now()}`,
                title: newTitle,
                cards: []
            };
            division.lists.push(newList);
            await saveBoardState();
            renderActiveBoard();
            hideAddColumnForm();
        }

        function editListTitle(column) {
            const titleSpan = column.querySelector('.column-title');
            const titleInput = column.querySelector('.column-title-input');
            const listId = column.dataset.listId;
            const divisionId = column.dataset.divisionId;
            const division = appState.activeBoard.data.divisions.find(d => d.id_division == divisionId);
            const list = division.lists.find(l => l.id == listId);
            if (list.title.toLowerCase() === 'in progress' || list.title.toLowerCase() === 'done') return;
            titleSpan.style.display = 'none';
            titleInput.style.display = 'block';
            titleInput.focus();
            titleInput.select();
            const save = async () => {
                const newTitle = titleInput.value.trim();
                if (newTitle && list.title.toUpperCase() !== newTitle.toUpperCase()) {
                    list.title = newTitle;
                    await saveBoardState();
                    titleSpan.textContent = newTitle.toUpperCase();
                } else {
                    titleSpan.textContent = list.title.toUpperCase();
                }
                titleSpan.style.display = 'block';
                titleInput.style.display = 'none';
            };
            titleInput.onblur = save;
            titleInput.onkeydown = (e) => {
                if (e.key === 'Enter') titleInput.blur();
                if (e.key === 'Escape') {
                    titleInput.value = titleSpan.textContent;
                    titleInput.onblur = null;
                    titleInput.blur();
                }
            };
        }

        function initializeDragAndDrop() {
            document.querySelectorAll('.cards-container').forEach(container => {
                new Sortable(container, {
                    group: 'kanban',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: handleCardDrop
                });
            });
            // [MODIFIKASI] Inisialisasi D&D Kolom berdasarkan role
            if (USER.role === 'Manajer') {
                document.querySelectorAll('.division-columns').forEach(container => {
                    new Sortable(container, {
                        group: 'columns',
                        animation: 150,
                        draggable: '.column',
                        handle: '.column-header',
                        ghostClass: 'sortable-ghost',
                        onEnd: handleColumnDrop
                    });
                });
            } else {
                new Sortable(document.getElementById('kanban-board'), {
                    group: 'columns',
                    animation: 150,
                    draggable: '.column',
                    handle: '.column-header',
                    ghostClass: 'sortable-ghost',
                    onEnd: handleColumnDrop
                });
            }
        }
        async function handleCardDrop(evt) {
            const cardId = evt.item.dataset.cardId;
            const toListId = evt.to.closest('.column').dataset.listId;
            const toColumn = evt.to.closest('.column');
            const toDivisionId = parseInt(toColumn.dataset.divisionId);
            const {
                card: cardData,
                list: fromList,
                division: fromDivision
            } = findCardData(cardId);

            // Otorisasi: Hanya Manajer atau user dari divisi asal yang bisa memindahkan
            if (USER.role !== 'Manajer' && USER.division !== fromDivision.division) {
                alert('You can only move cards from your own division.');
                evt.from.appendChild(evt.item);
                return;
            }
            // Otorisasi: Hanya Manajer atau user dari divisi tujuan yang bisa menerima
            if (USER.role !== 'Manajer' && USER.division !== toColumn.dataset.divisionName) {
                alert('You can only move cards to your own division.');
                evt.from.appendChild(evt.item);
                return;
            }

            const fromListIndex = fromDivision.lists.findIndex(l => l.id === fromList.id);
            const fromCardIndex = fromDivision.lists[fromListIndex].cards.findIndex(c => c.id === cardId);
            const [movedCardData] = fromDivision.lists[fromListIndex].cards.splice(fromCardIndex, 1);

            const toDivision = appState.activeBoard.data.divisions.find(d => d.id_division === toDivisionId);
            const toList = toDivision.lists.find(l => l.id == toListId);
            toList.cards.splice(evt.newDraggableIndex, 0, movedCardData);

            // [LOGIC BARU] Otomatis set status complete jika dipindah ke 'Done'
            if (toList.title.toLowerCase().includes('done')) {
                movedCardData.is_completed = true;
            } else {
                movedCardData.is_completed = false;
            }

            if (fromList.id !== toList.id) {
                const activity = {
                    user: USER.name,
                    text: `moved this card from <b>${fromList.title}</b> to <b>${toList.title}</b>`,
                    timestamp: new Date().toISOString()
                };
                if (!movedCardData.activities) movedCardData.activities = [];
                movedCardData.activities.unshift(activity);
            }
            await saveBoardState();
            renderActiveBoard();
        }
        async function handleColumnDrop(evt) {
            // [MODIFIKASI] Logika baru untuk menangani pengurutan kolom
            const columnContainer = evt.to;
            const divisionId = columnContainer.dataset.divisionId;
            const divisionData = divisionId ?
                appState.activeBoard.data.divisions.find(d => d.id_division == divisionId) :
                appState.activeBoard.data.divisions[0];
            if (!divisionData) {
                console.error("Could not find division data for column drop.");
                renderActiveBoard();
                return;
            }
            const newOrderIds = Array.from(columnContainer.children).map(col => col.dataset.listId);
            divisionData.lists.sort((a, b) => newOrderIds.indexOf(a.id) - newOrderIds.indexOf(b.id));
            await saveBoardState();
        }
        async function saveBoardState() {
            try {
                // [MODIFIKASI] API akan menerima data penuh dari Manajer atau data terfilter dari user
                const updatedBoard = await api.put(ROUTES.boards_update.replace(':id', appState.activeBoardId), {
                    data: appState.activeBoard.data
                });
                // Sync state dengan data terbaru dari server untuk menghindari desync
                appState.activeBoard = updatedBoard;
            } catch (error) {
                alert('Could not save changes. Please refresh the page.');
                await switchBoard(appState.activeBoardId);
            }
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
            if (modalId === 'cardModal') {
                appState.currentCard = null;
                if (appState.cardUnitPicker) {
                    appState.cardUnitPicker.destroy();
                    appState.cardUnitPicker = null;
                }
            }
            if (modalId === 'editLabelModal') backToLabels();
        }

        function openCardModal(cardId) {
            const {
                card,
                division
            } = findCardData(cardId);
            if (!card) return;
            appState.currentCard = JSON.parse(JSON.stringify(card));
            document.getElementById('modalCardTitle').textContent = appState.currentCard.title || 'Card Details';
            document.getElementById('cardTitle').value = appState.currentCard.title || '';
            document.getElementById('cardDescription').value = appState.currentCard.description || '';
            document.getElementById('cardQty').value = appState.currentCard.qty || '';
            setupUnitPicker();
            renderSelectedMembers();
            renderSelectedLabels();
            renderComments();
            renderActivityLog();
            setupDatePicker();
            const progressSlider = document.getElementById('cardProgress');
            const progressValue = document.getElementById('cardProgressValue');
            const progress = appState.currentCard.progress || 0;
            progressSlider.value = progress;
            progressValue.textContent = `${progress}%`;

            // [LOGIC BARU] Nonaktifkan slider progress jika ini adalah kartu perakitan
            const isAssemblyCard = appState.currentCard.title.startsWith('Perakitan Asset');
            const canEdit = (USER.role === 'Manajer' || USER.division === division.division) && !
                isAssemblyCard;

            progressSlider.disabled = !canEdit;
            progressSlider.closest('.progress-container').style.opacity = canEdit ? '1' : '0.6';
            progressSlider.closest('.progress-container').style.cursor = canEdit ? 'pointer' : 'not-allowed';

            openModal('cardModal');
        }
        async function saveCardDetails(updateData) {
            if (!appState.currentCard) return;
            const cardId = appState.currentCard.id;
            const boardId = appState.activeBoardId;
            Object.assign(appState.currentCard, updateData);
            const {
                card: originalCard
            } = findCardData(cardId);
            if (originalCard) {
                Object.assign(originalCard, appState.currentCard);
            }
            try {
                const url = ROUTES.cards_update.replace(':board', boardId).replace(':cardId', cardId);
                const updatedCardFromServer = await api.put(url, appState.currentCard);
                if (originalCard) {
                    Object.assign(originalCard, updatedCardFromServer);
                }
                renderActiveBoard();
                if (updateData.title) {
                    document.getElementById('modalCardTitle').textContent = updateData.title;
                }
            } catch (error) {
                alert('Failed to save changes.');
                await switchBoard(boardId);
            }
        }
        async function toggleCardComplete(event, cardId) {
            if (event) event.stopPropagation();
            const {
                card
            } = findCardData(cardId);
            if (!card) return;
            const newStatus = !card.is_completed;
            const activityText = newStatus ? 'marked this card as complete' : 'marked this card as incomplete';
            const activity = {
                user: USER.name,
                text: activityText,
                timestamp: new Date().toISOString()
            };
            if (!card.activities) card.activities = [];
            card.activities.unshift(activity);
            card.is_completed = newStatus;
            if (appState.currentCard && appState.currentCard.id === cardId) {
                appState.currentCard.is_completed = newStatus;
                renderActivityLog();
            }
            renderActiveBoard();
            await api.put(ROUTES.cards_update.replace(':board', appState.activeBoardId).replace(':cardId', cardId), {
                is_completed: newStatus,
                activities: card.activities
            });
        }

        function editCardTitle(titleDiv, titleEdit) {
            titleDiv.style.display = 'none';
            titleEdit.style.display = 'block';
            titleEdit.focus();
            autosizeTextarea(titleEdit);
            titleEdit.addEventListener('input', () => autosizeTextarea(titleEdit));
            const save = () => {
                const cardId = titleEdit.closest('.card').dataset.cardId;
                const newTitle = titleEdit.value.trim();
                const {
                    card
                } = findCardData(cardId);
                if (newTitle && newTitle !== card.title) {
                    saveCardDetails({
                        title: newTitle
                    });
                } else {
                    titleDiv.textContent = card.title;
                }
                titleDiv.style.display = 'block';
                titleEdit.style.display = 'none';
            };
            titleEdit.addEventListener('blur', save, {
                once: true
            });
            titleEdit.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    titleEdit.blur();
                } else if (e.key === 'Escape') {
                    titleEdit.removeEventListener('blur', save);
                    titleDiv.style.display = 'block';
                    titleEdit.style.display = 'none';
                }
            });
        }

        function autosizeTextarea(textarea) {
            textarea.style.height = 'auto';
            textarea.style.height = (textarea.scrollHeight) + 'px';
        }

        function setupUnitPicker() {
            if (appState.cardUnitPicker) {
                appState.cardUnitPicker.destroy();
            }
            const options = appState.availableUnits.map(unit => ({
                value: unit,
                text: unit
            }));
            appState.cardUnitPicker = new TomSelect(document.getElementById('cardUnit'), {
                create: true,
                options: options,
                items: appState.currentCard.unit ? [appState.currentCard.unit] : [],
                maxItems: 1,
                onItemAdd: async function(value, $item) {
                    if (value !== appState.currentCard.unit) {
                        saveCardDetails({
                            unit: value
                        });
                    }
                    if (!appState.availableUnits.includes(value)) {
                        appState.availableUnits.push(value);
                        appState.activeBoard.data.units = appState.availableUnits;
                        await saveBoardState();
                    }
                },
                onItemRemove: function(value) {
                    saveCardDetails({
                        unit: null
                    });
                }
            });
        }

        function toggleMembersDropdown() {
            const dropdown = document.getElementById('membersDropdown');
            if (dropdown.classList.toggle('show')) {
                document.getElementById('membersSearch').value = '';
                filterMembersDropdown('');
                renderMembersDropdown();
            }
        }

        function renderMembersDropdown() {
            const container = document.getElementById('membersListContainer');
            container.innerHTML = '';
            const currentMemberIds = (appState.currentCard.members || []).map(m => String(m.id));
            for (const division in appState.allMembers) {
                const titleEl = document.createElement('div');
                titleEl.className = 'section-title';
                titleEl.style.cssText = 'padding: 4px 12px; color: #000;';
                titleEl.textContent = division;
                container.appendChild(titleEl);
                appState.allMembers[division].forEach(member => {
                    if (currentMemberIds.includes(String(member.id))) return;
                    const item = document.createElement('div');
                    item.className = 'dropdown-item';
                    item.dataset.memberName = member.name.toLowerCase();
                    item.innerHTML =
                        `<div class="member-pill-avatar" style="background-color: ${stringToColor(member.name)}">${getInitials(member.name)}</div> <div class="member-info">${member.name}</div>`;
                    item.onclick = () => addMemberToCard(member);
                    container.appendChild(item);
                });
            }
        }

        function renderSelectedMembers() {
            const container = document.getElementById('selectedMembersDisplay');
            container.innerHTML = '';
            (appState.currentCard.members || []).forEach(member => {
                const pill = document.createElement('div');
                pill.className = 'member-pill';
                pill.innerHTML =
                    `<div class="member-pill-avatar" style="background-color: ${stringToColor(member.name)}">${getInitials(member.name)}</div><span>${member.name}</span><button class="remove-pill-btn" onclick="removeMemberFromCard('${member.id}')">&times;</button>`;
                container.appendChild(pill);
            });
            const addBtn = document.createElement('button');
            addBtn.className = 'add-pill-btn';
            addBtn.textContent = '+';
            addBtn.onclick = toggleMembersDropdown;
            container.appendChild(addBtn);
        }
        async function addMemberToCard(member) {
            const members = [...(appState.currentCard.members || [])];
            if (!members.some(m => String(m.id) === String(member.id))) {
                members.push({
                    id: member.id,
                    name: member.name
                });
                await saveCardDetails({
                    members
                });
                renderSelectedMembers();
            }
            document.getElementById('membersDropdown').classList.remove('show');
        }
        async function removeMemberFromCard(memberId) {
            const members = (appState.currentCard.members || []).filter(m => String(m.id) !== String(memberId));
            await saveCardDetails({
                members
            });
            renderSelectedMembers();
        }

        function filterMembersDropdown(searchTerm) {
            document.querySelectorAll('#membersListContainer .dropdown-item').forEach(item => {
                item.style.display = item.dataset.memberName.includes(searchTerm.toLowerCase()) ? 'flex' : 'none';
            });
        }

        function openLabelsModal() {
            populateLabelsModal();
            openModal('labelsModal');
        }

        function populateLabelsModal() {
            const container = document.getElementById('labelsListFull');
            container.innerHTML = '';
            const currentLabelIds = (appState.currentCard.labels || []).map(l => l.id);
            appState.availableLabels.forEach(label => {
                const item = document.createElement('div');
                item.className = 'label-item-full';
                item.innerHTML =
                    `<div class="label-checkbox-full ${currentLabelIds.includes(label.id) ? 'checked' : ''}"></div><div class="label-display-full" style="background-color:${label.color};">${label.name}</div><button class="label-edit-icon" onclick="openEditLabelModal('${label.id}', event)">✏️</button>`;
                item.onclick = (e) => {
                    if (e.target.closest('.label-edit-icon')) return;
                    toggleLabelSelection(label.id);
                };
                container.appendChild(item);
            });
        }
        async function toggleLabelSelection(labelId) {
            let labels = appState.currentCard.labels || [];
            const label = appState.availableLabels.find(l => l.id === labelId);
            const labelIndex = labels.findIndex(l => l.id === labelId);
            if (labelIndex > -1) {
                labels.splice(labelIndex, 1);
            } else {
                labels.push({
                    id: label.id,
                    name: label.name,
                    color: label.color
                });
            }
            await saveCardDetails({
                labels
            });
            renderSelectedLabels();
            populateLabelsModal();
        }

        function openEditLabelModal(labelId, event) {
            if (event) event.stopPropagation();
            appState.editingLabelId = labelId;
            const modalTitle = document.getElementById('editLabelTitle');
            const deleteBtn = document.getElementById('deleteLabelBtn');
            const titleInput = document.getElementById('labelTitleInput');
            const preview = document.getElementById('labelPreview');
            if (labelId) {
                const label = appState.availableLabels.find(l => l.id === labelId);
                modalTitle.textContent = 'Edit label';
                titleInput.value = label.name;
                preview.textContent = label.name;
                preview.style.backgroundColor = label.color;
                deleteBtn.style.display = 'block';
            } else {
                modalTitle.textContent = 'Create label';
                titleInput.value = '';
                preview.textContent = 'Label preview';
                preview.style.backgroundColor = appState.colorPalette[0];
                deleteBtn.style.display = 'none';
            }
            titleInput.oninput = () => {
                preview.textContent = titleInput.value || 'Label preview';
            }
            populateColorGrid();
            closeModal('labelsModal');
            openModal('editLabelModal');
        }

        function populateColorGrid() {
            const grid = document.getElementById('colorGrid');
            grid.innerHTML = '';
            const preview = document.getElementById('labelPreview');
            let selectedColor = preview.style.backgroundColor;
            appState.colorPalette.forEach(color => {
                const swatch = document.createElement('div');
                swatch.className = 'color-swatch';
                swatch.style.backgroundColor = color;
                if (color === selectedColor) {
                    swatch.classList.add('selected');
                }
                swatch.onclick = () => {
                    preview.style.backgroundColor = color;
                    grid.querySelector('.selected')?.classList.remove('selected');
                    swatch.classList.add('selected');
                };
                grid.appendChild(swatch);
            });
        }

        function backToLabels() {
            closeModal('editLabelModal');
            openLabelsModal();
        }
        async function saveLabelChanges() {
            const name = document.getElementById('labelTitleInput').value.trim();
            const color = document.getElementById('labelPreview').style.backgroundColor;
            if (!name) return alert('Label name cannot be empty.');
            if (appState.editingLabelId) {
                const label = appState.availableLabels.find(l => l.id === appState.editingLabelId);
                label.name = name;
                label.color = color;
            } else {
                const newLabel = {
                    id: `label-${Date.now()}`,
                    name,
                    color
                };
                appState.availableLabels.push(newLabel);
            }
            appState.activeBoard.data.labels = appState.availableLabels;
            await saveBoardState();
            renderActiveBoard(); // Re-render untuk sinkronisasi state kartu
            backToLabels();
        }
        async function deleteLabel() {
            if (!appState.editingLabelId || !confirm(
                    'Are you sure you want to delete this label? This will remove it from all cards.')) return;
            const labelIdToDelete = appState.editingLabelId;
            appState.availableLabels = appState.availableLabels.filter(l => l.id !== labelIdToDelete);
            appState.activeBoard.data.divisions.forEach(div => div.lists.forEach(list => list.cards.forEach(card => {
                if (card.labels) card.labels = card.labels.filter(l => l.id !== labelIdToDelete);
            })));
            appState.activeBoard.data.labels = appState.availableLabels;
            await saveBoardState();
            renderActiveBoard(); // Re-render untuk menghapus label dari kartu
            backToLabels();
        }

        function renderSelectedLabels() {
            const container = document.getElementById('selectedLabelsDisplay');
            container.innerHTML = '';
            (appState.currentCard.labels || []).forEach(label => {
                const pill = document.createElement('div');
                pill.className = 'label-pill';
                pill.style.backgroundColor = label.color;
                pill.innerHTML = `<span>${label.name}</span>`;
                container.appendChild(pill);
            });
            const addBtn = document.createElement('button');
            addBtn.className = 'add-pill-btn';
            addBtn.textContent = '...';
            addBtn.onclick = openLabelsModal;
            container.appendChild(addBtn);
        }

        function setupDatePicker() {
            if (appState.datePicker) appState.datePicker.destroy();
            appState.datePicker = new Litepicker({
                element: document.getElementById('dateRangePicker'),
                singleMode: false,
                allowRepick: true,
                format: 'DD MMM YYYY',
                setup: (picker) => {
                    picker.on('selected', (date1, date2) => {
                        const formatDate = (jsDate) => {
                            if (!jsDate) return null;
                            const year = jsDate.getFullYear();
                            const month = String(jsDate.getMonth() + 1).padStart(2, '0');
                            const day = String(jsDate.getDate()).padStart(2, '0');
                            return `${year}-${month}-${day}`;
                        };
                        saveCardDetails({
                            start_date: date1 ? formatDate(date1.toJSDate()) : null,
                            due_date: date2 ? formatDate(date2.toJSDate()) : null
                        });
                    });
                }
            });
            if (appState.currentCard.start_date || appState.currentCard.due_date) {
                appState.datePicker.setDateRange(appState.currentCard.start_date, appState.currentCard.due_date);
            } else {
                appState.datePicker.clearSelection();
            }
        }
        async function handleAddComment() {
            const text = document.getElementById('newCommentText').value.trim();
            if (!text) return;
            try {
                const url = ROUTES.comments_store.replace(':board', appState.activeBoardId).replace(':cardId', appState
                    .currentCard.id);
                const newComment = await api.post(url, {
                    text
                });
                if (!appState.currentCard.comments) appState.currentCard.comments = [];
                appState.currentCard.comments.unshift(newComment);
                document.getElementById('newCommentText').value = '';
                renderComments();
                const {
                    card
                } = findCardData(appState.currentCard.id);
                if (card) {
                    card.comments = appState.currentCard.comments;
                    renderActiveBoard();
                }
            } catch (error) {
                alert('Failed to add comment.');
            }
        }

        function renderComments() {
            const container = document.getElementById('commentsContainer');
            container.innerHTML = '';
            (appState.currentCard.comments || []).forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'comment';
                itemEl.innerHTML =
                    `<div class="comment-avatar" style="background-color: ${stringToColor(item.user)}">${getInitials(item.user)}</div><div class="comment-content"><div><span class="comment-author">${item.user}</span><span class="comment-time" data-timestamp="${item.timestamp}">${timeAgo(item.timestamp)}</span></div><div class="comment-text">${item.text.replace(/\n/g, '<br>')}</div></div>`;
                container.appendChild(itemEl);
            });
        }

        function renderActivityLog() {
            const container = document.getElementById('activityContainer');
            container.innerHTML = '';
            (appState.currentCard.activities || []).forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'activity-item';
                itemEl.innerHTML =
                    `<div class="activity-avatar" style="background-color: ${stringToColor(item.user)}">${getInitials(item.user)}</div><div class="activity-content"><div class="activity-text"><b>${item.user}</b> ${item.text}</div><div class="activity-time" data-timestamp="${item.timestamp}">${timeAgo(item.timestamp)}</div></div>`;
                container.appendChild(itemEl);
            });
        }

        function findCardData(cardId) {
            for (const division of (appState.activeBoard.data.divisions || [])) {
                for (const list of (division.lists || [])) {
                    const card = (list.cards || []).find(c => c.id === cardId);
                    if (card) return {
                        card,
                        list,
                        division
                    };
                }
            }
            return {};
        }

        function timeAgo(date) {
            const seconds = Math.floor((new Date() - new Date(date)) / 1000);
            if (isNaN(seconds)) return '';

            let interval = seconds / 31536000;
            if (interval > 1) return Math.floor(interval) + " years ago";
            interval = seconds / 2592000;
            if (interval > 1) return Math.floor(interval) + " months ago";
            interval = seconds / 86400;
            if (interval > 1) return Math.floor(interval) + " days ago";
            interval = seconds / 3600;
            if (interval > 1) return Math.floor(interval) + " hours ago";
            interval = seconds / 60;
            if (interval > 1) return Math.floor(interval) + " minutes ago";
            if (seconds < 10) return "just now";
            return Math.floor(seconds) + " seconds ago";
        }

        function updateTimestamps() {
            document.querySelectorAll('[data-timestamp]').forEach(el => {
                const timestamp = el.dataset.timestamp;
                if (timestamp) {
                    el.textContent = timeAgo(timestamp);
                }
            });
        }

        function getInitials(name) {
            return name ? name.split(' ').map(n => n[0]).join('').toUpperCase() : '';
        }

        function stringToColor(str) {
            if (!str) return '#CCCCCC';
            let hash = 0;
            for (let i = 0; i < str.length; i++) hash = str.charCodeAt(i) + ((hash << 5) - hash);
            let color = '#';
            for (let i = 0; i < 3; i++) {
                let value = (hash >> (i * 8)) & 0xFF;
                color += ('00' + value.toString(16)).substr(-2);
            }
            return color;
        }
    </script>
@endpush
