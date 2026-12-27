<?php

use App\Http\Controllers\AdministrationCompletenesController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BusinessActivityController;
use App\Http\Controllers\BussinessAssistantController;
use App\Http\Controllers\CommodityController;
use App\Http\Controllers\ContactManagementController;
use App\Http\Controllers\CooperationController;
use App\Http\Controllers\CooperationImageController;
use App\Http\Controllers\CooperationManagerController;
use App\Http\Controllers\CooperationSarprasController;
use App\Http\Controllers\CooperationAdministrationController;
use App\Http\Controllers\CooperationGeraiController;
use App\Http\Controllers\CooperativeStatusController;
use App\Http\Controllers\CooperativeReferenceValueController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DocumentationPmoController;
use App\Http\Controllers\ExistingCooperativeController;
use App\Http\Controllers\ExistingCooperativeImageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LandStatisticController;
use App\Http\Controllers\LinkDriveController;
use App\Http\Controllers\OnlineAttendanceController;
use App\Http\Controllers\PolygonController;
use App\Http\Controllers\ProblemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecordFormSevenController;
use App\Http\Controllers\RatController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\VillageController;
use App\Http\Controllers\WeeklyReportController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [HomeController::class, 'index'])->name('welcome');
Route::get('/home/articles', [HomeController::class, 'articles'])->name('home-articles');
Route::get('/home/announcements', [HomeController::class, 'announcements'])->name('home-announcements');
Route::get('/galleries', [HomeController::class, 'gallery'])->name('galleries');
Route::get('/contacts', [HomeController::class, 'contact'])->name('contacts');
Route::get('/performance/{id}', [HomeController::class, 'performance'])->name('performance');
Route::get('/map/filter', [HomeController::class, 'filter'])->name('map.filter');
Route::get('/koperasi-merah-putih/{cooperation}', [HomeController::class, 'cooperationProfile'])
    ->name('cooperations.profile');
Route::get('/koperasi-existing/{existingCooperative}', [HomeController::class, 'existingCooperativeProfile'])
    ->name('existing-cooperatives.profile');

Route::middleware('auth')->get('/access-denied', function () {
    return view('access.denied');
})->name('access.denied');



Route::middleware(['auth', 'route.permission'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/2026', [DashboardController::class, 'dashboard2026'])->name('dashboard.2026');
    Route::get('/dashboard/2026/form-eight', [DashboardController::class, 'formEight'])->name('dashboard.form-eight');
    Route::get('/dashboard/2026/form-nine', [DashboardController::class, 'formNine'])->name('dashboard.form-nine');
    Route::get('/dashboard/2026/form-ten', [DashboardController::class, 'formTen'])->name('dashboard.form-ten');
    Route::get('/dashboard/2026/form-eleven', [DashboardController::class, 'formEleven'])->name('dashboard.form-eleven');
    Route::get('/rat/2025', [DashboardController::class, 'rat2025'])->name('rat.2025');
    Route::get('/forms/2026', [DashboardController::class, 'forms2026'])->name('forms.2026');
    Route::get('/cooperation-members', [DashboardController::class, 'cooperationMember'])->name('cooperation-members');
    Route::get('/cooperation-members/export', [DashboardController::class, 'cooperationMemberExport'])
        ->name('cooperation-members.export');
    // Route::get('/online-attendance-analysis', [DashboardController::class, 'onlineAttendanceAnalysis'])->name('online-attendance-analysis');
    Route::get('/administrations', [AdministrationCompletenesController::class, 'index'])->name('administrations');


    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('role:admin')->group(function () {
        Route::resource('roles', RoleController::class)->except(['show']);
        Route::resource('users', UserManagementController::class)->except(['show']);
    });

    Route::resource('districts', DistrictController::class);

    Route::get('bussiness-assistants/{bussinessAssistant}/form-1', [BussinessAssistantController::class, 'form1'])
        ->name('bussiness-assistants.form-1');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-1',
        [BussinessAssistantController::class, 'storeOrUpdateFormOne']
    )->name('bussiness-assistants.form-1.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-2', [BussinessAssistantController::class, 'form2'])
        ->name('bussiness-assistants.form-2');

    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-2',
        [BussinessAssistantController::class, 'storeOrUpdateFormTwo']
    )->name('bussiness-assistants.form-2.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-3', [BussinessAssistantController::class, 'form3'])
        ->name('bussiness-assistants.form-3');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-3',
        [BussinessAssistantController::class, 'storeOrUpdateFormThree']
    )->name('bussiness-assistants.form-3.store');


    Route::get('bussiness-assistants/{bussinessAssistant}/form-4', [BussinessAssistantController::class, 'form4'])
        ->name('bussiness-assistants.form-4');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-4',
        [BussinessAssistantController::class, 'storeOrUpdateFormFour']
    )->name('bussiness-assistants.form-4.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-5', [BussinessAssistantController::class, 'form5'])
        ->name('bussiness-assistants.form-5');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-5',
        [BussinessAssistantController::class, 'storeOrUpdateFormFive']
    )->name('bussiness-assistants.form-5.store');



    Route::get('bussiness-assistants/{bussinessAssistant}/form-6', [BussinessAssistantController::class, 'form6'])
        ->name('bussiness-assistants.form-6');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-6',
        [BussinessAssistantController::class, 'storeOrUpdateFormSix']
    )->name('bussiness-assistants.form-6.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-7', [BussinessAssistantController::class, 'form7'])
        ->name('bussiness-assistants.form-7');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-7',
        [BussinessAssistantController::class, 'storeOrUpdateFormSeven']
    )->name('bussiness-assistants.form-7.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-8', [BussinessAssistantController::class, 'form8'])
        ->name('bussiness-assistants.form-8');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-8',
        [BussinessAssistantController::class, 'storeOrUpdateFormEight']
    )->name('bussiness-assistants.form-8.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-9', [BussinessAssistantController::class, 'form9'])
        ->name('bussiness-assistants.form-9');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-9',
        [BussinessAssistantController::class, 'storeOrUpdateFormNine']
    )->name('bussiness-assistants.form-9.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-10', [BussinessAssistantController::class, 'form10'])
        ->name('bussiness-assistants.form-10');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-10',
        [BussinessAssistantController::class, 'storeOrUpdateFormTen']
    )->name('bussiness-assistants.form-10.store');

    Route::get('bussiness-assistants/{bussinessAssistant}/form-eleven', [BussinessAssistantController::class, 'form11'])
        ->name('bussiness-assistants.form-11');
    Route::post(
        'bussiness-assistants/{bussinessAssistant}/form-11',
        [BussinessAssistantController::class, 'storeOrUpdateFormEleven']
    )->name('bussiness-assistants.form-11.store');



    Route::get('bussiness-assistants/{bussinessAssistant}/report', [BussinessAssistantController::class, 'generateReport'])
        ->name('bussiness-assistants.report');

    Route::get('bussiness-assistants/{bussinessAssistant}/simkopdes-completeness', [BussinessAssistantController::class, 'simkopdesCompletenes'])
        ->name('bussiness-assistants.simkopdes-completeness');

    Route::post(
        'bussiness-assistants/{bussinessAssistant}/simkopdes-completeness',
        [BussinessAssistantController::class, 'storeOrUpdateSimkopdesComplete']
    )->name('bussiness-assistants.simkopdes-completeness.store');



    Route::get('form-two/export', [BussinessAssistantController::class, 'formTwoExport'])->name('bussiness-assistants.form-two.export');
    Route::get('form-rat/export', [BussinessAssistantController::class, 'formRatExport'])->name('bussiness-assistants.form-rat.export');
    Route::get('form-three/export', [DashboardController::class, 'formThreeExport'])->name('dashboard.form-three.export');
    Route::get('form-nine/export', [DashboardController::class, 'formNineExport'])->name('dashboard.form-nine.export');
    Route::get('form-eight/export', [DashboardController::class, 'formEightExport'])->name('dashboard.form-eight.export');

    Route::get('land-statistics/export', [LandStatisticController::class, 'export'])->name('land-statistic.export');
    Route::resource('land-statistics', LandStatisticController::class);
    Route::resource('polygons', PolygonController::class);
    Route::get('bussiness-assistants/performance/{id}', [BussinessAssistantController::class, 'performance'])->name('bussiness-assistants.performance');
    Route::resource('bussiness-assistants', BussinessAssistantController::class);
    Route::get('cooperations/export', [CooperationController::class, 'export'])
        ->name('cooperations.export');
    Route::resource('cooperations', CooperationController::class);
    Route::get('cooperation-managers/export', [CooperationManagerController::class, 'export'])
        ->name('cooperation-managers.export');
    Route::get('cooperation-managers/template', [CooperationManagerController::class, 'downloadTemplate'])
        ->name('cooperation-managers.template');
    Route::post('cooperation-managers/import', [CooperationManagerController::class, 'import'])
        ->name('cooperation-managers.import');
    Route::resource('cooperation-managers', CooperationManagerController::class)->except(['show']);
    Route::get('cooperation-sarpras/export', [CooperationSarprasController::class, 'export'])
        ->name('cooperation-sarpras.export');
    Route::get('cooperation-sarpras/template', [CooperationSarprasController::class, 'downloadTemplate'])
        ->name('cooperation-sarpras.template');
    Route::post('cooperation-sarpras/import', [CooperationSarprasController::class, 'import'])
        ->name('cooperation-sarpras.import');
    Route::resource('cooperation-sarpras', CooperationSarprasController::class)->except(['show']);
    Route::get('cooperation-administrations/export', [CooperationAdministrationController::class, 'export'])
        ->name('cooperation-administrations.export');
    Route::get('cooperation-administrations/template', [CooperationAdministrationController::class, 'downloadTemplate'])
        ->name('cooperation-administrations.template');
    Route::post('cooperation-administrations/import', [CooperationAdministrationController::class, 'import'])
        ->name('cooperation-administrations.import');
    Route::resource('cooperation-administrations', CooperationAdministrationController::class)->except(['show']);
    Route::get('cooperation-gerais/export', [CooperationGeraiController::class, 'export'])
        ->name('cooperation-gerais.export');
    Route::get('cooperation-gerais/template', [CooperationGeraiController::class, 'downloadTemplate'])
        ->name('cooperation-gerais.template');
    Route::post('cooperation-gerais/import', [CooperationGeraiController::class, 'import'])
        ->name('cooperation-gerais.import');
    Route::resource('cooperation-gerais', CooperationGeraiController::class)->except(['show']);
    Route::get('/cooperations/{cooperation}/images', [CooperationImageController::class, 'index'])
        ->name('cooperations.images.index');
    Route::post('/cooperations/{cooperation}/images', [CooperationImageController::class, 'store'])
        ->name('cooperations.images.store');
    Route::delete('/cooperations/{cooperation}/images/{image}', [CooperationImageController::class, 'destroy'])
        ->name('cooperations.images.destroy');
    Route::resource('villages', VillageController::class);
    Route::resource('pmo-documentations', DocumentationPmoController::class);
    Route::get('/problems/export', [ProblemController::class, 'exportExcel'])->name('problems.export');
    Route::resource('problems', ProblemController::class);
    Route::get('contact-managements/export', [ContactManagementController::class, 'export'])
        ->name('contact-managements.export');
    Route::get('contact-managements/template', [ContactManagementController::class, 'downloadTemplate'])
        ->name('contact-managements.template');
    Route::post('contact-managements/import', [ContactManagementController::class, 'import'])
        ->name('contact-managements.import');
    Route::resource('contact-managements', ContactManagementController::class);
    Route::resource('weekly-reports', WeeklyReportController::class);
    Route::resource('link-drives', LinkDriveController::class);
    Route::get('rats/export', [RatController::class, 'export'])->name('rats.export');
    Route::get('rats/template', [RatController::class, 'downloadTemplate'])->name('rats.template');
    Route::post('rats/import', [RatController::class, 'import'])->name('rats.import');
    Route::resource('rats', RatController::class)->except(['show']);
    Route::resource('articles', ArticleController::class);
    Route::resource('announcements', AnnouncementController::class);
    Route::resource('commodities', CommodityController::class);
    // Route::get('/online-attendances/exp', [ProblemController::class, 'exportExcel'])->name('problems.export');
    Route::delete('/online-attendances/delete-by-month', [OnlineAttendanceController::class, 'deleteByMonth'])->name('attendances.deleteByMonth');
    Route::post('/online-attendances/import', [OnlineAttendanceController::class, 'import'])->name('attendances.import');
    Route::resource('online-attendances', OnlineAttendanceController::class);
    Route::post(
        '/form-seven/record-all',
        [RecordFormSevenController::class, 'storeAllRecord']
    )->name('form-seven.record.all');


    Route::resource('business-activities', BusinessActivityController::class);
    Route::resource('cooperative-statuses', CooperativeStatusController::class);
    Route::resource('cooperative-reference-values', CooperativeReferenceValueController::class)
        ->except(['show']);
    Route::get('/existing-cooperatives/template', [ExistingCooperativeController::class, 'downloadTemplate'])
        ->name('existing-cooperatives.template');
    Route::post('/existing-cooperatives/import', [ExistingCooperativeController::class, 'importExcel'])
        ->name('existing-cooperatives.import');
    Route::resource('existing-cooperatives', ExistingCooperativeController::class);
    Route::get('/existing-cooperatives/{existing_cooperative}/images', [ExistingCooperativeImageController::class, 'index'])
        ->name('existing-cooperatives.images.index');
    Route::post('/existing-cooperatives/{existing_cooperative}/images', [ExistingCooperativeImageController::class, 'store'])
        ->name('existing-cooperatives.images.store');
    Route::delete('/existing-cooperatives/{existing_cooperative}/images/{image}', [ExistingCooperativeImageController::class, 'destroy'])
        ->name('existing-cooperatives.images.destroy');
    
    Route::get('/districts/{district}/villages', [
        ExistingCooperativeController::class,
        'getVillages'
    ])->name('districts.villages');
});

require __DIR__ . '/auth.php';
