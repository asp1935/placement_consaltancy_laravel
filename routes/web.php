<?php

use App\Http\Controllers\admin\CronController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Student\AuthController as StudentAuthController;


/////////////////////////////// Website Routes ///////////////////////////////////////
Route::get('/', [\App\Http\Controllers\WebsiteController::class, 'home'])->name('home');
Route::get('/jobs', [\App\Http\Controllers\WebsiteController::class, 'jobs'])->name('jobs');
Route::get('/about', [\App\Http\Controllers\WebsiteController::class, 'about'])->name('about');
Route::get('/contact', [\App\Http\Controllers\WebsiteController::class, 'contact'])->name('contact');
Route::post('/send-contact-email', [\App\Http\Controllers\WebsiteController::class, 'sendMail'])->name('sendContactEmail');

//////////////////////////////////////////////////////////////////////////////////////////////








Route::get('/admin/login-form', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
Route::get('/student/login', [StudentAuthController::class, 'showLoginForm'])->name('student.login');

Route::post('/student/login', [StudentAuthController::class, 'login'])->name('student.login.submit');

Route::get('/student/registration-form', [StudentAuthController::class, 'showRegisterForm'])->name('student.register');
Route::post('/student/register', [StudentAuthController::class, 'register'])->name('student.register.submit');

Route::middleware('auth:web')->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');


    ////////////////////////////////Job Category Routes///////////////////////////////////////

    Route::get('/admin/job-categories', [\App\Http\Controllers\Admin\JobCategoryController::class, 'index'])->name('admin.jobCategories.index');
    Route::get('/admin/job-categories/create', [\App\Http\Controllers\Admin\JobCategoryController::class, 'create'])->name('admin.jobCategories.create');
    Route::post('/admin/job-categories', [\App\Http\Controllers\Admin\JobCategoryController::class, 'store'])->name('admin.jobCategories.store');
    Route::get('/admin/job-categories/{id}/edit', [\App\Http\Controllers\Admin\JobCategoryController::class, 'edit'])->name('admin.jobCategories.edit');
    Route::put('/admin/job-categories/{id}', [\App\Http\Controllers\Admin\JobCategoryController::class, 'update'])->name('admin.jobCategories.update');
    Route::delete('/admin/job-categories/{id}', [\App\Http\Controllers\Admin\JobCategoryController::class, 'destroy'])->name('admin.jobCategories.destroy');
    ////////////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Sub Job Category Routes///////////////////////////////////////
    Route::get('/admin/sub-job-categories', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'index'])->name('admin.subJobCategories.index');
    Route::get('/admin/sub-job-categories/create', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'create'])->name('admin.subJobCategories.create');
    Route::post('/admin/sub-job-categories', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'store'])->name('admin.subJobCategories.store');
    Route::get('/admin/sub-job-categories/{id}/edit', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'edit'])->name('admin.subJobCategories.edit');
    Route::put('/admin/sub-job-categories/{id}', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'update'])->name('admin.subJobCategories.update');
    Route::delete('/admin/sub-job-categories/{id}', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'destroy'])->name('admin.subJobCategories.destroy');
    Route::get('/admin/job-categories/{id}/sub-categories', [\App\Http\Controllers\Admin\SubJobCategoryController::class, 'getByCategory'])->name('admin.subJobCategories.getByCategory');
    ////////////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Job Type Routes///////////////////////////////////////
    Route::get('/admin/job-types', [\App\Http\Controllers\Admin\JobTypeController::class, 'index'])->name('admin.jobTypes.index');
    Route::post('/admin/job-types', [\App\Http\Controllers\Admin\JobTypeController::class, 'store'])->name('admin.jobTypes.store');
    Route::put('/admin/job-types/{id}', [\App\Http\Controllers\Admin\JobTypeController::class, 'update'])->name('admin.jobTypes.update');
    Route::delete('/admin/job-types/{id}', [\App\Http\Controllers\Admin\JobTypeController::class, 'destroy'])->name('admin.jobTypes.destroy');
    ////////////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Working Mode Routes///////////////////////////////////////
    Route::get('/admin/working-modes', [\App\Http\Controllers\Admin\WorkingModeController::class, 'index'])->name('admin.workingModes.index');
    Route::post('/admin/working-modes', [\App\Http\Controllers\Admin\WorkingModeController::class, 'store'])->name('admin.workingModes.store');
    Route::put('/admin/working-modes/{id}', [\App\Http\Controllers\Admin\WorkingModeController::class, 'update'])->name('admin.workingModes.update');
    Route::delete('/admin/working-modes/{id}', [\App\Http\Controllers\Admin\WorkingModeController::class, 'destroy'])->name('admin.workingModes.destroy');
    ////////////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Education Routes///////////////////////////////////////
    Route::get('/admin/education', [\App\Http\Controllers\Admin\EducationController::class, 'index'])->name('admin.education.index');
    Route::post('/admin/education', [\App\Http\Controllers\Admin\EducationController::class, 'store'])->name('admin.education.store');
    Route::put('/admin/education/{id}', [\App\Http\Controllers\Admin\EducationController::class, 'update'])->name('admin.education.update');
    Route::delete('/admin/education/{id}', [\App\Http\Controllers\Admin\EducationController::class, 'destroy'])->name('admin.education.destroy');
    ////////////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Plans Routes///////////////////////////////////////
    Route::get('/admin/plans', [\App\Http\Controllers\Admin\PlanController::class, 'index'])->name('admin.plans.index');
    Route::get('/admin/plans/create', [\App\Http\Controllers\Admin\PlanController::class, 'create'])->name('admin.plans.create');
    Route::post('/admin/plans', [\App\Http\Controllers\Admin\PlanController::class, 'store'])->name('admin.plans.store');
    Route::get('/admin/plans/{id}/edit', [\App\Http\Controllers\Admin\PlanController::class, 'edit'])->name('admin.plans.edit');
    Route::put('/admin/plans/{id}', [\App\Http\Controllers\Admin\PlanController::class, 'update'])->name('admin.plans.update');
    Route::delete('/admin/plans/{id}', [\App\Http\Controllers\Admin\PlanController::class, 'destroy'])->name('admin.plans.destroy');
    ////////////////////////////////////////////////////////////////////////////////////////


    ////////////////////////////////Company Job Routes///////////////////////////////////////
    Route::get('/admin/company-jobs', [\App\Http\Controllers\Admin\JobController::class, 'index'])->name('admin.jobs.index');
    Route::get('/admin/company-jobs/create', [\App\Http\Controllers\Admin\JobController::class, 'create'])->name('admin.jobs.create');
    Route::post('/admin/company-jobs', [\App\Http\Controllers\Admin\JobController::class, 'store'])->name('admin.jobs.store');
    Route::get('/admin/company-jobs/{id}/edit', [\App\Http\Controllers\Admin\JobController::class, 'edit'])->name('admin.jobs.edit');
    Route::put('/admin/company-jobs/{id}', [\App\Http\Controllers\Admin\JobController::class, 'update'])->name('admin.jobs.update');
    Route::delete('/admin/company-jobs/{id}', [\App\Http\Controllers\Admin\JobController::class, 'destroy'])->name('admin.jobs.destroy');
    Route::get('/admin/company-jobs/{id}', [\App\Http\Controllers\Admin\JobController::class, 'show'])->name('admin.jobs.show');
    Route::patch('/admin/company-jobs/{id}/toggle-status', [\App\Http\Controllers\Admin\JobController::class, 'toggleStatus'])->name('admin.jobs.toggle-status');
    //////////////////////////////////////////////////////////////////////////////////

    ////////////////////////////////Student Management Routes///////////////////////////////////////
    Route::get('/admin/students', [\App\Http\Controllers\admin\StudentController::class, 'index'])->name('admin.students.index');
    Route::get('/admin/students/{id}', [\App\Http\Controllers\admin\StudentController::class, 'show'])->name('admin.students.show');

    Route::patch('/admin/students/{id}/update-status', [\App\Http\Controllers\admin\StudentController::class, 'updateStatus'])->name('admin.students.updateStatus');

    Route::patch('/admin/students/{studentId}/assign-plan', [\App\Http\Controllers\admin\StudentController::class, 'assignPlan'])->name('admin.students.assignPlan');
    Route::patch('/admin/students/{studentId}/update-password', [\App\Http\Controllers\admin\StudentController::class, 'updatePassword'])->name('admin.students.updatePassword');

    ////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////Application Management Routes///////////////////////////////////////
    Route::get('/admin/applications', [\App\Http\Controllers\admin\ApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/admin/applications/{jobId}/download-pdf', [\App\Http\Controllers\admin\ApplicationController::class, 'downloadJobPdf'])->name('admin.applications.downloadJobPdf');
    Route::get('/admin/applications/single/{applicationId}/download-pdf', [\App\Http\Controllers\admin\ApplicationController::class, 'downloadSinglePdf'])->name('admin.applications.downloadSinglePdf');

    /////////////////////////////////////////////////////////////////////////////////////////
});



Route::prefix('student')->name('student.')->middleware('auth:student')->group(function () {
    Route::get('/', function () {
        return redirect()->route('student.dashboard');
    });

    Route::get('/dashboard', [\App\Http\Controllers\Student\StudentController::class, 'dashboard'])->name('dashboard');
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');


    Route::get('/profile', [\App\Http\Controllers\Student\StudentController::class, 'profile'])->name('profile');
    Route::put('/update-password', [\App\Http\Controllers\Student\StudentController::class, 'updatePassword'])->name('updatePassword');
    Route::get('/edit-profile', [\App\Http\Controllers\Student\StudentController::class, 'edit'])->name('editProfile');
    Route::put('/update-profile', [\App\Http\Controllers\Student\StudentController::class, 'update'])->name('updateProfile');

    Route::post('/jobs/{jobId}/apply', [\App\Http\Controllers\Student\StudentController::class, 'applyJob'])->name('jobs.apply');

});


Route::get('/check-plan-cron', [CronController::class, 'checkPlanExpirations']);