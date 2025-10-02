<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProgramHeadController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\LogController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\GradesController;
use App\Http\Controllers\Admin\FeedbackController;
use App\Http\Controllers\Student\StudentPanelController;


Route::get('/', function () {
    return view('auth.login');
});

Route::get('login', [AuthenticatedSessionController::class, 'create'])
    ->name('login');

Route::post('login', [AuthenticatedSessionController::class, 'store']);  // Handles login form submission
Route::get('/signup', [AuthenticatedSessionController::class, 'showSignUpForm'])->name('signup.form');
Route::post('/signup', [AuthenticatedSessionController::class, 'storeSignUp'])->name('signup.store');

// routes/web.php
Route::get('/test-email', function() {
    try {
        Mail::raw('This is a test email', function($message) {
            $message->to('recipient@example.com')
                    ->subject('Test Email');
        });
        return 'Test email sent successfully!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth');  // Only authenticated users can log out

    Route::get('/dashboard', [ProgramHeadController::class, 'index'])->name('admindashboard')->middleware('admin');

    Route::get('/programhead/students/{id}/grades', [ProgramHeadController::class, 'editGrades'])->name('programhead.editGrades')->middleware('admin'); //
    Route::post('/programhead/students/{id}/grades', [ProgramHeadController::class, 'updateGrades'])->name('programhead.updateGrades');
    Route::get('/programhead/students/{id}/print-prospectus', [ProgramHeadController::class, 'printProspectus'])->name('programhead.printProspectus');

    Route::post('logout', [AuthenticatedSessionController::class, 'logout'])->name('logout');

    //Log Controller routes
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index')->middleware('admin');;
    Route::post('/logs/clear', [LogController::class, 'clearLogs'])->name('logs.clear')->middleware('admin');;
//students routes
Route::post('/students/import', [StudentController::class, 'import'])->name('students.import')->middleware('admin');
Route::get('/students', [StudentController::class, 'index'])->name('student.index')->middleware('admin');
Route::get('/students/create', [StudentController::class, 'create'])->name('student.create')->middleware('admin');
Route::post('/students', [StudentController::class, 'store'])->name('student.store')->middleware('admin');
Route::get('/show/{id}', [StudentController::class, 'show'])->name('student.show')->middleware('admin');
Route::get('/edit/{id}', [StudentController::class, 'edit'])->name('student.edit')->middleware('admin');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('student.destroy');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('student.update');
Route::patch('/grades/{id}/status', [GradesController::class, 'updateStatus'])->name('grades.updateStatus');
Route::get('/get-subjects-by-year-level', [GradesController::class, 'getSubjectsByYearLevel'])->name('get.subjects.by.year.level');

//User Controller routes
Route::resource('user', UserController::class);
Route::get('/users', [UserController::class, 'index'])->name('user.index')->middleware('admin');


Route::post('/assign-subject-loads', [SubjectController::class, 'assignSubjectLoads'])->name('assign.subject.loads')->middleware('admin');

//Subject routes

Route::resource('subject', SubjectController::class);
Route::get('/subjects', [SubjectController::class, 'index'])->name('subject.index')->middleware('admin');
Route::get('grades/feedback', [SubjectController::class, 'index'])->name('grades.feedback')->middleware('admin');
Route::post('subjects/import', [SubjectController::class, 'import'])->name('subjects.import');
Route::get('/subject/{id}/edit', [SubjectController::class, 'edit'])->name('subject.edit')->middleware('admin');    
Route::put('/subject/{id}', [SubjectController::class, 'update'])->name('subject.update')->middleware('admin');
Route::get('/sysetting', [SubjectController::class, 'sysetting'])->name('subject.sysettings')->middleware('admin');
Route::post('/sysetting', [SubjectController::class, 'storeSySettings'])->name('admin.subject.sysetting.store')->middleware('admin');

Route::patch('/admin/subject/sysetting/set-current/{id}', [SubjectController::class, 'setCurrent'])->name('admin.subject.sysetting.setCurrent')->middleware('admin');

//Grade routes
Route::get('grades', [GradesController::class, 'index'])->name('grades.index')->middleware('admin');
Route::post('/grades/import', [GradesController::class, 'import'])->name('grades.import');
Route::get('/grades/{id}/edit', [GradesController::class, 'edit'])-> name('grades.edit')->middleware('admin');
Route::put('/grades/{id}', [GradesController::class, 'update'])->name('grades.update')->middleware('admin');
Route::delete('/grades/{id}', [GradesController::class, 'destroy'])->name('grades.destroy')->middleware('admin');
Route::post('/feedback/store', [GradesController::class, 'store'])->name('feedback.store');
Route::post('/feedback/reply/store', [GradesController::class, 'store'])->name('feedback.reply.store');

//Feedback routes
Route::get('feedback', [FeedbackController::class, 'index'])->name('feedback.index')->middleware('admin');
Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');
Route::resource('feedback', FeedbackController::class)->only(['index', 'show', 'destroy']);


//Student Panel routes
Route::get('/studentdashboard', [StudentPanelController::class, 'index'])->name('studentdashboard')->middleware('student');
Route::get('/studentdashboard', [StudentPanelController::class, 'dashboard'])->name('studentdashboard')->middleware('student');
Route::get('/student/accountability', [StudentPanelController::class, 'accountability'])->name('student.accountability');
Route::get('/student/notifications', [StudentPanelController::class, 'notifications'])->name('student.notifications');

// Student Profile
Route::get('/student/profile', [StudentPanelController::class, 'profile'])->name('student.profile')->middleware('student');
Route::get('/student/profile/edit', [StudentPanelController::class, 'editProfile'])->name('student.profile.edit')->middleware('student');
Route::put('/student/profile/{student}', [StudentPanelController::class, 'updateProfile'])->name('student.profile.update')->middleware('student');

// Student Subjects
Route::get('/student/subjects', [StudentPanelController::class, 'subjects'])->name('student.subjects')->middleware('student');
Route::get('/student/subjects/{id}', [StudentPanelController::class, 'view'])->name('student.subject.view');

// Student Grades
Route::get('/student/grades', [StudentPanelController::class, 'grades'])->name('student.grades')->middleware('student');

// Student Teachers
Route::get('/student/teachers', [StudentPanelController::class, 'teachers'])->name('student.teachers')->middleware('student');
Route::post('/feedback/reply/{id}', [StudentPanelController::class, 'reply'])->name('feedback.reply');
