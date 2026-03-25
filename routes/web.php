    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\AdminPanel\AuthController;
    use App\Http\Controllers\LoanApplicationController;
    use App\Http\Controllers\Admin\AdminController;
    use App\Http\Controllers\AdminPanel\ProfileController;
    use App\Http\Controllers\HomeController;
    use App\Http\Controllers\SettingController;
    use App\Http\Controllers\LoanController;


    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/admin-login', [AuthController::class, 'login'])->name('admin.login');
    Route::post('/login-submit', [AuthController::class, 'login_submit'])->name('login.submit');

    Route::get('/account-settings', [AdminController::class, 'accountSettings'])->name('account.settings');
    Route::post('/update-logo', [AdminController::class, 'updateLogo'])->name('update.logo');

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/site-settings', [SettingController::class, 'index'])->name('site.settings');
    Route::post('/update-site', [SettingController::class, 'updateSiteInfo'])->name('update.site');

    Route::get('/footer-settings', [SettingController::class, 'footerPage'])->name('footer.page');
    Route::post('/update-footer', [SettingController::class, 'updateFooter'])->name('update.footer');

    Route::get('/hero-settings', [SettingController::class, 'heroPage'])->name('hero.page');
    Route::post('/update-hero', [SettingController::class, 'updateHero'])->name('update.hero');

    Route::get('/emi-settings', [SettingController::class, 'emiPage'])->name('emi.page');
    Route::post('/update-emi', [SettingController::class, 'updateEmi'])->name('update.emi');
    Route::get('/why-settings', [SettingController::class, 'whyPage'])->name('why.page');
    Route::post('/update-why', [SettingController::class, 'updateWhy'])->name('update.why');
    Route::get('/about-settings', [SettingController::class, 'aboutPage'])->name('about.page');
    Route::post('/update-about', [SettingController::class, 'updateAbout'])->name('update.about');
    Route::get('/process-settings', [SettingController::class, 'processPage'])->name('process.page');
    Route::post('/update-process', [SettingController::class, 'updateProcess'])->name('update.process');
    Route::get('/finance-settings', [SettingController::class, 'financePage'])->name('finance.page');
    Route::post('/update-finance', [SettingController::class, 'updateFinance'])->name('update.finance');
    Route::get('/team-settings', [SettingController::class, 'teamPage'])->name('team.page');
    Route::post('/update-team', [SettingController::class, 'updateTeam'])->name('update.team');

    Route::prefix('admin')->middleware(['admin.auth'])->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin-panel.dashboard');
        Route::get('/loan', [LoanController::class, 'index'])->name('dashboard.loan');
        
        Route::get('/loan/create', [LoanController::class, 'create'])->name('loan.create');
        Route::post('/loan/store', [LoanController::class, 'store'])->name('loan.store');

Route::get('/loan/edit/{id}', [LoanController::class, 'edit'])->name('dashboard.edit');

Route::put('/loan/update/{id}', [LoanController::class, 'update'])->name('dashboard.update');
Route::delete('/loan/delete/{id}', [LoanController::class, 'delete'])->name('dashboard.delete');



        Route::get('/logout', [AuthController::class, 'logout'])->name('admin-panel.logout');
    });
