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
    {{-- [BARU] Menambahkan Bootstrap Icons sesuai permintaan --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        /* [MODIFIKASI] Menyesuaikan grid item checklist */
        .checklist-item {
            position: relative;
            /* Diperlukan untuk dropdown */
            display: grid;
            /* [MODIFIKASI] Kolom pertama 24px untuk trigger status */
            grid-template-columns: 24px 1fr auto auto 60px;
            gap: 8px;
            align-items: center;
            /* Vertically center items */
            padding: 8px 4px;
            /* Adjust padding */
            border-radius: 6px;
            transition: background-color 0.2s;
        }

        .checklist-item:hover {
            background-color: var(--bg-secondary-hover);
        }

        /* [MODIFIKASI] Styles for Checklist Status Trigger (Icon Only) */
        .checklist-status-trigger {
            position: relative;
            cursor: pointer;
            width: 24px;
            /* Match column width */
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            /* Hilangkan border */
            border-radius: 50%;
            /* Bulat */
            background-color: transparent;
            /* Hilangkan background */
            transition: all 0.2s;
            color: #6b7280;
            /* Warna default icon abu-abu */
        }

        .checklist-status-trigger:hover {
            background-color: rgba(0, 0, 0, 0.05);
            /* Sedikit highlight saat hover */
        }

        /* Icon colors based on status */
        .checklist-status-trigger.status-no_action {
            color: #6b7280;
            /* abu-abu */
        }

        .checklist-status-trigger.status-on_progress {
            color: #3b82f6;
            /* biru */
        }

        .checklist-status-trigger.status-pending {
            color: #f59e0b;
            /* kuning */
        }

        .checklist-status-trigger.status-complete {
            color: #10b981;
            /* hijau */
        }

        .checklist-status-trigger .bi {
            font-size: 18px;
            /* Perbesar icon sedikit */
            line-height: 1;
        }

        /* Ukuran spesifik jika perlu */
        .checklist-status-trigger .bi-check-circle-fill {
            font-size: 16px;
        }

        .checklist-status-trigger .bi-dash-circle-fill {
            /* Icon untuk no_action */
            font-size: 16px;
        }


        .checklist-status-dropdown {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--bg-primary);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            width: 160px;
            padding: 4px;
            z-index: 105;
            /* Di atas elemen lain di modal */
            margin-top: 4px;
            background-color: #fff;
        }

        .checklist-status-dropdown.show {
            display: block;
        }

        .checklist-status-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            cursor: pointer;
            border-radius: 4px;
            font-size: 14px;
            color: var(--text-primary);
        }

        .checklist-status-option:hover {
            background-color: var(--bg-secondary-hover);
        }

        .checklist-status-option .bi {
            font-size: 16px;
            line-height: 1;
        }

        /* Status option colors */
        .checklist-status-option.status-no_action {
            color: #6b7280;
        }

        /* Abu-abu */
        .checklist-status-option.status-on_progress {
            color: #3b82f6;
        }

        .checklist-status-option.status-pending {
            color: #f59e0b;
        }

        .checklist-status-option.status-complete {
            color: #10b981;
        }

        /* [MODIFIKASI] Sembunyikan checkbox asli */
        .checklist-item-checkbox {
            display: none;
        }

        /* [MODIFIKASI] Hapus padding-top karena sudah align-items: center */
        .checklist-item-content {
            /* padding-top: 2px; */
        }

        /* Style text when completed */
        .checklist-item-text.is-completed {
            text-decoration: line-through;
            color: var(--text-secondary);
        }

        .division-badge {
            font-size: 10px;
            font-weight: bold;
            color: #4b5563;
            background-color: #e5e7eb;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            /* [OPSIONAL] Dorong ke kanan agar terpisah dari icon komentar/checklist */
            margin-left: auto;
        }
    </style>
@endpush

@section('content')
    <!-- [BARU] SVG Symbol Definition (Sprite) -->
    <svg width="0" height="0" style="position:absolute; display:none;">
        {{-- [MODIFIKASI] Mengganti symbol id dan path sesuai SVG baru --}}
        <symbol id="priority-flag-icon" viewBox="0 0 24 24" fill="currentColor">
            <path
                d="M5.75 1C6.16421 1 6.5 1.33579 6.5 1.75V3.6L8.22067 3.25587C9.8712 2.92576 11.5821 3.08284 13.1449 3.70797L13.3486 3.78943C14.9097 4.41389 16.628 4.53051 18.2592 4.1227C19.0165 3.93339 19.75 4.50613 19.75 5.28669V12.6537C19.75 13.298 19.3115 13.8596 18.6864 14.0159L18.472 14.0695C16.7024 14.5119 14.8385 14.3854 13.1449 13.708C11.5821 13.0828 9.8712 12.9258 8.22067 13.2559L6.5 13.6V21.75C6.5 22.1642 6.16421 22.5 5.75 22.5C5.33579 22.5 5 22.1642 5 21.75V1.75C5 1.33579 5.33579 1 5.75 1Z"
                fill="currentColor" />
        </symbol>
        {{-- [BARU] SVG Ikon untuk Actions --}}
        <symbol id="icon-edit" viewBox="0 0 16 16" fill="currentColor">
            <path
                d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708l-3-3zm-1.137 2.34L3.737 10.46 3 13l2.54-1.263 7.98-7.98L11.717 2.486z" />
        </symbol>
        <symbol id="icon-trash" viewBox="0 0 16 16" fill="currentColor">
            <path
                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z" />
            <path fill-rule="evenodd"
                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z" />
        </symbol>
    </svg>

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
                <button class="close-btn" style="color: #42526e;"
                    onclick="closeModal('createBoardModal')">&times;</button>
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

    {{-- [PERBAIKAN 2] Hapus inline style dari modal-content --}}
    <div id="cardModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div id="modalCardTitle" class="modal-header-title">Loading card...</div>
                <button class="close-btn" onclick="closeModal('cardModal')">&times;</button>
            </div>
            <div class="modal-body">
                {{-- [MODIFIKASI] Layout di dalam modal-main-content diubah --}}
                <div class="modal-main-content">
                    <!-- 1. Title -->
                    <div class="modal-section">
                        <div class="section-title">Title</div><input type="text" class="input-field" id="cardTitle">
                    </div>
                    <!-- 2. Description -->
                    <div class="modal-section">
                        <div class="section-title">Description</div>
                        <textarea class="textarea-field" id="cardDescription" placeholder="Add a more detailed description..."></textarea>
                    </div>

                    <!-- [BARU] Priority -->
                    <div class="modal-section">
                        <div class="section-title">Priority</div>
                        <div class="dropdown" id="priorityDropdown">
                            <button class="btn dropdown-toggle" id="priorityDropdownToggle" type="button">
                                Select Priority
                            </button>
                            <div class="dropdown-menu" id="priorityOptions">
                                <a class="dropdown-item priority-item" data-priority="urgent">
                                    {{-- [MODIFIKASI] Gunakan SVG untuk flag di dropdown juga --}}
                                    <svg class="priority-svg-flag urgent" style="width:14px; height:14px;">
                                        <use href="#priority-flag-icon"></use>
                                    </svg>
                                    Urgent
                                </a>
                                <a class="dropdown-item priority-item" data-priority="high">
                                    <svg class="priority-svg-flag high" style="width:14px; height:14px;">
                                        <use href="#priority-flag-icon"></use>
                                    </svg>
                                    High
                                </a>
                                <a class="dropdown-item priority-item" data-priority="normal">
                                    <svg class="priority-svg-flag normal" style="width:14px; height:14px;">
                                        <use href="#priority-flag-icon"></use>
                                    </svg>
                                    Normal
                                </a>
                                <a class="dropdown-item priority-item" data-priority="low">
                                    <svg class="priority-svg-flag low" style="width:14px; height:14px;">
                                        <use href="#priority-flag-icon"></use>
                                    </svg>
                                    Low
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item priority-item" data-priority="none">
                                    Hapus Priority
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Wrapper Dates | Qty/Unit -->
                    <div class="modal-row-wrapper">
                        <!-- Dates -->
                        <div class="modal-section">
                            <div class="section-title">Dates</div><input type="text" class="input-field"
                                id="dateRangePicker" placeholder="Select start - end date">
                        </div>
                        <!-- Qty/Unit -->
                        <div class="modal-section qty-unit-wrapper">
                            <div>
                                <div class="section-title">Quantity</div><input type="number" class="input-field"
                                    id="cardQty" placeholder="e.g. 10">
                            </div>
                            <div>
                                <div class="section-title">Unit</div><select id="cardUnit"
                                    placeholder="Select or create a unit..."></select>
                            </div>
                        </div>
                    </div>

                    <!-- 4. [BARU] Wrapper PIC | Labels -->
                    <div class="modal-row-wrapper">
                        <!-- PIC -->
                        <div class="modal-section members-section" style="position: relative;">
                            <div class="section-title">PIC</div>
                            <div class="pills-container" id="selectedMembersDisplay"></div>
                            <div class="dropdown-menu" id="membersDropdown"><input type="text"
                                    class="dropdown-search" id="membersSearch" placeholder="Search members...">
                                <div id="membersListContainer"></div>
                            </div>
                        </div>
                        <!-- Labels -->
                        <div class="modal-section labels-section" style="position: relative;">
                            <div class="section-title">Labels</div>
                            <div class="pills-container" id="selectedLabelsDisplay"></div>
                        </div>
                    </div>
                    <div class="modal-section divisions-section" style="position: relative; margin-top: 10px;">
                        <div class="section-title">
                            Assigned Divisions
                            <span style="font-size: 10px; color: #888; font-weight: normal;">(Allowed to comment)</span>
                        </div>
                        <div class="pills-container" id="selectedDivisionsDisplay">
                        </div>

                        <div class="dropdown-menu" id="divisionsDropdown" style="width: 250px;">
                            <div id="divisionsListContainer">
                            </div>
                        </div>
                    </div>

                    <!-- 5. Task Progress -->
                    <div class="modal-section" id="checklistSection" style="display: none;">
                        <div class="section-title">Task Progress</div>
                        <div class="checklist-progress-container">
                            <span class="checklist-progress-value" id="checklistProgressValue">0%</span>
                            <div class="checklist-progress-bar-bg">
                                <div class="checklist-progress-bar-fg" id="checklistProgressBar"></div>
                            </div>
                        </div>
                        <div id="checklistContainer">
                            <!-- Item checklist akan dirender di sini oleh JS -->
                        </div>

                        <!-- [MODIFIKASI] Tombol untuk membuka modal add task -->
                        <button class="btn btn-secondary" id="openAddChecklistItemModalBtn"
                            style="margin-top: 12px; width: 100%;">+ Add New Task</button>
                    </div>

                    <!-- 6. Add Checklist Button -->
                    <div class="modal-section" id="addChecklistSection" style="display: none;">
                        <button class="btn btn-secondary" id="addChecklistBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                viewBox="0 0 16 16" style="margin-right: 6px;">
                                <path
                                    d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z" />
                                <path
                                    d="M11.293 4.293a1 1 0 0 1 1.414 1.414L7.414 10l-2.121-2.121a1 1 0 0 1 1.414-1.414L7.414 7.172l3.879-3.879z" />
                            </svg>
                            Add Sub Task
                        </button>
                    </div>

                    <!-- 7. Progress Slider (Manual) -->
                    <div class="modal-section progress-section">
                        <div class="section-title">Progress</div>
                        <div class="progress-container"><input type="range" min="0" max="100"
                                value="0" class="progress-slider" id="cardProgress"><span class="progress-value"
                                id="cardProgressValue">0%</span></div>
                    </div>
                    {{-- [DIHAPUS] Tombol Mark as Complete dipindahkan ke dalam logika createCardElement --}}
                </div>
                {{-- AKHIR DARI .modal-main-content --}}

                <div class="modal-sidebar">
                    <div class="section-title" style="margin-top: 20px;">Comments</div>
                    <div class="comment-input-area">
                        <textarea class="textarea-field" id="newCommentText" placeholder="Write a comment..." style="margin-bottom: 10px;"></textarea><button class="btn btn-primary" id="addCommentBtn">Comment</button>
                    </div>
                    <div id="commentsContainer" style="margin-top: 20px;"></div>
                    <div class="sidebar-header-container">
                        <div class="section-title">Activity</div><button class="btn btn-secondary" id="toggleDetailsBtn"
                            style="padding: 4px 8px; font-size: 12px;">Show details</button>
                    </div>
                    <div id="activityContainer" class="activity-container hidden" style="margin-top: 20px;"></div>

                    <!-- [BARU] Tombol Hapus Kartu -->
                    <button class="btn btn-danger" id="deleteCardBtn" style="margin-top: 20px; width: 100%;">Delete
                        Card</button>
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

    <!-- [BARU] Modal Konfirmasi Delete -->
    <div id="confirmDeleteModal" class="modal">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-header">
                <h3 class="modal-header-title" id="confirmDeleteTitle">Confirm Deletion</h3>
                <button class="close-btn" onclick="closeModal('confirmDeleteModal')">&times;</button>
            </div>
            <div class="modal-body" style="display:block; padding: 20px 16px;">
                <p id="confirmDeleteMessage">Are you sure you want to delete this?</p>
            </div>
            <div class="modal-actions" style="padding: 10px 16px;">
                <button class="btn btn-secondary" id="confirmDeleteCancelBtn">Cancel</button>
                <button class="btn btn-danger" id="confirmDeleteSubmitBtn">Delete</button>
            </div>
        </div>
    </div>

    <!-- [BARU] Modal Add Checklist Item -->
    <div id="addChecklistItemModal" class="modal">
        <div class="modal-content" style="max-width: 450px;">
            <div class="modal-header">
                <h3 class="modal-header-title">Create New Task</h3>
                <button class="close-btn" onclick="closeModal('addChecklistItemModal')">&times;</button>
            </div>
            <div class="modal-body" style="display:block; padding: 20px 16px;">
                <div class="modal-section">
                    <label for="newChecklistItemText" class="section-title" style="color: #ccc; margin-bottom: 8px;">Task
                        Name</label>
                    <input type="text" class="input-field" id="newChecklistItemText"
                        placeholder="Enter task name...">
                </div>
                <div class="modal-row-wrapper" style="margin-top: 16px; display: flex; gap: 16px;">
                    <div class="modal-section" style="flex: 1;">
                        <label for="newChecklistPriority" class="section-title"
                            style="color: #ccc; margin-bottom: 8px;">Priority</label>
                        <select id="newChecklistPriority" class="input-field">
                            <option value="">No Priority</option>
                            <option value="low">Low</option>
                            <option value="normal">Normal</option>
                            <option value="high">High</option>
                            <option value="urgent">Urgent</option>
                        </select>
                    </div>
                    <div class="modal-section" style="flex: 1;">
                        <label for="newChecklistDueDate" class="section-title"
                            style="color: #ccc; margin-bottom: 8px;">Due Date</label>
                        <input type="date" class="input-field" id="newChecklistDueDate">
                    </div>
                </div>
            </div>
            <div class="modal-actions" style="padding: 10px 16px;">
                <button class="btn btn-secondary" onclick="closeModal('addChecklistItemModal')">Cancel</button>
                <button class="btn btn-primary" id="addChecklistItemSubmitBtn">Add Task</button>
            </div>
        </div>
    </div>

    <!-- [BARU] Toast Notification -->
    <div id="toastNotification" class="toast"></div>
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
            cards_destroy: '{{ route('api.boards.cards.destroy', ['board' => ':board', 'cardId' => ':cardId']) }}',
            comments_store: '{{ route('api.boards.cards.comments.store', ['board' => ':board', 'cardId' => ':cardId']) }}',
            comments_update: '{{ route('api.boards.cards.comments.update', ['board' => ':board', 'cardId' => ':cardId', 'commentId' => ':commentId']) }}',
            comments_destroy: '{{ route('api.boards.cards.comments.destroy', ['board' => ':board', 'cardId' => ':cardId', 'commentId' => ':commentId']) }}',
            // Rute Checklist
            checklist_store: '{{ route('api.boards.cards.checklist.store', ['board' => ':board', 'cardId' => ':cardId']) }}',
            checklist_update: '{{ route('api.boards.cards.checklist.update', ['board' => ':board', 'cardId' => ':cardId', 'checklistItemId' => ':checklistItemId']) }}',
            checklist_destroy: '{{ route('api.boards.cards.checklist.destroy', ['board' => ':board', 'cardId' => ':cardId', 'checklistItemId' => ':checklistItemId']) }}',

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
                if (response.status === 204) {
                    return null;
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

        // [Toast Helper]
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toastNotification');
            if (!toast) return;
            toast.textContent = message;
            toast.className = 'toast';
            if (type === 'error') {
                toast.classList.add('error');
            }
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // [Confirm Modal Helper]
        function showConfirmModal(title, message, onDelete) {
            const modal = document.getElementById('confirmDeleteModal');
            document.getElementById('confirmDeleteTitle').textContent = title;
            document.getElementById('confirmDeleteMessage').textContent = message;

            const submitBtn = document.getElementById('confirmDeleteSubmitBtn');
            const cancelBtn = document.getElementById('confirmDeleteCancelBtn');

            const newSubmitBtn = submitBtn.cloneNode(true);
            submitBtn.parentNode.replaceChild(newSubmitBtn, submitBtn);

            const newCancelBtn = cancelBtn.cloneNode(true);
            cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);

            newSubmitBtn.onclick = () => {
                onDelete();
                closeModal('confirmDeleteModal');
            };
            newCancelBtn.onclick = () => {
                closeModal('confirmDeleteModal');
            };

            openModal('confirmDeleteModal');
        }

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

            document.getElementById('deleteCardBtn').addEventListener('click', handleDeleteCard);
            document.getElementById('commentsContainer').addEventListener('click', handleCommentAction);

            // Checklist Listeners
            document.getElementById('addChecklistBtn').addEventListener('click', handleAddChecklist);
            document.getElementById('addChecklistItemSubmitBtn').addEventListener('click', handleAddChecklistItem);
            document.getElementById('checklistSection').addEventListener('click', (e) => {
                if (e.target.id === 'openAddChecklistItemModalBtn') {
                    document.getElementById('newChecklistItemText').value = '';
                    document.getElementById('newChecklistPriority').value = '';
                    document.getElementById('newChecklistDueDate').value = '';
                    openModal('addChecklistItemModal');
                }
            });
            document.getElementById('checklistContainer').addEventListener('click', handleChecklistAction);

            // Priority Listeners
            document.getElementById('priorityOptions').addEventListener('click', handlePrioritySelect);
            document.getElementById('priorityDropdownToggle').addEventListener('click', (e) => {
                e.stopPropagation();
                document.querySelectorAll('.dropdown').forEach(d => {
                    if (d.id !== 'priorityDropdown') d.classList.remove('show');
                });
                document.getElementById('priorityDropdown').classList.toggle('show');
            });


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
                    if (parentDropdown && parentDropdown.id === 'priorityDropdown') return;
                    const wasOpen = parentDropdown.classList.contains('show');
                    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('show'));
                    if (!wasOpen) {
                        parentDropdown.classList.add('show');
                    }
                });
            });

            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal')) {
                    if (e.target.id !== 'confirmDeleteModal' && e.target.id !== 'addChecklistItemModal') {
                        closeModal(e.target.id);
                    }
                }
                // Member Dropdown
                const membersDropdown = document.getElementById('membersDropdown');
                if (membersDropdown && !membersDropdown.contains(e.target) && !e.target.closest(
                        '.members-section')) {
                    membersDropdown.classList.remove('show');
                }

                // [BARU] Division Dropdown
                const divDropdown = document.getElementById('divisionsDropdown');
                if (divDropdown && !divDropdown.contains(e.target) && !e.target.closest('.divisions-section')) {
                    divDropdown.classList.remove('show');
                }

                // Generic Dropdowns
                document.querySelectorAll('.dropdown').forEach(dropdown => {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.remove('show');
                    }
                });

                // Comment Actions
                if (!e.target.closest('.comment-actions-menu') && !e.target.closest('.comment-actions-trigger')) {
                    document.querySelectorAll('.comment-actions-menu').forEach(m => m.style.display = 'none');
                }
                // Checklist Editor
                if (!e.target.closest('.checklist-item-editor') && !e.target.closest('.checklist-item')) {
                    document.querySelectorAll('.checklist-item-editor').forEach(ed => ed.style.display = 'none');
                    document.querySelectorAll('.checklist-item-content').forEach(c => c.style.display = 'flex');
                    document.querySelectorAll('.checklist-item-actions').forEach(a => a.style.display = 'flex');
                }
                // Checklist Status
                if (!e.target.closest('.checklist-status-trigger')) {
                    document.querySelectorAll('.checklist-status-dropdown.show').forEach(d => {
                        d.classList.remove('show');
                    });
                }
            });
        }

        // --- LOGIKA UTAMA (POLLING, BOARD SWITCHING) ---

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
                const isEditing = document.querySelector('.card-title-edit[style*="display: block"]');

                if (isModalOpen || isDragging || isEditing) {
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
                showToast('Could not load the selected board.', 'error');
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
                showToast('Could not create board.', 'error');
            }
        }

        // --- RENDER BOARD UTAMA ---

        function renderActiveBoard() {
            if (!appState.activeBoard) return;
            document.getElementById('board-title').textContent = appState.activeBoard.name;
            const boardEl = document.getElementById('kanban-board');
            boardEl.innerHTML = '';


            const divisions = appState.activeBoard.data.divisions || [];

            divisions.forEach(division => {
                const isUserOwnDivision = (division.division === USER.division);

                // Wrapper Divisi
                const divisionWrapper = document.createElement('div');
                divisionWrapper.className = 'division-wrapper';

                // Header Divisi
                const divisionHeader = document.createElement('h3');
                divisionHeader.className = 'division-header';
                divisionHeader.textContent = division.division;

                // Tambahkan tanda visual jika ini divisi hasil kolaborasi (bukan divisi sendiri)
                if (!isUserOwnDivision && USER.role !== 'Manajer') {
                    divisionHeader.innerHTML +=
                        ' <span style="font-size: 12px; color: #666; font-weight: normal;">(Assigned)</span>';
                    divisionWrapper.style.backgroundColor = '#f9fafb'; // Sedikit pembeda background
                }

                divisionWrapper.appendChild(divisionHeader);

                // Container Kolom
                const columnsContainer = document.createElement('div');
                columnsContainer.className = 'division-columns';
                columnsContainer.dataset.divisionId = division.id_division;

                // Render List
                (division.lists || []).forEach(list => {
                    const columnEl = createColumnElement(list, division);

                    // [TAMBAHAN] Jika ini divisi kolaborasi (bukan punya user), sembunyikan tombol "Add Card"
                    if (!isUserOwnDivision && USER.role !== 'Manajer') {
                        const addBtn = columnEl.querySelector('.add-card-button');
                        if (addBtn) addBtn.style.display = 'none';
                    }

                    columnsContainer.appendChild(columnEl);
                });

                divisionWrapper.appendChild(columnsContainer);
                boardEl.appendChild(divisionWrapper);
            });


            // if (USER.role !== 'Manajer') {
            //     // Cari wrapper divisi milik user
            //     const userDivWrapper = Array.from(document.querySelectorAll('.division-header')).find(el => el.textContent
            //         .includes(USER.division))?.closest('.division-wrapper');

            //     if (userDivWrapper) {
            //         const addColumnContainer = document.createElement('div');
            //         addColumnContainer.id = 'add-column-container';
            //         addColumnContainer.style.padding = '10px';
            //         addColumnContainer.style.minWidth = '280px';
            //         addColumnContainer.innerHTML = `
        //             <button id="add-column-btn" class="btn btn-secondary" style="width:100%">+ Add another list</button>
        //             <div id="add-column-form" style="display: none;">
        //                 <input type="text" id="new-column-name" class="input-field" placeholder="Enter list title..." style="margin-bottom:8px;">
        //                 <div style="display:flex; gap:5px;">
        //                     <button class="btn btn-primary" id="add-column-submit">Add</button>
        //                     <button class="btn btn-secondary" id="add-column-cancel">✕</button>
        //                 </div>
        //             </div>
        //         `;
            //         // Append ke dalam wrapper divisi dia sendiri, atau di sebelahnya
            //         userDivWrapper.querySelector('.division-columns').appendChild(addColumnContainer);

            //         // Re-attach listeners
            //         document.getElementById('add-column-btn').addEventListener('click', showAddColumnForm);
            //         document.getElementById('add-column-cancel').addEventListener('click', hideAddColumnForm);
            //         document.getElementById('add-column-submit').addEventListener('click', handleAddColumn);
            //     }
            // }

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
                listTitleLower.includes('complete') || listTitleLower.includes('to do');

            column.innerHTML =
                `<div class="column-header"><div class="column-title-wrapper">${titleIcon}<span class="column-title">${list.title.toUpperCase()}</span>${!isLockedTitle ? `<input type="text" class="column-title-input" value="${list.title.toUpperCase()}">` : ''}</div><span class="card-count">${list.cards.length}</span></div><div class="cards-container"></div><div class="add-card-button">+ Add a card</div>`;

            const cardsContainer = column.querySelector('.cards-container');
            list.cards.forEach(card => cardsContainer.appendChild(createCardElement(card, list, division.division)));

            const addCardButton = column.querySelector('.add-card-button');

            addCardButton.onclick = () => {
                if (USER.role !== 'Manajer' && USER.division !== column.dataset.divisionName) {
                    showToast(`You can only add cards to your own division (${USER.division}).`);
                    return;
                }
                openNewCardModal(column.dataset.listId, column.dataset.divisionId);
            };

            const titleSpan = column.querySelector('.column-title');
            if (!isLockedTitle) {
                titleSpan.onclick = () => editListTitle(column);
            } else {
                titleSpan.style.cursor = 'default';
            }
            return column;
        }

        function createCardElement(card, list, divisionName) {
            const cardEl = document.createElement('div');
            cardEl.className = `card ${card.is_completed ? 'completed' : ''}`;
            cardEl.dataset.cardId = card.id;
            cardEl.onclick = (e) => {
                if (e.target.closest('.card-complete-marker')) return;
                openCardModal(card.id);
            };
            const labelsHTML = (card.labels || []).map(labelData => {
                const labelInfo = appState.availableLabels.find(l => l.id === labelData.id) || labelData;
                return `<div class="label-pill-sm" style="background-color:${labelInfo.color}">${labelInfo.name}</div>`
            }).join('');

            const members = card.members || [];
            const maxVisibleAssignees = 3;
            let assigneesHTML = members.slice(0, maxVisibleAssignees).map(member =>
                `<div class="assignee-avatar" style="background-color: ${stringToColor(member.name)}" title="${member.name}">${getInitials(member.name)}</div>`
            ).join('');

            if (members.length > maxVisibleAssignees) {
                const remainingCount = members.length - maxVisibleAssignees;
                const remainingNames = members.slice(maxVisibleAssignees).map(m => m.name).join(', ');
                assigneesHTML += `<div class="assignee-more" title="${remainingNames}">+${remainingCount}</div>`;
            }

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

            const listTitleLower = list.title.toLowerCase();
            const completeMarkerHTML = listTitleLower.includes('done') ?
                `<div class="card-complete-marker" onclick="toggleCardComplete(event, '${card.id}')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg></div>` :
                '';

            const hasChecklist = card.checklist && card.checklist.length > 0;
            let checklistHTML = '';
            if (hasChecklist) {
                const total = card.checklist.length;
                const completed = card.checklist.filter(i => i.is_completed).length;
                const isAllDone = total > 0 && total === completed;
                checklistHTML = `
                <div class="card-footer-item ${isAllDone ? 'is-done' : ''}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="green" viewBox="0 0 16 16">
                        <path d="M14 1a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H2a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h12zM2 0a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2H2z"/>
                        <path d="M11.293 4.293a1 1 0 0 1 1.414 1.414L7.414 10l-2.121-2.121a1 1 0 0 1 1.414-1.414L7.414 7.172l3.879-3.879z"/>
                    </svg>
                    <span>${completed}/${total} Task</span>
                </div>
            `;
            }

            let priorityDisplayHTML = '';
            if (card.priority) {
                const priorityText = card.priority.charAt(0).toUpperCase() + card.priority.slice(1);
                priorityDisplayHTML = `
                <div class="card-priority-text ${card.priority}" title="Priority: ${priorityText}">
                    <svg data-testid="icon" class="priority-svg-flag ${card.priority}">
                        <use href="#priority-flag-icon"></use>
                    </svg>
                     <span>${priorityText}</span>
                </div>`;
            }

            //  Hanya Tampilkan Collaborating Divisions (Tanpa Division Utama)
            let badgesHTML = '';

            // Loop hanya untuk Collaborating Divisions
            if (card.collaborating_divisions && card.collaborating_divisions.length > 0) {
                card.collaborating_divisions.forEach(collabDiv => {

                    if (collabDiv !== divisionName) {
                        badgesHTML +=
                            `<span class="division-badge" style="background-color: #e0e7ff; color: #3730a3; margin-left: 4px;" title="Assigned Division">${collabDiv}</span>`;
                    }
                });
            }

            cardEl.innerHTML =
                `<div class="card-header">
                <div class="card-title-wrapper">
                    <div class="card-title-row">
                        <div class="card-title">${card.title}</div>
                        ${priorityDisplayHTML}
                    </div>
                    <div class="card-labels">${labelsHTML}</div>
                </div>
                ${completeMarkerHTML}
            </div>
            <div class="card-meta">
                <div class="card-assignees">${assigneesHTML}</div>
                <div class="card-meta-right"> ${dateHTML}</div>
            </div>
            <div class="card-footer-container">${checklistHTML}${commentsHTML}${badgesHTML}</div>`;

            const footerContainer = cardEl.querySelector('.card-footer-container');
            if (checklistHTML || commentsHTML || badgesHTML) {
                footerContainer.style.marginTop = '8px';
            }

            return cardEl;
        }

        const styleSheet = document.createElement("style");
        styleSheet.type = "text/css";
        styleSheet.innerText = `
        .card-footer-container { display: flex; align-items: center; gap: 12px; }
        .card-footer-item, .card-footer { display: flex; align-items: center; gap: 4px; font-size: 12px; color: #6b7280; }
        .card-footer-item svg { width: 14px; height: 14px; }
        .card-footer-item.is-done { color: #10b981; }
    `;
        document.head.appendChild(styleSheet);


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
            const division = appState.activeBoard.data.divisions[0];
            if (!division) {
                showToast('No division found to add the list to.', 'error');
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

            if (USER.role !== 'Manajer' && USER.division !== fromDivision.division) {
                showToast('You can only move cards from your own division.');
                evt.from.appendChild(evt.item);
                return;
            }
            if (USER.role !== 'Manajer' && USER.division !== toColumn.dataset.divisionName) {
                showToast('You can only move cards to your own division.');
                evt.from.appendChild(evt.item);
                return;
            }

            const fromListIndex = fromDivision.lists.findIndex(l => l.id === fromList.id);
            const fromCardIndex = fromDivision.lists[fromListIndex].cards.findIndex(c => c.id === cardId);
            const [movedCardData] = fromDivision.lists[fromListIndex].cards.splice(fromCardIndex, 1);

            const toDivision = appState.activeBoard.data.divisions.find(d => d.id_division === toDivisionId);
            const toList = toDivision.lists.find(l => l.id == toListId);
            toList.cards.splice(evt.newDraggableIndex, 0, movedCardData);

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
                const updatedBoard = await api.put(ROUTES.boards_update.replace(':id', appState.activeBoardId), {
                    data: appState.activeBoard.data
                });
                appState.activeBoard = updatedBoard;
            } catch (error) {
                showToast('Could not save changes. Please refresh.', 'error');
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

        // --- MODAL CARD & COLLABORATION LOGIC ---

        function openCardModal(cardId) {
            const {
                card,
                division
            } = findCardData(cardId);
            if (!card) return;
            appState.currentCard = JSON.parse(JSON.stringify(card));

            // Inisialisasi Collaborating Divisions jika belum ada
            if (!appState.currentCard.collaborating_divisions) {
                appState.currentCard.collaborating_divisions = [];
            }

            // Reset UI Components
            document.querySelectorAll('.modal-sidebar .section-title').forEach(el => el.style.display = '');
            document.getElementById('commentsContainer').style.display = '';
            document.getElementById('newCommentText').style.display = '';
            document.getElementById('addCommentBtn').style.display = '';
            document.querySelector('.sidebar-header-container').style.display = '';
            document.getElementById('deleteCardBtn').style.display = '';

            // Tentukan hak akses komentar
            // Logic: Manager OR Owner Division OR Collaborator
            const isManager = USER.role === 'Manajer';
            const isOwnerDivision = USER.division === division.division;
            const isCollaborator = appState.currentCard.collaborating_divisions.includes(USER.division);
            const canComment = isManager || isOwnerDivision || isCollaborator;

            // Hide/Show Input Komentar berdasarkan hak akses
            const commentInputArea = document.querySelector('.comment-input-area');
            if (commentInputArea) {
                commentInputArea.style.display = canComment ? 'block' : 'none';
            }

            document.getElementById('checklistSection').style.display = 'none';
            document.getElementById('addChecklistSection').style.display = 'none';

            const activityContainer = document.getElementById('activityContainer');
            activityContainer.classList.add('hidden');
            activityContainer.style.display = '';
            document.getElementById('toggleDetailsBtn').textContent = 'Show details';

            document.getElementById('modalCardTitle').textContent = appState.currentCard.title || 'Card Details';
            document.getElementById('cardTitle').value = appState.currentCard.title || '';
            document.getElementById('cardDescription').value = appState.currentCard.description || '';
            document.getElementById('cardQty').value = appState.currentCard.qty || '';

            setupUnitPicker();
            renderSelectedMembers();
            renderSelectedLabels();
            renderSelectedDivisions(); // [BARU] Render divisi kolaborator
            renderComments();
            renderActivityLog();
            setupDatePicker();
            updatePriorityUI(appState.currentCard.priority || null);

            // Logic Progress Bar vs Checklist
            const progressSlider = document.getElementById('cardProgress');
            const progressSection = document.querySelector('.progress-section');
            const progressValue = document.getElementById('cardProgressValue');
            const checklistSection = document.getElementById('checklistSection');
            const addChecklistSection = document.getElementById('addChecklistSection');

            const isAssemblyCard = appState.currentCard.title.startsWith('Perakitan Asset');
            const hasChecklist = appState.currentCard.hasOwnProperty('checklist');

            if (isAssemblyCard) {
                progressSection.style.display = 'none';
                checklistSection.style.display = 'none';
                addChecklistSection.style.display = 'none';
            } else if (hasChecklist) {
                progressSection.style.display = 'none';
                addChecklistSection.style.display = 'none';
                checklistSection.style.display = 'block';
                renderChecklist();
                updateChecklistProgress(appState.currentCard.progress || 0);
            } else {
                checklistSection.style.display = 'none';
                progressSection.style.display = 'block';
                addChecklistSection.style.display = 'block';

                const progress = appState.currentCard.progress || 0;
                progressSlider.value = progress;
                progressValue.textContent = `${progress}%`;

                const canEdit = (USER.role === 'Manajer' || USER.division === division.division);
                progressSlider.disabled = !canEdit;
                progressSlider.closest('.progress-container').style.opacity = canEdit ? '1' : '0.6';
                progressSlider.closest('.progress-container').style.cursor = canEdit ? 'pointer' : 'not-allowed';
            }

            openModal('cardModal');
        }

        function openNewCardModal(listId, divisionId) {
            appState.currentCard = {
                id: null,
                _listId: listId,
                _divisionId: parseInt(divisionId, 10),
                title: '',
                description: '',
                qty: null,
                unit: null,
                priority: null,
                members: [],
                labels: [],
                collaborating_divisions: [], // [BARU] Initialize empty
                start_date: null,
                due_date: null,
                progress: 0,
                is_completed: false,
                comments: [],
                activities: []
            };

            document.getElementById('modalCardTitle').textContent = 'Create New Card';
            document.getElementById('cardTitle').value = '';
            document.getElementById('cardDescription').value = '';
            document.getElementById('cardQty').value = '';

            setupUnitPicker();
            renderSelectedMembers();
            renderSelectedLabels();
            renderSelectedDivisions(); // [BARU] Render empty
            renderComments();
            renderActivityLog();
            setupDatePicker();
            updatePriorityUI(null);

            const progressSection = document.querySelector('.progress-section');
            const progressSlider = document.getElementById('cardProgress');
            const progressValue = document.getElementById('cardProgressValue');
            progressSection.style.display = 'none';
            progressSlider.value = 0;
            progressValue.textContent = '0%';
            progressSlider.disabled = false;
            progressSlider.closest('.progress-container').style.opacity = '1';
            progressSlider.closest('.progress-container').style.cursor = 'pointer';

            document.getElementById('checklistSection').style.display = 'none';
            document.getElementById('addChecklistSection').style.display = 'none';

            document.querySelector('.modal-sidebar .section-title').style.display = 'none';
            document.getElementById('commentsContainer').style.display = 'none';
            document.getElementById('newCommentText').style.display = 'none';
            document.getElementById('addCommentBtn').style.display = 'none';
            document.querySelector('.sidebar-header-container').style.display = 'none';
            document.getElementById('activityContainer').style.display = 'none';
            document.getElementById('deleteCardBtn').style.display = 'none';

            openModal('cardModal');
        }

        // --- [BARU] FUNGSI UNTUK COLLABORATING DIVISIONS ---

        function toggleDivisionsDropdown() {
            const dropdown = document.getElementById('divisionsDropdown');
            if (dropdown.classList.toggle('show')) {
                renderDivisionsDropdown();
            }
        }

        function renderDivisionsDropdown() {
            const container = document.getElementById('divisionsListContainer');
            container.innerHTML = '';

            // Ambil daftar divisi dari keys appState.allMembers
            const allDivisions = appState.activeBoard.data.divisions.map(d => d.division);

            const selectedDivs = appState.currentCard.collaborating_divisions || [];

            // Tentukan divisi pemilik kartu (untuk dikecualikan dari list)
            // Jika kartu baru, gunakan _divisionId. Jika lama, cari division data.
            let ownerDivisionName = null;
            if (appState.currentCard.id === null) {
                const divData = appState.activeBoard.data.divisions.find(d => d.id_division == appState.currentCard
                    ._divisionId);
                if (divData) ownerDivisionName = divData.division;
            } else {
                const {
                    division
                } = findCardData(appState.currentCard.id);
                if (division) ownerDivisionName = division.division;
            }

            allDivisions.forEach(divName => {
                // Jangan tampilkan divisi pemilik kartu (karena otomatis punya akses)
                if (divName === ownerDivisionName) return;

                // Cek apakah sudah dipilih
                if (selectedDivs.includes(divName)) return;

                const item = document.createElement('div');
                item.className = 'dropdown-item';
                item.textContent = divName;
                item.onclick = () => addDivisionToCard(divName);
                container.appendChild(item);
            });

            if (container.children.length === 0) {
                container.innerHTML =
                    '<div style="padding:8px; color:#888; font-size:12px;">All available divisions added.</div>';
            }
        }

        function renderSelectedDivisions() {
            const container = document.getElementById('selectedDivisionsDisplay');
            container.innerHTML = '';

            const selectedDivs = appState.currentCard.collaborating_divisions || [];

            selectedDivs.forEach(divName => {
                const pill = document.createElement('div');
                pill.className = 'member-pill'; // Reuse member pill style
                pill.style.backgroundColor = '#e0e7ff'; // Light Indigo
                pill.style.color = '#3730a3';
                // Hanya izinkan remove jika user punya akses edit
                const removeBtn =
                    `<button class="remove-pill-btn" onclick="removeDivisionFromCard('${divName}')">&times;</button>`;
                pill.innerHTML = `<span>${divName}</span>${removeBtn}`;
                container.appendChild(pill);
            });

            // Add "+" button logic
            // Hanya Manager atau Divisi Pemilik yang bisa menambah Collaborator
            let canEdit = false;
            if (USER.role === 'Manajer') {
                canEdit = true;
            } else if (appState.currentCard.id === null) {
                // Kartu baru: Cek jika user membuat di divisinya sendiri
                const divData = appState.activeBoard.data.divisions.find(d => d.id_division == appState.currentCard
                    ._divisionId);
                if (divData && USER.division === divData.division) canEdit = true;
            } else {
                const {
                    division: ownerDivision
                } = findCardData(appState.currentCard.id);
                if (ownerDivision && USER.division === ownerDivision.division) canEdit = true;
            }

            if (canEdit) {
                const addBtn = document.createElement('button');
                addBtn.className = 'add-pill-btn';
                addBtn.textContent = '+';
                addBtn.onclick = toggleDivisionsDropdown;
                container.appendChild(addBtn);
            }
        }

        async function addDivisionToCard(divName) {
            const divisions = [...(appState.currentCard.collaborating_divisions || [])];
            if (!divisions.includes(divName)) {
                divisions.push(divName);
                await saveCardDetails({
                    collaborating_divisions: divisions
                });
                renderSelectedDivisions();
            }
            document.getElementById('divisionsDropdown').classList.remove('show');
        }

        async function removeDivisionFromCard(divName) {
            const divisions = (appState.currentCard.collaborating_divisions || []).filter(d => d !== divName);
            await saveCardDetails({
                collaborating_divisions: divisions
            });
            renderSelectedDivisions();
        }


        // --- CRUD CARD OPERATIONS ---

        async function saveCardDetails(updateData) {
            if (!appState.currentCard) return;

            if (appState.currentCard.id === null) {
                // Logic CREATE New Card
                Object.assign(appState.currentCard, updateData);
                const title = document.getElementById('cardTitle').value.trim();

                if (!title) return;

                try {
                    const url = ROUTES.cards_store
                        .replace(':board', appState.activeBoardId)
                        .replace(':listId', appState.currentCard._listId);

                    const newCardData = {
                        ...appState.currentCard
                    };
                    newCardData.title = title;
                    newCardData.division_id = appState.currentCard._divisionId;

                    delete newCardData._listId;
                    delete newCardData._divisionId;
                    delete newCardData.id;

                    const createdCard = await api.post(url, newCardData);

                    appState.currentCard = {
                        ...appState.currentCard,
                        ...createdCard
                    };

                    const divisionData = appState.activeBoard.data.divisions.find(d => d.id_division == appState
                        .currentCard._divisionId);
                    const listData = divisionData.lists.find(l => l.id == appState.currentCard._listId);
                    listData.cards.push(createdCard);

                    appState.currentCard.id = createdCard.id;
                    document.getElementById('modalCardTitle').textContent = createdCard.title;

                    document.querySelector('.modal-sidebar .section-title').style.display = 'block';
                    document.getElementById('commentsContainer').style.display = 'block';
                    document.getElementById('newCommentText').style.display = 'block';
                    document.getElementById('addCommentBtn').style.display = 'inline-block';
                    document.querySelector('.sidebar-header-container').style.display = 'flex';
                    document.getElementById('activityContainer').style.display = 'block';
                    document.getElementById('deleteCardBtn').style.display = 'block';

                    document.getElementById('addChecklistSection').style.display = 'block';


                    renderActivityLog();
                    renderActiveBoard();

                } catch (error) {
                    showToast('Failed to create new card.', 'error');
                    console.error('Create card error:', error);
                }

            } else {
                // Logic UPDATE Existing Card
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

                    if (updateData.checklist) {
                        appState.currentCard.checklist = updatedCardFromServer.checklist;
                        appState.currentCard.progress = updatedCardFromServer.progress;
                        openCardModal(cardId);
                    }

                    renderActiveBoard();
                    if (updateData.title) {
                        document.getElementById('modalCardTitle').textContent = updateData.title;
                    }
                } catch (error) {
                    showToast('Failed to save changes.', 'error');
                    await switchBoard(boardId);
                }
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
            if (!name) {
                showToast('Label name cannot be empty.');
                const input = document.getElementById('labelTitleInput');
                input.style.borderColor = '#ef4444';
                setTimeout(() => {
                    input.style.borderColor = '';
                }, 2000);
                return;
            }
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
            renderActiveBoard();
            backToLabels();
        }

        async function deleteLabel() {
            if (!appState.editingLabelId) return;

            showConfirmModal('Delete Label',
                'Are you sure you want to delete this label? This will remove it from all cards.',
                async () => {
                    const labelIdToDelete = appState.editingLabelId;
                    appState.availableLabels = appState.availableLabels.filter(l => l.id !== labelIdToDelete);
                    appState.activeBoard.data.divisions.forEach(div => div.lists.forEach(list => list.cards
                        .forEach(card => {
                            if (card.labels) card.labels = card.labels.filter(l => l.id !==
                                labelIdToDelete);
                        })));
                    appState.activeBoard.data.labels = appState.availableLabels;
                    await saveBoardState();
                    renderActiveBoard();
                    backToLabels();
                });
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
            if (!appState.currentCard || !appState.currentCard.id) {
                showToast('Please add a title to the card first.');
                return;
            }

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
                showToast('Failed to add comment.', 'error');
            }
        }

        async function handleDeleteCard() {
            showConfirmModal('Delete Card', 'Are you sure you want to delete this card? This action cannot be undone.',
                async () => {
                    const cardId = appState.currentCard.id;
                    const url = ROUTES.cards_destroy
                        .replace(':board', appState.activeBoardId)
                        .replace(':cardId', cardId);

                    try {
                        await api.request('DELETE', url);

                        const {
                            list,
                            division
                        } = findCardData(cardId);
                        list.cards = list.cards.filter(c => c.id !== cardId);

                        closeModal('cardModal');
                        renderActiveBoard();
                    } catch (error) {
                        showToast('Failed to delete card.', 'error');
                        console.error('Failed to delete card:', error);
                    }
                });
        }


        function handleCommentAction(e) {
            const action = e.target.dataset.action;
            if (!action) return;

            const commentEl = e.target.closest('.comment');
            const commentId = commentEl.dataset.commentId;

            if (action === 'toggle-menu') {
                e.stopPropagation();
                const menu = e.target.closest('.comment-bubble-wrapper').querySelector('.comment-actions-menu');
                const isVisible = menu.style.display === 'block';

                document.querySelectorAll('.comment-actions-menu').forEach(m => m.style.display = 'none');

                if (!isVisible) {
                    menu.style.display = 'block';
                }
                return;
            }

            const menu = e.target.closest('.comment-actions-menu');
            if (menu) menu.style.display = 'none';


            if (action === 'delete') {
                handleDeleteComment(commentId);
            } else if (action === 'edit') {
                toggleCommentEdit(commentEl, true);
            } else if (action === 'cancel') {
                toggleCommentEdit(commentEl, false);
            } else if (action === 'save') {
                handleSaveComment(commentEl, commentId);
            }
        }

        function toggleCommentEdit(commentEl, isEditing) {
            commentEl.querySelector('.comment-text').style.display = isEditing ? 'none' : 'block';
            commentEl.querySelector('.comment-header').style.display = isEditing ? 'none' : 'block';
            commentEl.querySelector('.comment-edit-area').style.display = isEditing ? 'block' : 'none';

            const trigger = commentEl.querySelector('.comment-actions-trigger');
            if (trigger) trigger.style.display = isEditing ? 'none' : 'flex';

            if (isEditing) {
                const textarea = commentEl.querySelector('textarea');
                textarea.value = appState.currentCard.comments.find(c => c.id === commentEl.dataset.commentId).text;
                textarea.focus();
            }
        }

        async function handleSaveComment(commentEl, commentId) {
            const newText = commentEl.querySelector('textarea').value.trim();
            if (!newText) return;

            const cardId = appState.currentCard.id;
            const url = ROUTES.comments_update
                .replace(':board', appState.activeBoardId)
                .replace(':cardId', cardId)
                .replace(':commentId', commentId);

            try {
                const updatedComment = await api.put(url, {
                    text: newText
                });

                const comment = appState.currentCard.comments.find(c => c.id === commentId);
                comment.text = updatedComment.text;

                const {
                    card: originalCard
                } = findCardData(cardId);
                const originalComment = originalCard.comments.find(c => c.id === commentId);
                originalComment.text = updatedComment.text;

                renderComments();
            } catch (error) {
                showToast('Failed to save comment.', 'error');
            }
        }

        async function handleDeleteComment(commentId) {
            showConfirmModal('Delete Comment', 'Are you sure you want to delete this comment?', async () => {
                const cardId = appState.currentCard.id;
                const url = ROUTES.comments_destroy
                    .replace(':board', appState.activeBoardId)
                    .replace(':cardId', cardId)
                    .replace(':commentId', commentId);

                try {
                    await api.request('DELETE', url);

                    appState.currentCard.comments = appState.currentCard.comments.filter(c => c.id !==
                        commentId);
                    const {
                        card: originalCard
                    } = findCardData(cardId);
                    originalCard.comments = originalCard.comments.filter(c => c.id !== commentId);

                    renderComments();
                    renderActiveBoard();
                } catch (error) {
                    showToast('Failed to delete comment.', 'error');
                    console.error('Failed to delete comment:', error);
                }
            });
        }

        function renderComments() {
            const container = document.getElementById('commentsContainer');
            container.innerHTML = '';
            (appState.currentCard.comments || []).forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.dataset.commentId = item.id;

                const isCurrentUser = (item.user && USER.name && item.user.toLowerCase() === USER.name
                    .toLowerCase());
                const canEdit = (isCurrentUser || USER.role === 'Manajer');

                itemEl.className = `comment ${isCurrentUser ? 'is-current-user' : ''}`;

                const actionsTriggerHTML = `
                <button class="btn-comment-action comment-actions-trigger" data-action="toggle-menu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z"/>
                    </svg>
                </button>
            `;

                const actionsMenuHTML = `
                <div class="comment-actions-menu" style="display: none;">
                    ${isCurrentUser ? '<button class="comment-action-item" data-action="edit">Edit</button>' : ''}
                    <button class="comment-action-item" data-action="delete">Delete</button>
                </div>
            `;

                itemEl.innerHTML =
                    `
                <div class="comment-bubble-wrapper">
                    <div class="comment-bubble">
                        <div class="comment-header">
                            <span class="comment-author">${item.user}</span>
                            <span class="comment-time" data-timestamp="${item.timestamp}">${timeAgo(item.timestamp)}</span>
                        </div>
                        <div class="comment-text">${item.text.replace(/\n/g, '<br>')}</div>

                        <div class="comment-edit-area" style="display: none;">
                            <textarea class="textarea-field" style="margin-bottom: 8px;"></textarea>
                            <div>
                                <button class="btn btn-primary btn-sm" data-action="save">Save</button>
                                <button class="btn btn-secondary btn-sm" data-action="cancel">Cancel</button>
                            </div>
                        </div>
                    </div>

                    ${canEdit ? actionsTriggerHTML + actionsMenuHTML : ''}
                </div>`;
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

        // --- PRIORITAS ---
        function handlePrioritySelect(e) {
            e.preventDefault();
            const item = e.target.closest('.priority-item');
            if (!item) return;

            const priority = item.dataset.priority;

            saveCardDetails({
                priority: priority === 'none' ? null : priority
            });
            updatePriorityUI(priority);
            document.getElementById('priorityDropdown').classList.remove('show');
        }

        function updatePriorityUI(priority) {
            const toggleBtn = document.getElementById('priorityDropdownToggle');
            toggleBtn.classList.remove('priority-urgent', 'priority-high', 'priority-normal', 'priority-low',
                'priority-none');

            let htmlContent = '';
            let priorityText = 'Select Priority';

            let svgIconHTML = '';
            if (priority && priority !== 'none') {
                svgIconHTML =
                    `<svg class="priority-svg-flag-btn ${priority}" style="width:16px; height:16px; margin-right: 5px;"><use href="#priority-flag-icon"></use></svg>`;
            }

            switch (priority) {
                case 'urgent':
                    toggleBtn.classList.add('priority-urgent');
                    priorityText = 'Urgent';
                    break;
                case 'high':
                    toggleBtn.classList.add('priority-high');
                    priorityText = 'High';
                    break;
                case 'normal':
                    toggleBtn.classList.add('priority-normal');
                    priorityText = 'Normal';
                    break;
                case 'low':
                    toggleBtn.classList.add('priority-low');
                    priorityText = 'Low';
                    break;
                default:
                    toggleBtn.classList.add('priority-none');
                    break;
            }
            toggleBtn.innerHTML = svgIconHTML + priorityText;
        }

        // --- CHECKLIST ---

        async function handleAddChecklist() {
            if (!appState.currentCard || appState.currentCard.id === null) {
                showToast('Please save the card first.', 'error');
                return;
            }
            await saveCardDetails({
                checklist: []
            });
        }

        function renderChecklist() {
            const container = document.getElementById('checklistContainer');
            container.innerHTML = '';
            const items = appState.currentCard.checklist || [];

            items.forEach(item => {
                const itemEl = document.createElement('div');
                itemEl.className = 'checklist-item';
                itemEl.dataset.itemId = item.id;

                let priorityHTML = '';
                if (item.priority) {
                    priorityHTML = `
                    <div class="checklist-item-priority" title="Priority: ${item.priority}">
                        <svg class="priority-svg-flag ${item.priority}">
                            <use href="#priority-flag-icon"></use>
                        </svg>
                        ${item.priority.charAt(0).toUpperCase() + item.priority.slice(1)}
                    </div>`;
                } else {
                    priorityHTML =
                        `<div class="checklist-item-priority"></div>`;
                }

                let dueDateHTML = '';
                let isOverdue = false;
                if (item.due_date) {
                    const parts = item.due_date.split('-');
                    if (parts.length === 3) {
                        const dueDate = new Date(Date.UTC(parts[0], parts[1] - 1, parts[2]));
                        if (!isNaN(dueDate.getTime())) {
                            isOverdue = new Date(dueDate.getUTCFullYear(), dueDate.getUTCMonth(), dueDate
                                .getUTCDate()) < new Date(new Date().setUTCHours(0, 0, 0, 0));
                            dueDateHTML = `
                            <div class="checklist-item-due-date ${isOverdue ? 'overdue' : ''}" title="Due Date">
                                Due date: ${dueDate.toLocaleDateString('en-CA', { year: 'numeric', month: '2-digit', day: '2-digit' })} {{-- Format YYYY-MM-DD --}}
                            </div>`;
                        } else {
                            console.warn("Invalid date found in checklist item:", item.due_date);
                            dueDateHTML = `<div class="checklist-item-due-date">Invalid Date</div>`;
                        }
                    } else {
                        console.warn("Invalid date format found in checklist item:", item.due_date);
                        dueDateHTML = `<div class="checklist-item-due-date">Invalid Date</div>`;
                    }
                } else {
                    dueDateHTML = `<div class="checklist-item-due-date"></div>`;
                }

                const status = item.status || 'no_action';
                let triggerIcon = '';
                switch (status) {
                    case 'no_action':
                        triggerIcon = '<i class="bi bi-circle-fill"></i>';
                        break;
                    case 'on_progress':
                        triggerIcon = '<i class="bi bi-vignette"></i>';
                        break;
                    case 'pending':
                        triggerIcon = '<i class="bi bi-clock-history"></i>';
                        break;
                    case 'complete':
                        triggerIcon = '<i class="bi bi-check-circle-fill"></i>';
                        break;
                    default:
                        triggerIcon = '<i class="bi bi-dash-circle-fill"></i>';
                }

                const statusSelectorHTML = `
                <div class="checklist-status-trigger status-${status}" data-action="toggle-status-menu" title="Set status">
                    ${triggerIcon}
                    <div class="checklist-status-dropdown">
                         <div class="checklist-status-option status-no_action" data-action="set-status" data-status="no_action">
                            <i class="bi bi-dash-circle-fill"></i> No Action
                        </div>
                        <div class="checklist-status-option status-on_progress" data-action="set-status" data-status="on_progress">
                            <i class="bi bi-vignette"></i> On Progress
                        </div>
                        <div class="checklist-status-option status-pending" data-action="set-status" data-status="pending">
                            <i class="bi bi-clock-history"></i> Pending
                        </div>
                        <div class="checklist-status-option status-complete" data-action="set-status" data-status="complete">
                            <i class="bi bi-check-circle-fill"></i> Complete
                        </div>
                    </div>
                </div>
            `;


                itemEl.innerHTML = `
                <input type="checkbox" class="checklist-item-checkbox" ${item.is_completed ? 'checked' : ''}>
                ${statusSelectorHTML}

                <div class="checklist-item-content">
                    <div class="checklist-item-text ${item.is_completed ? 'is-completed' : ''}">${item.text}</div>
                </div>

                ${priorityHTML}
                ${dueDateHTML}

                <div class="checklist-item-actions">
                     <button class="btn-checklist-action edit" title="Edit item" data-action="edit">
                         <svg width="16" height="16"><use href="#icon-edit"></use></svg>
                     </button>
                     <button class="btn-checklist-action delete" title="Delete item" data-action="delete">
                          <svg width="16" height="16"><use href="#icon-trash"></use></svg>
                     </button>
                </div>

                <div class="checklist-item-editor">
                    <textarea class="input-field checklist-item-text-input">${item.text}</textarea>
                    <div class="checklist-item-editor-fields">
                        <div>
                            <label>Priority</label>
                            <select class="checklist-priority-select checklist-item-priority-input">
                                <option value="">No Priority</option>
                                <option value="low" ${item.priority === 'low' ? 'selected' : ''}>Low</option>
                                <option value="normal" ${item.priority === 'normal' ? 'selected' : ''}>Normal</option>
                                <option value="high" ${item.priority === 'high' ? 'selected' : ''}>High</option>
                                <option value="urgent" ${item.priority === 'urgent' ? 'selected' : ''}>Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label>Due Date</label>
                            <input type="date" class="checklist-item-due-date-input" value="${item.due_date || ''}">
                        </div>
                    </div>
                    <div class="checklist-item-editor-actions">
                        <button class="btn btn-primary btn-sm checklist-item-save-btn" data-action="save">Save</button>
                        <button class="btn btn-secondary btn-sm checklist-item-cancel-btn" data-action="cancel">Cancel</button>
                    </div>
                </div>
            `;

                container.appendChild(itemEl);
            });

            if (!document.getElementById('checklist-style')) {
                const styleSheet = document.createElement("style");
                styleSheet.id = 'checklist-style';
                styleSheet.type = "text/css";
                document.head.appendChild(styleSheet);
            }
        }


        function updateChecklistProgress(progress) {
            const progressValue = document.getElementById('checklistProgressValue');
            const progressBar = document.getElementById('checklistProgressBar');

            const p = Math.round(progress);
            progressValue.textContent = `${p}%`;
            progressBar.style.width = `${p}%`;

            if (p === 100) {
                progressBar.classList.add('is-done');
            } else {
                progressBar.classList.remove('is-done');
            }
        }

        async function handleAddChecklistItem() {
            const input = document.getElementById('newChecklistItemText');
            const priorityInput = document.getElementById('newChecklistPriority');
            const dueDateInput = document.getElementById('newChecklistDueDate');

            const text = input.value.trim();
            if (!text) return;

            const priority = priorityInput.value || null;
            const dueDate = dueDateInput.value || null;

            const cardId = appState.currentCard.id;
            const url = ROUTES.checklist_store
                .replace(':board', appState.activeBoardId)
                .replace(':cardId', cardId);

            try {
                const updatedCard = await api.post(url, {
                    text,
                    priority,
                    due_date: dueDate
                });

                appState.currentCard.checklist = updatedCard.checklist;
                appState.currentCard.progress = updatedCard.progress;

                const {
                    card: originalCard
                } = findCardData(cardId);
                originalCard.checklist = updatedCard.checklist;
                originalCard.progress = updatedCard.progress;

                input.value = '';
                priorityInput.value = '';
                dueDateInput.value = '';

                renderChecklist();
                updateChecklistProgress(updatedCard.progress);
                renderActiveBoard();

                closeModal('addChecklistItemModal');

            } catch (error) {
                showToast('Failed to add item.', 'error');
            }
        }

        function handleChecklistAction(e) {
            const target = e.target;
            const itemEl = target.closest('.checklist-item');
            if (!itemEl) return;

            const itemId = itemEl.dataset.itemId;

            const actionTarget = target.closest('[data-action]');
            const action = actionTarget ? actionTarget.dataset.action : null;

            if (action === 'toggle-status-menu') {
                e.stopPropagation();
                const dropdown = actionTarget.querySelector('.checklist-status-dropdown');
                if (dropdown) {
                    document.querySelectorAll('.checklist-status-dropdown.show').forEach(d => {
                        if (d !== dropdown) d.classList.remove('show');
                    });
                    dropdown.classList.toggle('show');
                }
                return;
            }

            if (action === 'set-status') {
                e.stopPropagation();
                const newStatus = actionTarget.dataset.status;
                actionTarget.closest('.checklist-status-dropdown').classList.remove('show');
                handleUpdateChecklistItem(itemId, {
                    status: newStatus
                });
                return;
            }

            const actionButton = target.closest('.btn-checklist-action');
            const btnAction = actionButton ? actionButton.dataset.action : null;

            if (btnAction === 'edit') {
                toggleChecklistEdit(itemEl, true);
            } else if (btnAction === 'delete') {
                handleDeleteChecklistItem(itemId);
            }

            const editorButton = target.closest('.checklist-item-editor-actions button');
            const editorAction = editorButton ? editorButton.dataset.action : null;
            const editorEl = target.closest('.checklist-item-editor');

            if (editorAction === 'save') {
                const newText = editorEl.querySelector('.checklist-item-text-input').value;
                const newPriority = editorEl.querySelector('.checklist-item-priority-input').value || null;
                const newDueDate = editorEl.querySelector('.checklist-item-due-date-input').value || null;
                handleUpdateChecklistItem(itemId, {
                    text: newText,
                    priority: newPriority,
                    due_date: newDueDate
                });
            } else if (editorAction === 'cancel') {
                toggleChecklistEdit(itemEl, false);
            }
        }

        function toggleChecklistEdit(itemEl, showEditor) {
            document.querySelectorAll('.checklist-item').forEach(el => {
                if (el !== itemEl) {
                    el.querySelector('.checklist-item-content').style.display = 'flex';
                    el.querySelector('.checklist-item-priority').style.display = 'flex';
                    el.querySelector('.checklist-item-due-date').style.display = 'block';
                    el.querySelector('.checklist-item-actions').style.display = 'flex';
                    el.querySelector('.checklist-item-editor').style.display = 'none';
                }
            });

            const content = itemEl.querySelector('.checklist-item-content');
            const priorityDisplay = itemEl.querySelector('.checklist-item-priority');
            const dueDateDisplay = itemEl.querySelector('.checklist-item-due-date');
            const actions = itemEl.querySelector('.checklist-item-actions');
            const editor = itemEl.querySelector('.checklist-item-editor');

            content.style.display = showEditor ? 'none' : 'flex';
            priorityDisplay.style.display = showEditor ? 'none' : 'flex';
            dueDateDisplay.style.display = showEditor ? 'none' : 'block';
            actions.style.display = showEditor ? 'none' : 'flex';
            editor.style.display = showEditor ? 'block' : 'none';

            if (showEditor) {
                const itemData = appState.currentCard.checklist.find(i => i.id === itemEl.dataset.itemId);
                if (itemData) {
                    editor.querySelector('.checklist-item-text-input').value = itemData.text;
                    editor.querySelector('.checklist-item-priority-input').value = itemData.priority || '';
                    editor.querySelector('.checklist-item-due-date-input').value = itemData.due_date || '';
                }
                editor.querySelector('textarea').focus();
            }
        }

        async function handleUpdateChecklistItem(itemId, updateData) {
            const cardId = appState.currentCard.id;
            const url = ROUTES.checklist_update
                .replace(':board', appState.activeBoardId)
                .replace(':cardId', cardId)
                .replace(':checklistItemId', itemId);

            try {
                const updatedCard = await api.put(url, updateData);

                appState.currentCard.checklist = updatedCard.checklist;
                appState.currentCard.progress = updatedCard.progress;

                const {
                    card: originalCard
                } = findCardData(cardId);
                originalCard.checklist = updatedCard.checklist;
                originalCard.progress = updatedCard.progress;

                renderChecklist();
                updateChecklistProgress(updatedCard.progress);
                renderActiveBoard();

            } catch (error) {
                showToast('Failed to update item.', 'error');
                renderChecklist();
            }
        }

        async function handleDeleteChecklistItem(itemId) {
            showConfirmModal('Delete Item', 'Are you sure you want to delete this checklist item?', async () => {
                const cardId = appState.currentCard.id;
                const url = ROUTES.checklist_destroy
                    .replace(':board', appState.activeBoardId)
                    .replace(':cardId', cardId)
                    .replace(':checklistItemId', itemId);

                try {
                    const updatedCard = await api.request('DELETE', url);

                    appState.currentCard.checklist = updatedCard.checklist;
                    appState.currentCard.progress = updatedCard.progress;

                    const {
                        card: originalCard
                    } = findCardData(cardId);
                    originalCard.checklist = updatedCard.checklist;
                    originalCard.progress = updatedCard.progress;

                    renderChecklist();
                    updateChecklistProgress(updatedCard.progress);
                    renderActiveBoard();

                } catch (error) {
                    showToast('Failed to delete item.', 'error');
                }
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
            if (!date) {
                return '';
            }
            const dateObj = new Date(date);
            if (isNaN(dateObj.getTime())) {
                console.warn("Invalid date passed to timeAgo:", date);
                return 'Invalid date';
            }

            const seconds = Math.floor((new Date() - dateObj) / 1000);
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
