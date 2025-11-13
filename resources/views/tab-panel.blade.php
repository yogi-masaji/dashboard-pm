<!-- [BARU] Tab Pane Pengerjaan Panel -->
<div class="tab-pane fade" id="infra-panel" role="tabpanel" aria-labelledby="infra-panel-tab">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
        <div>
            <h5 class="text-primary mb-0"><strong>PENGERJAAN PANEL</strong></h5>

        </div>

        {{-- Hanya tampilkan tombol jika user berwenang --}}
        @if ($isAuthorized)
            <div class="btn-group mt-2 mt-md-0" role="group">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#CreatePanelGroupModal">
                    <i class="bi bi-plus-circle-fill me-1"></i> Create Task Panel
                </button>
            </div>
        @endif
    </div>
    <hr>

    {{-- Container untuk card-card yang dibuat secara manual --}}
    <div class="location-group-body" id="panel-task-container">
        {{-- Card akan ditambahkan di sini oleh JavaScript --}}
        <div classp="text-center text-muted py-4" id="panel-task-placeholder">
            Belum ada task group manual yang dibuat.
        </div>
    </div>

</div>


{{-- =============================================================================== --}}
{{-- MODALS UNTUK TAB PANEL --}}
{{-- =============================================================================== --}}

<!-- [BARU] Modal 1: Membuat Group Task Baru (Panel) -->
<div class="modal fade" id="CreatePanelGroupModal" tabindex="-1" aria-labelledby="CreatePanelGroupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="CreatePanelGroupModalLabel">Buat Task Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="createPanelGroupForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="panel_group_name" class="form-label">Nama Task</label>
                        <input type="text" class="form-control" id="panel_group_name"
                            placeholder="e.g., Pengecekan CCTV Area Lobi" required>
                        <div class="invalid-feedback" id="panel_group_name_error">Nama grup sudah ada.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle-fill me-1"></i> Buat Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- [BARU] Modal 2: Menambah Sub-Task ke Group (Panel) -->
<div class="modal fade" id="AddPanelSubTaskModal" tabindex="-1" aria-labelledby="AddPanelSubTaskModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="AddPanelSubTaskModalLabel">Tambah Task ke: </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addPanelSubTaskForm">
                <div class="modal-body">
                    {{-- Hidden input untuk menyimpan nama grup yang sedang ditargetkan --}}
                    <input type="hidden" id="add_panel_subtask_group_name" name="nama_gate">

                    <div class="mb-3">
                        <label for="add_panel_subtask_name" class="form-label">Nama Task Baru</label>
                        <input type="text" class="form-control" id="add_panel_subtask_name" name="task_name"
                            placeholder="e.g., Pengecatan ulang" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-floppy-fill me-1"></i> Simpan Task
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


<!-- [BARU] Modal 3: Update Sub-Task (Panel) -->
{{-- Ini adalah klon dari UpdateTaskModal, tetapi dikontrol penuh oleh JS --}}
<div class="modal fade" id="UpdatePanelSubTaskModal" tabindex="-1" aria-labelledby="UpdatePanelSubTaskModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="UpdatePanelSubTaskModalLabel">Update Task Progress (Manual)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Tidak ada form action, karena semua dikelola JS --}}
            <div class="modal-body">
                <input type="hidden" id="panel_modal_sub_task_id">

                <div class="mb-3">
                    <label class="form-label">Nama Group:</label>
                    <input type="text" class="form-control" id="panel_modal_nama_gate" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Task:</label>
                    <input type="text" class="form-control" id="panel_modal_task" readonly>
                </div>

                <div class="mb-3">
                    <label for="panel_modal_status" class="form-label">Status:</label>
                    <select class="form-select" id="panel_modal_status">
                        {{-- Status list akan di-inject dari variabel Blade --}}
                    </select>
                </div>

                <div class="mb-3">
                    <label for="panel_modal_executor" class="form-label">Executor:</label>
                    <input type="text" class="form-control" id="panel_modal_executor">
                </div>

                <div class="mb-3">
                    <label for="panel_modal_notes" class="form-label">Update Notes:</label>
                    <textarea class="form-control" id="panel_modal_notes" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label for="panel_modal_outstanding" class="form-label">Outstanding:</label>
                    <textarea class="form-control" id="panel_modal_outstanding" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submit-panel-task-update-btn">Submit</button>
            </div>
        </div>
    </div>
</div>


{{-- =============================================================================== --}}
{{-- SCRIPT UNTUK TAB PANEL --}}
{{-- =============================================================================== --}}
{{-- Script ini harus dimuat setelah 'pengerjaaninfra.blade.php' memuat script utamanya,
     atau variabel seperti '$isAuthorized' tidak akan terdefinisi.
     Cara terbaik adalah meletakkannya di dalam 'pengerjaaninfra.blade.php'
     di dalam event DOMContentLoaded.

     Namun, untuk memenuhi permintaan @include, kita letakkan script di sini
     dan pastikan 'pengerjaaninfra.blade.php' sudah mendefinisikan
     variabel-variabel JS yang kita butuhkan di scope global.

     Kita akan membungkus ini dalam listener DOMContentLoaded untuk memastikan
     elemen-elemen modal sudah ada.
--}}

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Variabel & Elemen ---
        const panelTaskContainer = document.getElementById('panel-task-container');
        const panelTaskPlaceholder = document.getElementById('panel-task-placeholder');

        // Modal 1: Create Group
        const createPanelGroupModalEl = document.getElementById('CreatePanelGroupModal');
        const createPanelGroupModal = new bootstrap.Modal(createPanelGroupModalEl);
        const createPanelGroupForm = document.getElementById('createPanelGroupForm');
        const panelGroupNameInput = document.getElementById('panel_group_name');
        const panelGroupNameError = document.getElementById('panel_group_name_error');

        // Modal 2: Add Sub-task
        const addPanelSubTaskModalEl = document.getElementById('AddPanelSubTaskModal');
        const addPanelSubTaskModal = new bootstrap.Modal(addPanelSubTaskModalEl);
        const addPanelSubTaskForm = document.getElementById('addPanelSubTaskForm');
        const addPanelSubTaskGroupName = document.getElementById('add_panel_subtask_group_name');
        const addPanelSubTaskName = document.getElementById('add_panel_subtask_name');
        const addPanelSubTaskModalLabel = document.getElementById('AddPanelSubTaskModalLabel');

        // Modal 3: Update Sub-task
        const updatePanelSubTaskModalEl = document.getElementById('UpdatePanelSubTaskModal');
        const updatePanelSubTaskModal = new bootstrap.Modal(updatePanelSubTaskModalEl);
        const updatePanelSubmitBtn = document.getElementById('submit-panel-task-update-btn');
        const updatePanelModalTaskId = document.getElementById('panel_modal_sub_task_id');
        const updatePanelModalGate = document.getElementById('panel_modal_nama_gate');
        const updatePanelModalTask = document.getElementById('panel_modal_task');
        const updatePanelModalStatus = document.getElementById('panel_modal_status');
        const updatePanelModalExecutor = document.getElementById('panel_modal_executor');
        const updatePanelModalNotes = document.getElementById('panel_modal_notes');
        const updatePanelModalOutstanding = document.getElementById('panel_modal_outstanding');
        const updatePanelModalTitle = document.getElementById('UpdatePanelSubTaskModalLabel');


        // --- Ambil Variabel Global dari pengerjaaninfra.blade.php ---
        // Pastikan variabel ini sudah didefinisikan di scope global oleh pengerjaaninfra.blade.php
        const isAuthorized = {{ $isAuthorized ? 'true' : 'false' }};
        const authUserName = "{{ auth()->check() ? auth()->user()->name : 'Guest' }}";
        const infraStatusList = @json($infraStatusList);

        // --- Isi Pilihan Status untuk Modal Update ---
        if (infraStatusList && updatePanelModalStatus) {
            infraStatusList.forEach(status => {
                const option = document.createElement('option');
                option.value = status;
                option.textContent = status;
                updatePanelModalStatus.appendChild(option);
            });
        }

        // --- Fungsi Helper ---

        /**
         * Fungsi getBadgeClass (salinan dari pengerjaaninfra.blade.php)
         */
        const getPanelBadgeClass = (status) => {
            switch (status) {
                case 'Terpasang':
                    return 'bg-primary';
                case 'Aktif':
                    return 'bg-success';
                case 'Belum Aktif':
                    return 'bg-info text-dark';
                case 'Tidak Pakai':
                    return 'bg-secondary';
                case 'Belum Dikerjakan':
                    return 'bg-warning text-dark';
                case 'Terseting Belum Terpasang':
                    return 'bg-info text-dark';
                case 'Belum Dikerjakan':
                    return 'bg-light text-dark';
                case 'Belum Terpasang':
                    return 'bg-warning text-dark';
                case 'Existing':
                    return 'bg-secondary';
                default:
                    return 'bg-dark';
            }
        };

        /**
         * Mengecek apakah grup task sudah ada
         */
        const groupExists = (groupName) => {
            return !!panelTaskContainer.querySelector(
                `.asset-card[data-group-name="${groupName}"]`);
        };

        /**
         * Membuat dan menampilkan Card Group Task baru
         */
        const createGroupCard = (groupName) => {
            if (panelTaskPlaceholder) {
                panelTaskPlaceholder.style.display = 'none'; // Sembunyikan placeholder
            }

            const card = document.createElement('div');
            card.className = 'asset-card';
            card.setAttribute('data-group-name', groupName);

            // Perbarui tombol hanya jika user berwenang
            const footerButton = isAuthorized ?
                `<button type="button" class="btn btn-primary btn-sm w-100"
                         data-bs-toggle="modal" data-bs-target="#AddPanelSubTaskModal"
                         data-group-name="${groupName}">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Task
                 </button>` :
                '';

            card.innerHTML = `
                <div class="asset-card-body">
                    <h6 class="asset-card-title">${groupName}</h6>

                    <!-- Progress Bar (dikelola JS) -->
                    <div class="asset-card-progress">
                        <div class="progress-info">
                            <span>Progress</span>
                            <span class="panel-progress-text">0/0</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary panel-progress-bar" role="progressbar"
                                 style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                                 aria-valuemax="100"></div>
                        </div>
                    </div>

                    <!-- Daftar Sub-Task -->
                    <div class="mt-3 panel-sub-task-list"
                         style="max-height: 250px; overflow-y: auto; border: 1px solid #eee; border-radius: 0.25rem;">
                         <div class="panel-sub-task-placeholder text-muted" style="padding: 0.5rem 0.75rem;">
                            Belum ada task.
                         </div>
                    </div>
                </div>
                <div class="asset-card-footer">
                    ${footerButton}
                </div>
            `;

            panelTaskContainer.appendChild(card);
        };

        /**
         * Membuat dan menampilkan item Sub-Task baru
         */
        const createSubTaskItem = (groupName, taskName) => {
            const card = panelTaskContainer.querySelector(
                `.asset-card[data-group-name="${groupName}"]`);
            if (!card) return;

            const subTaskList = card.querySelector('.panel-sub-task-list');
            const placeholder = subTaskList.querySelector('.panel-sub-task-placeholder');
            if (placeholder) {
                placeholder.style.display = 'none'; // Sembunyikan placeholder
            }

            const subTaskId = 'panel-task-' + Date.now(); // ID unik untuk elemen DOM
            const status = 'Belum Dikerjakan';
            const badgeClass = getPanelBadgeClass(status);

            const item = document.createElement('div');
            item.className = 'existing-task-item';
            item.id = subTaskId;
            item.setAttribute('data-task-name', taskName); // Simpan data di elemen
            item.setAttribute('data-status', status);
            item.setAttribute('data-notes', '');
            item.setAttribute('data-outstanding', '');
            item.setAttribute('data-executor', '');
            item.style =
                "display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0.75rem; border-bottom: 1px solid #f0f0f0;";

            const authButtons = isAuthorized ?
                `<!-- Tombol Update Status (Pencil) -->
                 <button class="btn btn-primary btn-sm py-0 px-1 panel-update-btn"
                         style="font-size: 0.75rem;"
                         data-bs-toggle="modal"
                         data-bs-target="#UpdatePanelSubTaskModal"
                         data-sub-task-id="${subTaskId}"
                         data-group-name="${groupName}">
                     Update
                 </button>
                 <button type="button" class="btn btn-danger btn-sm py-0 px-1 panel-delete-btn"
                         style="font-size: 0.75rem;"
                         data-sub-task-id="${subTaskId}"
                         title="Hapus task ini">
                     <i class="bi bi-trash"></i>
                 </button>` :
                `<!-- Tombol Lihat (jika tidak berwenang) -->
                 <button class="btn btn-outline-secondary btn-sm py-0 px-1 panel-update-btn"
                         style="font-size: 0.75rem;"
                         data-bs-toggle="modal"
                         data-bs-target="#UpdatePanelSubTaskModal"
                         data-sub-task-id="${subTaskId}"
                         data-group-name="${groupName}">
                     Lihat
                 </button>`;


            item.innerHTML = `
                <span style="font-size: 0.9rem; font-weight: 500;">${taskName}</span>
                <div class="d-flex align-items-center gap-2">
                    <span class="existing-task-status">
                        <span class="badge ${badgeClass}">${status}</span>
                    </span>
                    ${authButtons}
                </div>
            `;

            subTaskList.appendChild(item);

            // Tambah event listener untuk tombol Hapus BARU
            if (isAuthorized) {
                item.querySelector('.panel-delete-btn').addEventListener('click', function() {
                    const id = this.getAttribute('data-sub-task-id');
                    const taskItem = document.getElementById(id);
                    if (taskItem) {
                        const card = taskItem.closest('.asset-card');
                        taskItem.remove();
                        updateCardProgress(card); // Perbarui progress setelah menghapus
                    }
                });
            }

            updateCardProgress(card); // Perbarui progress setelah menambah
        };

        /**
         * Memperbarui progress bar pada card
         */
        const updateCardProgress = (card) => {
            if (!card) return;

            const subTaskItems = card.querySelectorAll('.existing-task-item');
            const totalTasks = subTaskItems.length;

            let doneTasks = 0;
            const doneStatus = ['Aktif', 'Terpasang', 'Tidak Pakai', 'Existing']; // Status "selesai"

            subTaskItems.forEach(item => {
                if (doneStatus.includes(item.getAttribute('data-status'))) {
                    doneTasks++;
                }
            });

            const progress = totalTasks > 0 ? (doneTasks / totalTasks) * 100 : 0;

            card.querySelector('.panel-progress-text').textContent = `${doneTasks}/${totalTasks}`;
            card.querySelector('.panel-progress-bar').style.width = `${progress}%`;
            card.querySelector('.panel-progress-bar').setAttribute('aria-valuenow', progress);
        };


        // --- Event Listener ---

        // 1. Submit Form: Create Group
        createPanelGroupForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const groupName = panelGroupNameInput.value.trim();

            if (groupExists(groupName)) {
                panelGroupNameInput.classList.add('is-invalid');
                panelGroupNameError.style.display = 'block';
                return;
            }

            panelGroupNameInput.classList.remove('is-invalid');
            panelGroupNameError.style.display = 'none';

            if (groupName) {
                createGroupCard(groupName);
                createPanelGroupModal.hide();
                this.reset();
            }
        });

        // 2. Tampilkan Modal: Add Sub-Task
        addPanelSubTaskModalEl.addEventListener('show.bs.modal', function(e) {
            const button = e.relatedTarget;
            const groupName = button.getAttribute('data-group-name');

            addPanelSubTaskGroupName.value = groupName;
            addPanelSubTaskModalLabel.textContent = `Tambah Task ke: ${groupName}`;
        });

        // 3. Submit Form: Add Sub-Task
        addPanelSubTaskForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const groupName = addPanelSubTaskGroupName.value;
            const taskName = addPanelSubTaskName.value.trim();

            if (groupName && taskName) {
                createSubTaskItem(groupName, taskName);
                addPanelSubTaskModal.hide();
                this.reset();
            }
        });

        // 4. Tampilkan Modal: Update Sub-Task
        updatePanelSubTaskModalEl.addEventListener('show.bs.modal', function(e) {
            const button = e.relatedTarget;
            const subTaskId = button.getAttribute('data-sub-task-id');
            const groupName = button.getAttribute('data-group-name');
            const subTaskItem = document.getElementById(subTaskId);

            if (!subTaskItem) return;

            // Ambil data terbaru dari atribut data-* elemen
            const taskName = subTaskItem.getAttribute('data-task-name');
            const status = subTaskItem.getAttribute('data-status');
            const executor = subTaskItem.getAttribute('data-executor');
            const notes = subTaskItem.getAttribute('data-notes');
            const outstanding = subTaskItem.getAttribute('data-outstanding');

            // Isi modal
            updatePanelModalTaskId.value = subTaskId;
            updatePanelModalGate.value = groupName;
            updatePanelModalTask.value = taskName;
            updatePanelModalStatus.value = status;
            updatePanelModalExecutor.value = executor || authUserName; // Default ke user yg login
            updatePanelModalNotes.value = notes;
            updatePanelModalOutstanding.value = outstanding;

            // Atur otorisasi
            if (isAuthorized) {
                updatePanelModalTitle.textContent = 'Update Task Progress (Manual)';
                updatePanelModalStatus.disabled = false;
                updatePanelModalExecutor.disabled = false;
                updatePanelModalNotes.disabled = false;
                updatePanelModalOutstanding.disabled = false;
                updatePanelSubmitBtn.style.display = 'block';
            } else {
                updatePanelModalTitle.textContent = 'Lihat Task Progress (Manual)';
                updatePanelModalStatus.disabled = true;
                updatePanelModalExecutor.disabled = true;
                updatePanelModalNotes.disabled = true;
                updatePanelModalOutstanding.disabled = true;
                updatePanelSubmitBtn.style.display = 'none';
            }
        });

        // 5. Submit Update: Tombol "Submit" pada Modal Update
        updatePanelSubmitBtn.addEventListener('click', function() {
            const subTaskId = updatePanelModalTaskId.value;
            const subTaskItem = document.getElementById(subTaskId);
            if (!subTaskItem) return;

            // Ambil nilai baru dari modal
            const newStatus = updatePanelModalStatus.value;
            const newExecutor = updatePanelModalExecutor.value;
            const newNotes = updatePanelModalNotes.value;
            const newOutstanding = updatePanelModalOutstanding.value;

            // Update 1: Tampilan visual di daftar
            const statusBadge = subTaskItem.querySelector('.existing-task-status .badge');
            statusBadge.textContent = newStatus;
            statusBadge.className = `badge ${getPanelBadgeClass(newStatus)}`;

            // Update 2: Simpan data baru ke atribut data-* elemen
            subTaskItem.setAttribute('data-status', newStatus);
            subTaskItem.setAttribute('data-executor', newExecutor);
            subTaskItem.setAttribute('data-notes', newNotes);
            subTaskItem.setAttribute('data-outstanding', newOutstanding);

            // Perbarui progress card
            const card = subTaskItem.closest('.asset-card');
            updateCardProgress(card);

            // Tutup modal
            updatePanelSubTaskModal.hide();
        });

    });
</script>
