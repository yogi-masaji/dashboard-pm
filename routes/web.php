<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\KantongController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TaskV2Controller;
use App\Http\Controllers\CustomTaskController;
use App\Http\Controllers\IncomePaymentController;
use App\Http\Controllers\KanbanController;
use App\Http\Controllers\HomController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\PengerjaanInfra;
use App\Http\Controllers\RabController;
use App\Http\Controllers\ProjectInfraController; // TAMBAHKAN IMPORT INI
use App\Models\User;


Route::get('/', function () {
    return view('login');
});

Route::get('/login', [UserController::class, 'index'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');


Route::middleware(['auth'])->group(function () {
    Route::get('/register', [UserController::class, 'regist'])->name('register')->middleware('role:Manajer');
    Route::post('/register', [UserController::class, 'register'])->name('register.store')->middleware('role:Manajer');
    Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('password.change');
    Route::post('/change-password', [UserController::class, 'updateUserPassword'])->name('password.update');
    Route::get('/home', [ProjectController::class, 'Index'])->name('home');
    Route::get('/project-existing', [ProjectController::class, 'ProjectExisting'])->name('project.existing');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');

    // --- MODIFIKASI RUTE USER ---
    // Rute POST/update-password diganti dengan rute PUT yang lebih standar
    // Route::post('/users/{user}/update-password', [UserController::class, 'updatePassword'])->name('users.updatePassword'); // <-- RUTE LAMA DIHAPUS
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update'); // <-- RUTE BARU UNTUK UPDATE USER LENGKAP
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    // --- AKHIR MODIFIKASI RUTE USER ---

    Route::controller(TaskV2Controller::class)->group(function () {
        // Rute lama (opsional, bisa dipertahankan atau dihapus)
        Route::get('/project/{project_code}/tasks-v2/create-step1', 'createStep1')->name('tasks.v2.create.step1');
        Route::post('/project/{project_code}/tasks-v2/store-step1', 'storeStep1')->name('tasks.v2.store.step1');

        // --- BARU: Rute untuk pembuatan task terpisah berdasarkan tipe (PM/PK) ---
        Route::get('/project/{project_code}/tasks-v2/create-step1/{type}', 'createStep1ByType')->name('tasks.v2.create.step1.by_type');
        Route::post('/project/{project_code}/tasks-v2/store-step1/{type}', 'storeStep1ByType')->name('tasks.v2.store.step1.by_type');

        // --- BARU: Rute untuk menambah access dari modal ---
        Route::post('/project/{project_code}/tasks-v2/add-access', 'addAccess')->name('tasks.v2.add.access');


        Route::get('/project/{project_code}/tasks-v2/create-step2', 'createStep2')->name('tasks.v2.create.step2');
        Route::post('/project/{project_code}/tasks-v2/store-tasks', 'storeTasks')->name('tasks.v2.store.tasks');
        Route::post('/project/{project_code}/tasks-v2/office/store', 'storeOfficeTask')->name('tasks.v2.office.store');
        Route::put('/project/{project_code}/tasks-v2/office/update', 'updateOfficeInfo')->name('tasks.v2.office.update');
        Route::put('/project/{project_code}/tasks-v2/gate/update', 'updateGateInfo')->name('tasks.v2.gate.update');
        Route::delete('/project/{project_code}/tasks-v2/office/destroy', 'destroyOfficeTask')->name('tasks.v2.office.destroy');

        // --- BARU: Rute untuk menghapus gate (PM/PK) ---
        Route::delete('/project/{project_code}/tasks-v2/gate/destroy', 'destroyGate')->name('tasks.v2.gate.destroy');

        // --- BARU: Rute untuk Pengerjaan INFRA ---
        Route::post('/project/{project_code}/tasks-v2/infra/store', 'storeInfraTask')->name('tasks.v2.infra.store');
        Route::put('/project/{project_code}/tasks-v2/infra/update', 'updateInfraInfo')->name('tasks.v2.infra.update');
        Route::delete('/project/{project_code}/tasks-v2/infra/destroy', 'destroyPloting')->name('tasks.v2.infra.destroy');
    });

    Route::put('/tasks/v2/update', [TaskV2Controller::class, 'update'])->name('tasks.v2.update');
    Route::delete('/tasks/v2/destroy', [TaskV2Controller::class, 'destroyTask'])->name('tasks.v2.destroy');
    Route::get('/tasks/v2/{id}/history', [App\Http\Controllers\TaskV2Controller::class, 'getHistory'])->name('tasks.v2.history');
    Route::get('/project/{project_code}/history', [TaskV2Controller::class, 'getProjectHistory'])->name('project.history');

    Route::get('/projects', [ProjectController::class, 'displayProjects'])->name('projects');
    Route::get('/check-status', [ProjectController::class, 'checkAndUpdateStatus'])->name('check.status');

    Route::post('/project/{project_code}/custom-tasks', [CustomTaskController::class, 'store'])->name('custom-tasks.store');
    Route::put('/custom-tasks/{customTask}', [CustomTaskController::class, 'update'])->name('custom-tasks.update');
    Route::delete('/custom-tasks/{customTask}', [CustomTaskController::class, 'destroy'])->name('custom-tasks.destroy');

    Route::middleware(['role:Admin,Manajer'])->group(function () {
        // MODIFIED: Menggunakan controller untuk bisa passing data users ke view
        Route::get('/add-project', [ProjectController::class, 'create'])->name('addproject');

        Route::post('/add-project', [ProjectController::class, 'newProject'])
            ->name('addproject.store');
    });


    Route::get('/project/{project_code}/add-kantong', [KantongController::class, 'showCurrentProject'])->name('addkantong');
    Route::post('/project/{project_code}/add-kantong', [KantongController::class, 'newKantong'])->name('addkantong.store');
    Route::delete('/projects/{project_code}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    Route::get('/project/{project_code}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    // MODIFIED: Route untuk update disesuaikan agar lebih RESTful
    Route::put('/projects/{project_code}', [ProjectController::class, 'update'])->name('projects.update');



    Route::get('/project/{project_code}/add-access', [AccessController::class, 'showAccessForm'])->name('addaccess');
    Route::post('/project/{project_code}/add-access', [AccessController::class, 'newAcc'])->name('addaccess.store');


    Route::get('/project/{project_code}/add-item', [ItemController::class, 'create'])->name('additem');
    Route::post('/project/{project_code}/add-item', [ItemController::class, 'store'])->name('additem.store');
    Route::get('/project/{project_code}/edit-item', [ItemController::class, 'edit'])->name('edititem');
    Route::put('/project/{project_code}/edit-item', [ItemController::class, 'update'])->name('edititem.update');

    // [BARU] Rute untuk membuat submission baru
    Route::get('/project/{project_code}/create-submission', [ItemController::class, 'createSubmission'])->name('submission.create');
    Route::post('/project/{project_code}/store-submission', [ItemController::class, 'storeSubmission'])->name('submission.store');


    Route::put('/projects/{project_code}/tasks/v2/timeline/{type}', [TaskV2Controller::class, 'updateTimeline'])->name('tasks.v2.timeline.update');
    // [BARU] Rute untuk log histori item
    Route::get('/project/{project_code}/item-logs', [ItemController::class, 'showLogDates'])->name('item-logs.dates');
    Route::get('/project/{project_code}/item-logs/{date}', [ItemController::class, 'showLogByDate'])->name('item-logs.details');


    // [MODIFIKASI] Rute invoice sekarang menerima {submission_version} opsional
    Route::get('/invoice/{project_code}/{submission_version?}', [InvoiceController::class, 'show'])->name('invoice');
    // [BARU] Rute untuk update item (spec & notes) dari halaman invoice
    Route::post('/invoice/{project_code}/update-items', [InvoiceController::class, 'updateItems'])->name('invoice.update_items');
    Route::get('/invoice/{project_code}/pdf/{type}/{submission_version?}', [InvoiceController::class, 'generatePDF'])->name('invoice.pdf');

    Route::get('/invoice/{project_code}/download-pdf/{type}/{submission_version?}', [InvoiceController::class, 'generatePDF'])->name('invoice.download_pdf');

    Route::get('/location/{project_name}', [ItemController::class, 'showCurrentProject'])
        ->name('location.page');
    Route::put('/location/update-entry', [ItemController::class, 'updateItemEntry'])
        ->name('update.item.entry');
    Route::put('/location/update-exit', [ItemController::class, 'updateItemExit'])
        ->name('update.item.exit');
    Route::put('/location/update-admin', [ItemController::class, 'updateItemAdmin'])
        ->name('update.item.admin');
    Route::put('/location/update-rambu', [ItemController::class, 'updateItemRambu'])
        ->name('update.item.rambu');

    Route::post('/location/create-task', [TaskController::class, 'createTask'])
        ->name('create.task');
    Route::post('/location/update-task', [TaskController::class, 'updateTask'])
        ->name('update.task');
    Route::put('/update-item-group', [ItemController::class, 'updateItemGroup'])->name('update.item.group');


    // Route untuk Kanban dan Timeline
    // MODIFIED: Rute dibuat dinamis untuk menerima board_id opsional
    Route::get('/kanban/{board_id?}', function ($board_id = null) {
        return view('Kanban.kanban', compact('board_id'));
    })->name('kanban.view');

    Route::get('/timeline/{board_id?}', function ($board_id = null) {
        return view('Kanban.timeline', compact('board_id'));
    })->name('timeline.view');


    // API routes for Kanban & Timeline functionality
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/users-by-division', [BoardController::class, 'getUsersByDivision'])->name('users.by_division');

        Route::get('/boards', [BoardController::class, 'index'])->name('boards.index');
        Route::post('/boards', [BoardController::class, 'store'])->name('boards.store')->middleware('role:Manajer');
        Route::get('/boards/{id}', [BoardController::class, 'show'])->name('boards.show');
        Route::put('/boards/{id}', [BoardController::class, 'update'])->name('boards.update');
        Route::get('/boards/{id}/full', [BoardController::class, 'showFull'])->name('boards.show.full'); // [BARU] Route API untuk Gantt
        Route::delete('/boards/{board}/cards/{cardId}', [BoardController::class, 'destroyCard'])->name('boards.cards.destroy');

        Route::post('/boards/{board}/lists/{listId}/cards', [BoardController::class, 'storeCard'])->name('boards.lists.cards.store');
        Route::put('/boards/{board}/cards/{cardId}', [BoardController::class, 'updateCard'])->name('boards.cards.update');

        Route::post('/boards/{board}/cards/{cardId}/comments', [BoardController::class, 'storeComment'])->name('boards.cards.comments.store');
        Route::put('/boards/{board}/cards/{cardId}/comments/{commentId}', [BoardController::class, 'updateComment'])->name('boards.cards.comments.update'); // [BARU] Update Comment
        Route::delete('/boards/{board}/cards/{cardId}/comments/{commentId}', [BoardController::class, 'destroyComment'])->name('boards.cards.comments.destroy');

        // [BARU] Rute untuk Checklist
        Route::post('/boards/{board}/cards/{cardId}/checklist', [BoardController::class, 'storeChecklistItem'])->name('boards.cards.checklist.store');
        Route::put('/boards/{board}/cards/{cardId}/checklist/{checklistItemId}', [BoardController::class, 'updateChecklistItem'])->name('boards.cards.checklist.update');
        Route::delete('/boards/{board}/cards/{cardId}/checklist/{checklistItemId}', [BoardController::class, 'destroyChecklistItem'])->name('boards.cards.checklist.destroy');
    });
    Route::prefix('project/{project_code}/hom')->name('hom.')->group(function () {
        // Halaman untuk menampilkan form upload dan history
        Route::get('/', [HomController::class, 'index'])->name('index');
        // Aksi untuk menyimpan file yang diupload
        Route::post('/upload', [HomController::class, 'store'])->name('store');
    });
    Route::prefix('project/{project_code}/rab')->name('rab.')->group(function () {
        // Rute untuk mengambil data history (JSON)
        Route::get('/', [RabController::class, 'index'])->name('index');
        // Aksi untuk menyimpan file yang diupload
        Route::post('/upload', [RabController::class, 'store'])->name('store');
    });
    //  Rute untuk melihat file PDF RAB berdasarkan ID history
    Route::get('/rab/view/{id}', [RabController::class, 'show'])->name('rab.show');
    // Rute untuk melihat file PDF berdasarkan ID history
    Route::get('/hom/view/{id}', [HomController::class, 'show'])->name('hom.show');
    Route::get('/pengerjaan-infra/{project_name}', [PengerjaanInfra::class, 'showCurrentProject'])->name('pengerjaan.infra');
    Route::delete('/project/{project_code}/destroy-submission/{version}', [ItemController::class, 'destroySubmission'])->name('submission.destroy');

    // Rute untuk Pengerjaan Infra
    Route::post('/project/{project_code}/tasks-v2/infra/store', [TaskV2Controller::class, 'storeInfraTask'])->name('tasks.v2.infra.store');
    Route::post('/project/{project_code}/tasks-v2/infra/store-kantong', [TaskV2Controller::class, 'storeKantongInfra'])->name('tasks.v2.infra.storeKantong');
    Route::put('/project/{project_code}/tasks-v2/infra/update', [TaskV2Controller::class, 'updateInfraInfo'])->name('tasks.v2.infra.update');
    Route::delete('/project/{project_code}/tasks-v2/infra/destroy', [TaskV2Controller::class, 'destroyPloting'])->name('tasks.v2.infra.destroy');
    Route::post('/tasks/v2/infra/{project_code}/storeUtp', [TaskV2Controller::class, 'storeUtpTask'])->name('tasks.v2.infra.storeUtp');
    Route::post('/projects/{project_code}/tasks/v2/infra/custom', [TaskV2Controller::class, 'storeCustomInfraTask'])
        ->name('tasks.v2.store.custom_infra');
    // --- RUTE BARU UNTUK PROJECT INFRA CONTROLLER ---

    // --- [BARU] RUTE UNTUK PENGERJAAN PANEL ---
    // Rute untuk menyimpan Group Task baru di tab Panel
    Route::post('/project/{project_code}/tasks-v2/panel/store-group', [ProjectInfraController::class, 'storePanelGroup'])->name('project.infra.store_panel_group');
    // Rute untuk menyimpan Sub-Task baru di tab Panel
    Route::post('/project/{project_code}/tasks-v2/panel/store-task', [ProjectInfraController::class, 'storePanelTask'])->name('project.infra.store_panel_task');
    // --- [AKHIR BARU] ---
    Route::put('/project-infra/{project_code}/update-group-name', [ProjectInfraController::class, 'updateGroupName'])->name('project.infra.update_group_name');

    Route::post('/project/{project_code}/tasks-v2/backbone/store-group', [ProjectInfraController::class, 'storeBackboneGroup'])->name('project.infra.store_backbone_group');
    // Rute untuk menyimpan Sub-Task baru di tab Backbone
    Route::post('/project/{project_code}/tasks-v2/backbone/store-task', [ProjectInfraController::class, 'storeBackboneTask'])->name('project.infra.store_backbone_task');

    Route::post('/project/{project_code}/tasks-v2/aspal/store-group', [ProjectInfraController::class, 'storeAspalGroup'])->name('project.infra.store_aspal_group');
    // Rute untuk menyimpan Sub-Task baru di tab Aspal
    Route::post('/project/{project_code}/tasks-v2/aspal/store-task', [ProjectInfraController::class, 'storeAspalTask'])->name('project.infra.store_aspal_task');
    // [BARU] Rute untuk menyimpan sub-task dari Pengerjaan Existing
    Route::post('/project/{project_code}/tasks-v2/bongkarexisting/store-group', [ProjectInfraController::class, 'storeBongkarExistingGroup'])->name('project.infra.store_bongkarexisting_group');
    // Rute untuk menyimpan Sub-Task baru di tab Bongkar
    Route::post('/project/{project_code}/tasks-v2/bongkarexisting/store-task', [ProjectInfraController::class, 'storeBongkarExistingTask'])->name('project.infra.store_bongkarexisting_task');
    Route::post('/project/{project_code}/tasks-v2/existing/store-task', [ProjectInfraController::class, 'storeExistingTask'])->name('project.infra.store_task');
    Route::delete('/project/{project_code}/tasks-v2/infra/destroy-group', [ProjectInfraController::class, 'destroyGroup'])->name('project.infra.destroy_group');
    Route::put('/project/{project_code}/tasks-v2/group/update', [TaskV2Controller::class, 'updateGroupName'])->name('tasks.v2.group.update');
    Route::delete('/project/{project_code}/tasks-v2/group/destroy', [TaskV2Controller::class, 'destroyGroup'])->name('tasks.v2.group.destroy');
});

Route::get('/income-payment', [IncomePaymentController::class, 'index'])->name('income.index');
Route::post('/get-income-payment', [IncomePaymentController::class, 'getIncomePayment'])->name('income.get');
Route::post('/get-lost-income', [IncomePaymentController::class, 'getLostIncomePayment'])->name('income.lost.get');

// [MODIFIKASI] Menambahkan route untuk Edit Access
Route::get('/project/{project_code}/add-access', [App\Http\Controllers\ProjectController::class, 'addAccess'])->name('project.addaccess')->middleware('auth');
Route::get('/project/{project_code}/edit-access', [App\Http\Controllers\ProjectController::class, 'editAccess'])->name('project.editaccess')->middleware('auth');
Route::post('/project/{project_code}/store-access', [App\Http\Controllers\ProjectController::class, 'storeAccess'])->name('project.storeaccess')->middleware('auth');

Route::post('/get-rekap-income', [IncomePaymentController::class, 'getRekapIncome'])->name('income.recap.get');
