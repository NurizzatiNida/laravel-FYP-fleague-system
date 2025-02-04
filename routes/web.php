<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\CoachController;
use Illuminate\Support\Facades\Route;
use Barryvdh\DomPDF\Facade as PDF;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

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

// Route::get('/', function () {
//     return view('landing.master');
// });
Route::get('/', function () {
    // dd(Auth::user()->role);
    return view('user.profile');
});
Route::get('/', function () {
    return view('landing.master');
});

//Forgot Password
Route::get('/password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');


Auth::routes();

// Route User
    Route::middleware(['auth', 'user-role:user'])->group(function () {
    Route::get("/home", [CoachController::class, 'userindex'])->name("userindex");

//embedded
    Route::get('/schedules', [AdminController::class, 'getAllSchedules'])->name('schedules');
    Route::post('/schedules/update', [AdminController::class, 'updateSchedule'])->name('schedules.update');
    Route::get('/schedule-management', function () {
        return view('user.schedule-management');
    })->name('schedule-management');
    Route::get('/schedule-management', [CoachController::class, 'scheduleManagementView'])->name('schedule-management');

    

    //training list
    Route::get('/training-list', [CoachController::class, 'trainingList'])->name('training-list');
    Route::get('/traininglist/search', [CoachController::class, 'searchTrainingList'])->name('traininglist.search');
    Route::get('/create-training', [CoachController::class, 'createTraining'])->name('training.create');

    Route::post('/training/store', [CoachController::class, 'storeTraining'])->name('training.store');
    Route::get('/training-detail/{id}', [CoachController::class, 'trainingDetail'])->name('trainingdetail.show'); // Add this for detail view
    
    Route::get('/search-training-list', [CoachController::class, 'searchTrainingList'])->name('traininglist.search');
    Route::get('/training/{id}/{aptnum}', [CoachController::class, 'showTraining'])->name('training.show');
    Route::post('/training/{id}', [CoachController::class, 'updateTraining'])->name('training.update');
    Route::put('/training/{id}/update', [CoachController::class, 'updateTraining'])->name('training.update');
    Route::put('/training-report/{id}', [CoachController::class, 'updateTrainingReport'])->name('trainingreport.update');

    Route::put('/training/{id}/update-status', [CoachController::class, 'updateTrainingStatus'])->name('training.updateStatus');
    Route::get('/training/list', [CoachController::class, 'traininglist'])->name('training.list');
    Route::delete('/training/{id}', [CoachController::class, 'deleteTraining'])->name('training.delete');

    Route::get('/traininglist/filter', [CoachController::class, 'filterTrainingByGroup'])->name('traininglist.search');
    Route::get('/matchlist/filter', [CoachController::class, 'filterMatchByGroup'])->name('filter-match-by-group');
    Route::get('/player-list/search', [CoachController::class, 'filterPlayerByGroup'])->name('listPlayer.search');

    Route::get('/player-list', [CoachController::class, 'listPlayers'])->name('listPlayer');
    Route::get('/player-list/filter', [CoachController::class, 'filterPlayerByGroup'])->name('listPlayer.filter');
    Route::get('/listPlayer/search', [CoachController::class, 'searchPlayers'])->name('listPlayer.search');


    // Match List
    Route::get('/match-list', [CoachController::class, 'matchList'])->name('match-list');
    Route::get('/match-list/search', [CoachController::class, 'searchMatchList'])->name('matchlist.search');
    Route::get('/match/create', [CoachController::class, 'createMatch'])->name('match.create');
    Route::post('/match/{id}', [CoachController::class, 'updateMatch'])->name('match.update');
    Route::post('/match/store', [CoachController::class, 'storeMatch'])->name('match.store');
    Route::delete('/matches/{id}', [CoachController::class, 'deleteMatch'])->name('matches.delete');
    Route::get('/matches/search', [CoachController::class, 'searchMatchList'])->name('matchlist.search');
    Route::post('/attendance/update/match', [CoachController::class, 'updateMatch'])->name('attendance.update.match');



    Route::get('/match-detail/{id}', [CoachController::class, 'matchDetail'])->name('matchdetail.show'); // Add this for detail view

    Route::get('/search-match-list', [CoachController::class, 'searchMatchList'])->name('matchlist.search');
    Route::get('/match/{id}/{aptnum}', [CoachController::class, 'showMatch'])->name('match.show');
   
    Route::put('/matches/{id}/update', [CoachController::class, 'updateMatch'])->name('matches.update');
    Route::put('/match-report/{id}', [CoachController::class, 'updateMatchReport'])->name('matchreport.update');

    Route::put('/match/{id}/update-status', [CoachController::class, 'updateMatchStatus'])->name('match.updateStatus');
    Route::get('/matches/{id}', [CoachController::class, 'showMatch'])->name('matches.show');

   

    Route::get('/matches/status', [CoachController::class, 'matchStatusList'])->name('matches.status');
    Route::post('/matches/search-status', [CoachController::class, 'searchMatchStatusList'])->name('matches.search-status');

    Route::post('/matches/store', [CoachController::class, 'storeMatch'])->name('matches.store');



    //All
    
    Route::get('/all-schedules', [CoachController::class, 'allSchedule'])->name('allSchedule');
    Route::get('/search-all-schedules', [CoachController::class, 'searchAllSchedule'])->name('searchAllSchedule');

    Route::get('/upcoming-schedules', [CoachController::class, 'upcomingSchedules'])->name('upcomingSchedules');

    //deleted
    Route::get('/deletedSchedules', [CoachController::class, 'viewDeletedSchedules'])->name('deletedSchedules');
    Route::get('/deleted-schedules/search', [CoachController::class, 'searchDeletedSchedules'])->name('searchDeletedSchedules');

    Route::get('/schedule/restore/{id}', [CoachController::class, 'restoreSchedule'])->name('restoreSchedule');
    Route::delete('/schedule/delete/{id}', [CoachController::class, 'permanentlyDeleteSchedule'])->name('permanentlyDeleteSchedule');


    //approved
    Route::get("/approvedSchedules", [CoachController::class, 'approvedSchedulesAll'])->name("approvedSchedulesAll");
    Route::get('/approvedSchedules/search', [CoachController::class, 'searchApprovedSchedulesAll'])->name('searchApprovedSchedulesAll');

    // Routing untuk Schedule Match
    Route::get('/booking-match', [CoachController::class, 'createMatch'])->name('match.create');
    Route::get('/booking-match', [CoachController::class, 'createMatch'])->name('booking-match');
    
    //LISTPLAYER
    Route::get('/player-list', [CoachController::class, 'listPlayers'])->name('user.player-list');
    Route::get('/search-player-list', [CoachController::class, 'searchPlayerList'])->name('user.searchplayer-list');
    Route::get('/players/{id}', [CoachController::class, 'viewPlayer'])->name('user.view-player');
    Route::delete('/players/{id}', [CoachController::class, 'deletePlayer'])->name('user.delete-player');
    
    //schedule training page
    Route::post('/get-player', [CoachController::class, 'getPlayer'])->name("schedule.getPlayer");
    Route::get('/training/create', [CoachController::class, 'createTraining'])->name('training.create');
    Route::post('/training/getPlayer', [CoachController::class, 'getPlayer'])->name('training.getPlayer');
    Route::get('/traininglist', [CoachController::class, 'traininglist'])->name('traininglist');
    Route::get('/matchlist', [CoachController::class, 'matchlist'])->name('matchlist');

    //new
    Route::get('/match/create', [CoachController::class, 'createMatch'])->name('match.create');
    Route::post('/match/create', [CoachController::class, 'storeMatch'])->name('match.store');
    
    //schedule
    Route::get('/schedule/training', [CoachController::class, 'createTraining'])->name('user_training_schedule');
    Route::get('/schedule/match', [CoachController::class, 'createMatch'])->name('user_match_schedule');

    //Appt Details
    Route::get('/detail-schedule/{id}/{aptnum}', [CoachController::class, 'scheduleshow'])->name('userdetailSchedule.show');
    Route::put('/schedule/{id}', [CoachController::class, 'scheduleupdate'])->name('userschedule.update');

    //profile
    Route::get("/profile", [CoachController::class, 'profile'])->name("profile");
    Route::get("/profile-setting", [CoachController::class, 'usersetting'])->name("usersetting");
    Route::put('/profile-setting/{id}', [CoachController::class, 'update'])->name('userprofile.update');
    Route::get("/profile-security", [CoachController::class, 'usersecurity'])->name("usersecurity");
    Route::put('/profile-security/password/{id}', [CoachController::class, 'userpassupdate'])->name('userpassupdate.update');
    Route::put('/profile-security/email/{id}', [CoachController::class, 'useremailupdate'])->name('useremailupdate.update');

    //attendance
    Route::post('/set-attendance', [CoachController::class, 'setAttendance'])->name('coach.set-attendance');
    Route::get('/get-schedules', [CoachController::class, 'getSchedules'])->name('coach.get-schedules');
    Route::get('/schedule/{id}/players', [CoachController::class, 'fetchSchedulePlayers']);
    Route::post('/matches/{id}/update-result', [CoachController::class, 'updateMatchResult'])->name('matches.update-result');
    Route::get('attendance/{type}/{name}', [CoachController::class, 'attendancePage'])->name('attendance.page');
    Route::post('attendance/save', [CoachController::class, 'saveAttendance'])->name('attendance.save');
    Route::get('attendance/{type}/{name}/edit', [CoachController::class, 'editAttendance'])->name('attendance.edit');
    
    //image upload
    Route::post('/training/store', [CoachController::class, 'storeTraining'])->name('training.store');
    Route::post('/match/store', [CoachController::class, 'storeMatch'])->name('match.store');

    Route::get('/training_images/{filename}', function ($filename) {
        $path = storage_path('app/public/training_images/' . $filename);
    
        if (!file_exists($path)) {
            abort(404);
        }
    
        return response()->file($path);
    })->where('filename', '.*');

    Route::get('/match_images/{filename}', function ($filename) {
        $path = storage_path('app/public/match_images/' . $filename);
    
        if (!file_exists($path)) {
            abort(404);
        }
    
        return response()->file($path);
    })->where('filename', '.*');


    
});











// Route Player
Route::middleware(['auth', 'user-role:player'])->group(function () {
    Route::get("/player/home", [PlayerController::class, 'playerHome'])->name("player.home");

    Route::get('/statuslist', [PlayerController::class, 'method'])->name('statuslist');
    Route::get('/historylist', [PlayerController::class, 'method'])->name('historylist');
    Route::get('/allapptdoc', [PlayerController::class, 'method'])->name('allapptdoc');
    

    //notification
    Route::get('/notifications/fetch', [PlayerController::class, 'fetchNotifications'])->name('notifications.fetch');
    Route::delete('/notifications/deleteAll', [PlayerController::class, 'deleteAllNotifications'])->name('notifications.deleteAll');
    Route::get('/notifications', [PlayerController::class, 'index'])->name('notifications');

    Route::get('/player/schedules', [PlayerController::class, 'getSchedules'])->name('player.schedules');



    // Combined route for training and match schedules
    Route::get('/player/schedules', [PlayerController::class, 'getSchedules'])->name('player.schedules');

    // Training schedule for FullCalendar
    Route::get('/player/training-schedules', [PlayerController::class, 'getTrainingSchedules'])->name('player.training.schedules');
    Route::get('/player/match-schedules', [PlayerController::class, 'getMatchSchedules'])->name('player.match.schedules');

    // Training schedule paginated table
    Route::get('/player/training/schedules', [PlayerController::class, 'fetchTrainingSchedule'])->name('player.training.schedule.fetch');

    //schedule  // Player Schedule Routes
    Route::get('/player/training-schedule', [PlayerController::class, 'trainingScheduleList'])->name('player.training.schedule');
    Route::get('/player/match-schedule', [PlayerController::class, 'matchScheduleList'])->name('player.match.schedule');

    // Route for fetching schedules
    Route::get('/player/training-schedule/fetch', [PlayerController::class, 'fetchTrainingSchedules'])->name('player.training.schedule.fetch');
    Route::get('/player/match-schedule/fetch', [PlayerController::class, 'fetchMatchSchedules'])->name('player.match.schedule.fetch');

    //training
    Route::get('/player/training-schedule', [PlayerController::class, 'trainingSchedule'])->name('player.training.schedule');
    // Match schedules
    Route::get('/player/match-schedule', [PlayerController::class, 'matchSchedule'])->name('player.match.schedule');
 

    // Route for showing training details
    Route::get('/training/{id}', [PlayerController::class, 'trainingShow'])->name('training.show');
    // Route for showing match details
    Route::get('/match/{id}', [PlayerController::class, 'matchShow'])->name('match.show');

    //Profile
    Route::get("/player/profile", [PlayerController::class, 'profile'])->name("playerprofile");
    Route::get("/player/profile-setting", [PlayerController::class, 'docsetting'])->name("docsetting");
    Route::put('/player/profile-setting/{id}', [PlayerController::class, 'docupdate'])->name('player.profile.update');
    Route::get("/player/profile-security", [PlayerController::class, 'docpass'])->name("docpass");
    Route::put('/player/profile-security/password/{id}', [PlayerController::class, 'docpassupdate'])->name('docpass.update');
    Route::put('/player/profile-security/email/{id}', [PlayerController::class, 'docpassemail'])->name('docemail.update');

    // Training Schedule page
    Route::get("/player/training-schedule", [PlayerController::class, 'trainingSchedule'])->name("training_schedule");

    // Match Schedule page
    Route::get("/player/match-schedule", [PlayerController::class, 'matchSchedule'])->name("match_schedule");
});












Route::middleware(['auth', 'user-role:admin'])->group(function () {
    Route::get('/admin/home', [AdminController::class, 'index'])->name('admin.index');

    //embedded
    Route::get('/admin/schedules', [AdminController::class, 'getAllSchedules'])->name('admin.schedules');
    Route::post('/admin/schedules/update', [AdminController::class, 'updateSchedule'])->name('admin.schedules.update');
    Route::get('/admin/schedule-management', function () {return view('admin.schedule-management');})->name('admin.schedule-management');
    Route::get('/api/schedule-attendance/{id}', [AdminController::class, 'getScheduleAttendance']);

    // Player List
    Route::get('/admin/playerlist', [AdminController::class, 'playerList'])->name('admin.playerlist');
    Route::get('/admin/playerlist/search', [AdminController::class, 'searchPlayerList'])->name('admin.searchplayerlist');

    // Player Details
    Route::get('/admin/player/{id}', [AdminController::class, 'viewPlayer'])->name('admin.viewplayer');
    Route::delete('/admin/player/{id}', [AdminController::class, 'deletePlayer'])->name('admin.deleteplayer');

    //training report
    Route::get('/admin/trainingreport', [AdminController::class, 'trainingReport'])->name('admin.trainingreport');
    Route::get('/admin/trainingreport/search', [AdminController::class, 'searchTrainingReportList'])->name('admin.searchTrainingReportList');
    Route::get('/admin/training/{id}', [AdminController::class, 'viewTraining'])->name('admin.viewtraining');
    Route::get('/admin/training/{id}/generate-report', [AdminController::class, 'generateTrainingReport'])->name('admin.generateTrainingReport');

    //match report
    Route::get('/admin/matchreport', [AdminController::class, 'matchReport'])->name('admin.matchreport');
    Route::get('/admin/match/{id}', [AdminController::class, 'viewMatch'])->name('admin.viewmatch');
    Route::get('/admin/match/{id}/generate', [AdminController::class, 'generateMatchReport'])->name('admin.generateMatchReport');
    Route::get('/admin/match-report/search', [AdminController::class, 'searchMatchReportList'])->name('admin.searchMatchReportList');

    //coach list
    Route::get('/coaches', [AdminController::class, 'coachList'])->name('admin.coachlist');
    Route::get('/admin/viewcoach/{id}', [AdminController::class, 'viewCoach'])->name('admin.viewcoach');
    Route::get('/admin/coaches', [AdminController::class, 'coachList'])->name('admin.coachlist');
    Route::get('/admin/viewcoach/{id}', [AdminController::class, 'viewCoach'])->name('admin.viewcoach');
    Route::get('/admin/searchcoachlist', [AdminController::class, 'searchCoachList'])->name('admin.searchcoachlist');
    Route::delete('/admin/deletecoach/{id}', [AdminController::class, 'deleteCoach'])->name('admin.deletecoach');
    Route::get('/admin/coachlist', [AdminController::class, 'coachList'])->name('admin.coachlist');

    //userlist
    Route::get('/admin/users', [AdminController::class, 'userList'])->name('admin.userlist');
    Route::get('/admin/userlist/search', [AdminController::class, 'search'])->name('userlist.search');

    //Appt Details
    Route::get('/admin/detail-schedule/{id}/{aptnum}', [AdminController::class, 'show'])->name('admindetailSchedule.show');
    Route::put('/admin/schedule/{id}', [AdminController::class, 'update'])->name('adminschedule.update');
    Route::put('/admin/schedule-report/{id}', [AdminController::class, 'reportupdate'])->name('adminschedulereport.update');

    //Admin Profile
    Route::get("/admin/profile", [AdminController::class, 'profile'])->name("adminprofile");
    Route::get("/admin/profile-setting", [AdminController::class, 'adminsetting'])->name("adminsetting");
    Route::put('/admin/profile-setting/{id}', [AdminController::class, 'adminupdate'])->name('adminprofile.update');
    Route::get("/admin/profile-security", [AdminController::class, 'adminpass'])->name("adminpass");
    Route::put('/admin/profile-security/password/{id}', [AdminController::class, 'adminpassupdate'])->name('adminpass.update');

    //Doc Profile
    Route::get("/admin/player/profile/{id}", [AdminController::class, 'playerprofile'])->name("adminplayerprofile");
    Route::get("/admin/player/{id}/profile-setting", [AdminController::class, 'admindocsetting'])->name("admindocsetting");
    Route::put('/admin/player/profile-setting/{id}', [AdminController::class, 'admindocupdate'])->name('adminplayerprofile.update');
    Route::get("/admin/player/{id}/profile-security", [AdminController::class, 'admindocpass'])->name("admindocpass");
    Route::put('/admin/player/profile-security/password/{id}', [AdminController::class, 'admindocpassupdate'])->name('admindocpass.update');
    Route::put('/admin/player/profile-security/email/{id}', [AdminController::class, 'admindocemail'])->name('admindocemail.update');

    Route::get("/admin/playerlist/new-player", [AdminController::class, 'newplayer'])->name("newplayer");
    Route::post('/admin/playerlist/new-player/register', [AdminController::class, 'storeplayer'])->name("addplayer");

    //Coach Profile
    // Show create coach form
    Route::get('admin/coach/create', [AdminController::class, 'createCoach'])->name('admin.createcoach');

    // Store the new coach
    Route::post('admin/coach', [AdminController::class, 'storeCoach'])->name('admin.storecoach');
    Route::get('admin/coaches', [AdminController::class, 'coachList'])->name('admin.coach.list');



    Route::get("/admin/coach/profile/{id}", [AdminController::class, 'coachprofile'])->name("coachprofile");
    Route::get("/admin/coach/{id}/profile-setting", [AdminController::class, 'coachesetting'])->name("coachesetting");
    Route::put('/admin/coach/profile-setting/{id}', [AdminController::class, 'coachupdate'])->name('coachupdate.update');
    Route::get("/admin/coach/{id}/profile-security", [AdminController::class, 'coachpass'])->name("coachpass");
    Route::put('/admin/coach/profile-security/password/{id}', [AdminController::class, 'coachpassupdate'])->name('coachpassupdate.update');
    Route::put('/admin/coach/profile-security/email/{id}', [AdminController::class, 'coachemailupdate'])->name('coachemailupdate.update');

    Route::delete('/admin/schedule/delete/{id}', [AdminController::class, 'apptdelete'])->name('apptdelete.delete');
    Route::delete('/admin/player/delete/{id}', [AdminController::class, 'playerdelete'])->name('playerdelete.delete');
    Route::delete('/admin/coach/delete/{id}', [AdminController::class, 'coachdelete'])->name('coachdelete.delete');

    //image upload

    Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
        $path = storage_path("app/public/{$folder}/{$filename}");
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    })->where('folder', 'training_images|match_images');
    

    Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
        $path = storage_path("app/public/{$folder}/{$filename}");
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    })->where('folder', 'training_images|match_images');
    
    
});


// Show forgot password form
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');

// Send reset link to email
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

// Show password reset form
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');

// Update the password
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

