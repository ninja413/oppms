<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\DashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\WorkerController;
use App\Http\Controllers\User\PlantationController;
use App\Http\Controllers\ProblemTaskController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\WorkerLoginController;
use App\Http\Controllers\User\CashFlowController;
use App\Http\Controllers\User\TaskController;
use App\Http\Controllers\User\WorkerExpenseController;
use App\Http\Controllers\User\WorkerTaskController;
use App\Http\Controllers\PaymentController;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('home');
});

//worker login
Route::get('/worker/login', [WorkerLoginController::class, 'showLoginForm'])->name('worker.login');
Route::post('/worker/login', [WorkerLoginController::class, 'login'])->name('worker.login.submit');
Route::post('worker/logout', [WorkerLoginController::class, 'workerLogout'])->name('worker.logout');
//User
Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('register', [RegisteredUserController::class, 'store']);
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/payment/form', [PaymentController::class, 'showPaymentForm'])->name('payment');
Route::post('/payment/process', [PaymentController::class, 'processPayment'])->name('payment.process');
Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
Route::get('/payment/fail', [PaymentController::class, 'paymentFail'])->name('payment.fail');

Route::middleware(['auth','check.subscription'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile routes
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    //Worker
    Route::get('/workers/create', [WorkerController::class, 'create'])->name('workers.create');
    Route::get('/workers/reports', [WorkerController::class, 'generateReport'])->name('workers.reports');
    Route::post('/workers', [WorkerController::class, 'store'])->name('workers.store');
    Route::get('/workers', [WorkerController::class, 'index'])->name('workers.index');
    Route::get('/workers/{worker}', [WorkerController::class, 'show'])->name('workers.show');
    Route::get('/workers/{worker}/edit', [WorkerController::class, 'edit'])->name('workers.edit');
    Route::put('/workers/{worker}', [WorkerController::class, 'update'])->name('workers.update');
    Route::delete('/workers/{worker}/deactivate', [WorkerController::class, 'destroy'])->name('workers.destroy');
    Route::delete('/workers/{worker}/activate', [WorkerController::class, 'activate'])->name('workers.activate');

    //Plantation
    Route::get('/plantations', [PlantationController::class, 'index'])->name('plantations.index');
    Route::get('/plantations/create', [PlantationController::class, 'create'])->name('plantations.create');
    Route::post('/plantations', [PlantationController::class, 'store'])->name('plantations.store');
    Route::get('/plantations/{plantation}/edit', [PlantationController::class, 'edit'])->name('plantations.edit');
    Route::put('/plantations/{plantation}', [PlantationController::class, 'update'])->name('plantations.update');
    Route::delete('/plantations/{plantation}', [PlantationController::class, 'destroy'])->name('plantations.destroy');
    Route::get('/plantations/{plantation}', [PlantationController::class, 'show'])->name('plantations.show');

    //Worker Plantation
    Route::get('/plantation_worker', [PlantationController::class, 'pwindex'])->name('plantation_workers.index');
    Route::get('/plantations_worker/{plantation}/assign_worker', [PlantationController::class, 'showAssignWorkersForm'])->name('plantations.assign.show');
    Route::post('/plantations_worker/{plantation}/assign', [PlantationController::class, 'assignWorkers'])->name('plantations.assign');
    Route::post('/plantations_worker/{plantation}/unassignWorker', [PlantationController::class, 'unassignWorker'])->name('plantations.unassignWorker');
    Route::get('/plantations_worker/{plantation}/assign_manager', [PlantationController::class, 'showAssignManagerForm'])->name('plantations.assignm.show');

    //Problem
    Route::get('/plantation_problem', [ProblemTaskController::class, 'index'])->name('plantations.problems');
    Route::get('/plantations_problem/{plantation}/problem', [ProblemTaskController::class, 'show'])->name('problem.show');
    Route::get('/plantation/{plantation}/problem/create', [ProblemTaskController::class, 'create'])->name('problem.create');
    Route::post('/problem-tasks', [ProblemTaskController::class, 'store'])->name('problem_tasks.store');
    Route::get('/plantations/{plantation}/problem_tasks/{problemTask}/edit', [ProblemTaskController::class, 'edit'])->name('problem.edit');
    Route::get('/plantations/{plantation}/problem_tasks/{problemTask}/view', [ProblemTaskController::class, 'view'])->name('problem.view');
    Route::put('/plantations/{plantation}/problem_tasks/{problemTask}', [ProblemTaskController::class, 'update'])->name('problem.update');
    Route::delete('/plantations/{plantation}/problem_tasks/{problemTask}', [ProblemTaskController::class, 'destroy'])->name('problem.destroy');
    Route::match(['get', 'post'], '/problem-tasks/{problemTaskId}/assign-workers', [ProblemTaskController::class, 'assignWorkers'])->name('problemTasks.assignWorkers');
    Route::post('/problem-tasks/{problemTaskId}/unassign-worker/{workerId}', [ProblemTaskController::class, 'unassignWorker'])->name('problemTasks.unassignWorker');

    //Category
    Route::get('/plantations/{plantation}/manage_categories', [PlantationController::class, 'manageCategories'])->name('manage_categories');
    Route::post('/plantations/{plantation}/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/plantations/{plantation}/categories/{category}/update', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/plantations/{plantation}/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    //Update status
    Route::post('/problem_tasks/{problemTaskId}/approve', [ProblemTaskController::class, 'approve'])->name('problemTasks.approve');
    Route::post('/problem_tasks/{problemTaskId}/reject', [ProblemTaskController::class, 'reject'])->name('problemTasks.reject');
    Route::post('/problem_tasks/{problemTaskId}/complete', [ProblemTaskController::class, 'complete'])->name('problemTasks.complete');
    Route::post('/problem_tasks/{problemTaskId}/finish', [ProblemTaskController::class, 'finish'])->name('problemTasks.finish');

    //Report
    Route::get('/reports/generate/form/{plantation}', [ReportController::class, 'showForm'])->name('reports.form');
    Route::post('/reports/generate/generate/{plantation}', [ReportController::class, 'generateProblemTaskReport'])->name('reports.generate');

    //Expenses
    Route::get('/cashFlow', [CashFlowController::class, 'addCashFlowPage'])->name('cashFlow.create.page');
    Route::post('/cashFlows', [CashFlowController::class, 'store'])->name('cashFlows.store');
    Route::get('/cashFlows', [CashFlowController::class, 'index'])->name('cashFlows.index');
    Route::get('/cashFlows/{cashFlow}/edit', [CashFlowController::class, 'edit'])->name('cashFlows.edit');
    Route::delete('/cashFlows/{cashFlow}', [CashFlowController::class, 'destroy'])->name('cashFlows.destroy');
    Route::post('/cashFlows/destroyMultiple', [CashFlowController::class, 'destroyMultiple'])->name('cashFlows.destroyMultiple');
    Route::get('/cashFlows/{cashFlow}', [CashFlowController::class, 'show'])->name('cashFlows.show');
    Route::put('/cashFlows/{cashFlow}', [CashFlowController::class, 'update'])->name('cashFlows.update');
    Route::get('/cashFlow/generateReport', [CashFlowController::class, 'generateReportForm'])->name('cashFlows.generateReportForm');
    Route::post('/cashFlow/generateReport', [CashFlowController::class, 'generateReport'])->name('cashFlows.generateReport');
    Route::get('/cashFlow/pending', [CashFlowController::class, 'pending'])->name('cashFlows.pending');
    Route::post('/cashFlow/{expense}/approve', [CashFlowController::class, 'approve'])->name('cashFlows.approve');
    Route::post('/cashFlow/{expense}/reject', [CashFlowController::class, 'reject'])->name('cashFlows.reject');




    //Task
    Route::get('/tasks/selectPlantation', [TaskController::class, 'selectPlantationForTask'])->name('tasks.selectPlantation');
    Route::get('/task', [TaskController::class, 'addTaskPage'])->name('task.create.page');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/task', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/destroyMultiple', [TaskController::class, 'destroyMultiple'])->name('tasks.destroyMultiple');
    Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::get('/tasks/add/{plantationId}', [TaskController::class, 'addTaskPage'])->name('tasks.add.page');

});




Route::middleware(['auth:worker', 'check.owner.subscription', 'check.worker.status', 'isManager'])->group(function () {

        Route::get('/manager_dashboard',  [DashboardController::class, 'manager'])->name('manager.dashboard');

        //Plantation
        Route::get('/manager/plantations', [PlantationController::class, 'managerIndex'])->name('plantations.manager.index');
        Route::get('/manager/plantations/{plantation}', [PlantationController::class, 'managerShow'])->name('plantations.manager.show');

        //Worker
        Route::get('/manager/workers/create', [WorkerController::class, 'managerCreate'])->name('workers.manager.create');
        Route::get('/manager/workers/reports', [WorkerController::class, 'ManagergenerateReport'])->name('manager.workers.reports');
        Route::post('/manager/workers', [WorkerController::class, 'managerStore'])->name('workers.manager.store');
        Route::get('/manager/workers', [WorkerController::class, 'managerIndex'])->name('workers.manager.index');
        Route::get('/manager/workers/{worker}', [WorkerController::class, 'managerShow'])->name('workers.manager.show');
        Route::get('/manager/workers/{worker}/edit', [WorkerController::class, 'managerEdit'])->name('workers.manager.edit');
        Route::put('/manager/workers/{worker}', [WorkerController::class, 'managerUpdate'])->name('workers.manager.update');
        Route::delete('/manager/workers/{worker}/deactivate', [WorkerController::class, 'managerDestroy'])->name('workers.manager.destroy');
        Route::delete('/manager/workers/{worker}/activate', [WorkerController::class, 'managerActivate'])->name('workers.manager.activate');

        //Worker Plantation
        Route::get('/manager/plantation_worker', [PlantationController::class, 'managerPwindex'])->name('plantation_workers.manager.index');
        Route::get('/manager/plantations_worker/{plantation}/assign_worker', [PlantationController::class, 'managerShowAssignWorkersForm'])->name('plantations.manager.assign.show');
        Route::post('/manager/plantations_worker/{plantation}/assign', [PlantationController::class, 'managerAssignWorkers'])->name('plantations.manager.assign');
        Route::post('/manager/plantations_worker/{plantation}/unassignWorker', [PlantationController::class, 'managerUnassignWorker'])->name('plantations.manager.unassignWorker');

        //Problem
        Route::get('/manager/plantation_problem', [ProblemTaskController::class, 'managerIndex'])->name('plantations.manager.problems');
        Route::get('/manager/plantations_problem/{plantation}/problem', [ProblemTaskController::class, 'managerShow'])->name('problem.manager.show');
        Route::get('/manager/plantation/{plantation}/problem/create', [ProblemTaskController::class, 'managerCreate'])->name('problem.manager.create');
        Route::post('/manager/problem-tasks', [ProblemTaskController::class, 'managerStore'])->name('problem_tasks.manager.store');
        Route::get('/manager/plantations/{plantation}/problem_tasks/{problemTask}/edit', [ProblemTaskController::class, 'managerEdit'])->name('problem.manager.edit');
        Route::get('/manager/plantations/{plantation}/problem_tasks/{problemTask}/view', [ProblemTaskController::class, 'managerView'])->name('problem.manager.view');
        Route::put('/manager/plantations/{plantation}/problem_tasks/{problemTask}', [ProblemTaskController::class, 'managerUpdate'])->name('problem.manager.update');
        Route::delete('/manager/plantations/{plantation}/problem_tasks/{problemTask}', [ProblemTaskController::class, 'managerDestroy'])->name('problem.manager.destroy');
        Route::match(['get', 'post'], '/manager/problem-tasks/{problemTaskId}/assign-workers', [ProblemTaskController::class, 'managerAssignWorkers'])->name('problemTasks.manager.assignWorkers');
        Route::post('/manager/problem-tasks/{problemTaskId}/unassign-worker/{workerId}', [ProblemTaskController::class, 'managerUnassignWorker'])->name('problemTasks.manager.unassignWorker');

        //Category
        Route::get('/manager/plantations/{plantation}/manage_categories', [PlantationController::class, 'managerManageCategories'])->name('manager.manage_categories');
        Route::post('/manager/plantations/{plantation}/categories', [CategoryController::class, 'managerStore'])->name('categories.manager.store');
        Route::put('/manager/plantations/{plantation}/categories/{category}/update', [CategoryController::class, 'managerUpdate'])->name('categories.manager.update');
        Route::delete('/manager/plantations/{plantation}/categories/{category}', [CategoryController::class, 'managerDestroy'])->name('categories.manager.destroy');

        //Update status
        Route::post('/manager/problem_tasks/{problemTaskId}/approve', [ProblemTaskController::class, 'managerApprove'])->name('problemTasks.manager.approve');
        Route::post('/manager/problem_tasks/{problemTaskId}/reject', [ProblemTaskController::class, 'managerReject'])->name('problemTasks.manager.reject');
        Route::post('/manager/problem_tasks/{problemTaskId}/complete', [ProblemTaskController::class, 'managerComplete'])->name('problemTasks.manager.complete');
        Route::post('/manager/problem_tasks/{problemTaskId}/finish', [ProblemTaskController::class, 'managerFinish'])->name('problemTasks.manager.finish');

        //Expenses
        Route::get('/manager/cashFlow', [CashFlowController::class, 'ManageraddCashFlowPage'])->name('manager.cashFlow.create.page');
        Route::post('/manager/cashFlows', [CashFlowController::class, 'Managerstore'])->name('manager.cashFlows.store');
        Route::get('/manager/cashFlows', [CashFlowController::class, 'Managerindex'])->name('manager.cashFlows.index');
        Route::get('/manager/cashFlows/{cashFlow}/edit', [CashFlowController::class, 'Manageredit'])->name('manager.cashFlows.edit');
        Route::delete('/manager/cashFlows/{cashFlow}', [CashFlowController::class, 'Managerdestroy'])->name('manager.cashFlows.destroy');
        Route::post('/manager/cashFlows/destroyMultiple', [CashFlowController::class, 'ManagerdestroyMultiple'])->name('manager.cashFlows.destroyMultiple');
        Route::get('/manager/cashFlows/{cashFlow}', [CashFlowController::class, 'Managershow'])->name('manager.cashFlows.show');
        Route::put('/manager/cashFlows/{cashFlow}', [CashFlowController::class, 'Managerupdate'])->name('manager.cashFlows.update');
        Route::get('/manager/cashFlow/generateReport', [CashFlowController::class, 'ManagergenerateReportForm'])->name('manager.cashFlows.generateReportForm');
        Route::post('/manager/cashFlow/generateReport', [CashFlowController::class, 'ManagergenerateReport'])->name('manager.cashFlows.generateReport');
        Route::get('/manager/cashFlow/pending', [CashFlowController::class, 'Managerpending'])->name('manager.cashFlows.pending');
        Route::post('/manager/cashFlow/{expense}/approve', [CashFlowController::class, 'Managerapprove'])->name('manager.cashFlows.approve');
        Route::post('/manager/cashFlow/{expense}/reject', [CashFlowController::class, 'Managerreject'])->name('manager.cashFlows.reject');
    


        //Task
        Route::get('/manager/tasks/selectPlantation', [TaskController::class, 'ManagerselectPlantationForTask'])->name('manager.tasks.selectPlantation');
        Route::get('/manager/task', [TaskController::class, 'ManageraddTaskPage'])->name('manager.task.create.page');
        Route::post('/manager/tasks', [TaskController::class, 'Managerstore'])->name('manager.tasks.store');
        Route::get('/manager/tasks', [TaskController::class, 'Managerindex'])->name('manager.tasks.index');
        Route::get('/manager/tasks/{task}/edit', [TaskController::class, 'Manageredit'])->name('manager.tasks.edit');
        Route::delete('/manager/tasks/{task}', [TaskController::class, 'Managerdestroy'])->name('manager.tasks.destroy');
        Route::post('/manager/tasks/destroyMultiple', [TaskController::class, 'ManagerdestroyMultiple'])->name('manager.tasks.destroyMultiple');
        Route::get('/manager/tasks/{task}', [TaskController::class, 'Managershow'])->name('manager.tasks.show');
        Route::put('/manager/tasks/{task}', [TaskController::class, 'Managerupdate'])->name('manager.tasks.update');
        Route::get('/manager/tasks/add/{plantationId}', [TaskController::class, 'ManageraddTaskPage'])->name('manager.tasks.add.page');

        //Report
        Route::get('/manager/reports/generate/form/{plantation}', [ReportController::class, 'managerShowForm'])->name('reports.manager.form');
        Route::post('/manager/reports/generate/generate/{plantation}', [ReportController::class, 'managerGenerateProblemTaskReport'])->name('reports.manager.generate');

});

//Worker
Route::middleware(['auth:worker', 'isWorker', 'check.worker.status', 'check.owner.subscription',])->group(function () {
    

        Route::get('/worker_dashboard', [DashboardController::class, 'worker'])->name('worker.dashboard');
        Route::get('/worker/plantation_problem', [ProblemTaskController::class, 'workerIndex'])->name('plantations.worker.problems');
        Route::get('/worker/{plantationId}/problem_tasks', [ProblemTaskController::class, 'workerShow'])->name('problem.worker.show');
        Route::get('/worker/plantation/{plantationId}/problem/create', [ProblemTaskController::class, 'workerCreate'])->name('problem.worker.create');
        Route::post('/worker/problem-tasks', [ProblemTaskController::class, 'workerStore'])->name('problem_tasks.worker.store');
        Route::post('/worker/problem_tasks/{problemTaskId}/complete', [ProblemTaskController::class, 'workerComplete'])->name('problemTasks.worker.complete');
        Route::get('/worker/plantations/{plantationId}/problem_tasks/{problemTaskId}/view', [ProblemTaskController::class, 'workerView'])->name('problem.worker.view');


        Route::get('/worker/workerTasks', [WorkerTaskController::class, 'Workerindex'])->name('worker.workerTasks.index');
        Route::get('/worker/workerTasks/{workerTask}/edit', [WorkerTaskController::class, 'Workeredit'])->name('worker.workerTasks.edit');
        Route::get('/worker/workerTasks/{workerTask}', [WorkerTaskController::class, 'Workershow'])->name('worker.workerTasks.show');
        Route::put('/worker/workerTasks/{workerTask}', [WorkerTaskController::class, 'Workerupdate'])->name('worker.workerTasks.update');
        Route::post('/worker/workerTasks/{workerTask}/start', [WorkerTaskController::class, 'WorkerstartTask'])->name('worker.workerTasks.start');
        Route::post('/worker/workerTasks/{workerTask}/end', [WorkerTaskController::class, 'WorkerendTask'])->name('worker.workerTasks.end');


        //Worker Expenses
        Route::get('/worker/workerExpenses', [WorkerExpenseController::class, 'Workerindex'])->name('worker.workerExpenses.index');
        Route::get('/worker/workerExpenses/{workerExpense}', [WorkerExpenseController::class, 'Workershow'])->name('worker.workerExpenses.show');
        Route::get('/worker/workerExpense', [WorkerExpenseController::class, 'WorkeraddExpensesPage'])->name('worker.workerExpense.create.page');
        Route::post('/worker/workerExpense', [WorkerExpenseController::class, 'Workerstore'])->name('worker.workerExpenses.store');

});
