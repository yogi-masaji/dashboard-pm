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
                    <i class="bi bi-plus-circle-fill me-1"></i> Create Panel
                </button>
            </div>
        @endif
    </div>
    <hr>

    {{-- Container untuk card-card --}}
    <div class="location-group-body" id="panel-task-container">
        @forelse ($panel_groups as $group)
            @php
                $group_name = $group->nama_gate;
                // Buat ID Modal yang unik untuk setiap grup
                $modal_id = 'addPanelTaskModal_' . Str::slug($group_name) . '_' . $loop->index;

                // Ambil semua sub-task yang terkait
                $child_tasks = $panel_child_tasks->where('nama_gate', $group_name);

                // Hitung progress
                $total_child_tasks = $child_tasks->count();
                $done_child_tasks = $child_tasks->whereIn('status', $infraDoneStatus)->count();
                $groupProgress = $total_child_tasks > 0 ? ($done_child_tasks / $total_child_tasks) * 100 : 0;
            @endphp
            <div class="asset-card">
                <div class="asset-card-body">
                    <div class="d-flex align-items-center">
                        <h6 class="asset-card-title mb-0">{{ $group_name }}</h6>

                        @if ($isAuthorized)
                            <div class="ms-auto d-flex gap-1">
                                <button type="button" class="btn btn-outline-primary btn-sm p-1" data-bs-toggle="modal"
                                    data-bs-target="#EditGroupModal" data-group-name="{{ $group_name }}"
                                    data-group-type="PANEL" title="Edit Nama Group">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <button type="button" class="btn btn-outline-danger btn-sm p-1" data-bs-toggle="modal"
                                    data-bs-target="#DeleteGroupModal" data-group-name="{{ $group_name }}"
                                    data-group-type="PANEL" title="Hapus Group Ini">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </div>
                        @endif
                    </div>


                    <!-- Progress Bar untuk grup -->
                    <div class="asset-card-progress">
                        <div class="progress-info">
                            <span>Progress</span>
                            <span>{{ $done_child_tasks }}/{{ $total_child_tasks }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar"
                                style="width: {{ $groupProgress }}%;" aria-valuenow="{{ $groupProgress }}"
                                aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>

                    <!-- Daftar Sub-Task -->
                    <div class="mt-3"
                        style="max-height: 250px; overflow-y: auto; border: 1px solid #eee; border-radius: 0.25rem;">
                        @forelse ($child_tasks as $task)
                            <div class="existing-task-item"
                                style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0.75rem; border-bottom: 1px solid #f0f0f0;">
                                <span style="font-size: 0.9rem; font-weight: 500;">{{ $task->task }}</span>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="existing-task-status">
                                        <span class="badge {{ getBadgeClass($task->status) }}">
                                            {{ $task->status }}
                                        </span>
                                    </span>

                                    @php
                                        // LOGIKA: Jika Authorized -> "Update" (Biru), Jika Tidak -> "Lihat" (Abu-abu)
                                        $btnText = $isAuthorized ? 'Update' : 'Lihat';
                                        $btnClass = $isAuthorized ? 'btn-primary' : 'btn-outline-secondary';
                                    @endphp

                                    <button class="btn {{ $btnClass }} btn-sm py-0 px-1"
                                        style="font-size: 0.75rem;" data-bs-toggle="modal"
                                        data-bs-target="#UpdateTaskModal" data-id-task="{{ $task->id_task }}"
                                        data-task="{{ $task->task }}" data-nama-gate="{{ $task->nama_gate }}"
                                        data-status="{{ $task->status }}" data-executor="{{ $task->executor }}"
                                        data-notes="{{ $task->notes }}" data-outstanding="{{ $task->outstanding }}"
                                        data-bukti-pekerjaan="{{ $task->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $task->bukti_pekerjaan) : '' }}">
                                        {{ $btnText }}
                                    </button>

                                    @if ($isAuthorized)
                                        <button type="button" class="btn btn-danger btn-sm py-0 px-1"
                                            style="font-size: 0.75rem;" data-bs-toggle="modal"
                                            data-bs-target="#DeleteExistingTaskModal"
                                            data-id-task="{{ $task->id_task }}" data-task-name="{{ $task->task }}"
                                            title="Hapus task ini">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="existing-task-item text-muted" style="padding: 0.5rem 0.75rem;">
                                Belum ada task.
                            </div>
                        @endforelse
                    </div>
                </div>
                <div class="asset-card-footer">
                    @if ($isAuthorized || $isOpertaionAndIT)
                        <!-- Tombol ini sekarang menargetkan ID Modal yang UNIK -->
                        <button type="button" class="btn btn-primary btn-sm w-100" data-bs-toggle="modal"
                            data-bs-target="#{{ $modal_id }}">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Task
                        </button>
                    @endif
                </div>
            </div>

            <!-- Modal "Tambah Task" (spesifik untuk grup ini) -->
            <div class="modal fade" id="{{ $modal_id }}" tabindex="-1"
                aria-labelledby="{{ $modal_id }}_label" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="{{ $modal_id }}_label">Tambah Task ke: {{ $group_name }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        {{-- Form mengarah ke route backend yang baru --}}
                        <form action="{{ route('project.infra.store_panel_task', ['project_code' => $project_code]) }}"
                            method="POST">
                            @csrf
                            <div class="modal-body">
                                <!-- Nilai 'nama_gate' diisi langsung dari $group_name -->
                                <input type="hidden" name="nama_gate" value="{{ $group_name }}">

                                <div class="mb-3">
                                    <label for="add_panel_task_name_{{ $loop->index }}" class="form-label">Nama Task
                                        Baru</label>
                                    <input type="text" class="form-control"
                                        id="add_panel_task_name_{{ $loop->index }}" name="task_name"
                                        placeholder="e.g., Pekerjaan Panel" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-floppy-fill me-1"></i> Simpan Task
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-4" id="panel-task-placeholder">
                Belum ada task group manual yang dibuat.
            </div>
        @endforelse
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
                <h5 class="modal-title" id="CreatePanelGroupModalLabel">Buat Task Pengerjaan Panel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            {{-- Form mengarah ke route backend yang baru --}}
            <form id="createPanelGroupForm"
                action="{{ route('project.infra.store_panel_group', ['project_code' => $project_code]) }}"
                method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="panel_group_name" class="form-label">Nama Panel</label>
                        <input type="text" class="form-control" id="panel_group_name" name="group_name"
                            placeholder="e.g., Panel akses - " required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-plus-circle-fill me-1"></i> Create Panel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
