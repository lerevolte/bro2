<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Models\Song;
use App\Models\ChartEntry;
use App\Services\ChartService;
use Illuminate\Support\Facades\Route;

// Публичные роуты
Route::get('/', function () {
    //dd(App\Models\Song::find(5938));
    // $baseUrl = 'https://narepite.site/music';
    // $query = DB::table('songs')
    //     ->where(function($q) use ($baseUrl) {
    //         $q->where('file_path', 'NOT LIKE', "$baseUrl%")
    //           ->orWhere('file_path_2', 'NOT LIKE', "$baseUrl%");
    //     })
    //     ->orderBy('id', 'desc')->count();
    // echo $query;
    return redirect()->route('login');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/password', [AuthController::class, 'passwordLogin'])->name('password.login');
Route::get('/auth/telegram/callback', [AuthController::class, 'telegramCallback'])->name('telegram.callback');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/miniapp', [App\Http\Controllers\MiniAppController::class, 'entry']);
Route::get('/miniapp/init', [App\Http\Controllers\MiniAppController::class, 'init']);

// QR-коды — публичная страница
Route::get('/qr/{token}', [App\Http\Controllers\QrCodeController::class, 'show'])->name('qr.show');
Route::get('/qr/image/{code}', [App\Http\Controllers\QrCodeController::class, 'image'])->name('qr.image');
Route::get('/qr/{token}/download', [App\Http\Controllers\QrCodeController::class, 'downloadZip'])->name('qr.download');
Route::get('/qr/{token}/download-csv', [App\Http\Controllers\QrCodeController::class, 'downloadCsv'])->name('qr.download.csv');

Route::get('/dl/{token}', [DashboardController::class, 'downloadByToken']);




// Защищённые роуты
Route::middleware(['tg.auth', 'miniapp'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Songs
    Route::get('/songs', function (\Illuminate\Http\Request $request, ChartService $chartService) {
        $user = $request->get('auth_user');
        
        $songs = Song::where('user_id', $user->user_id)
            ->notDeleted()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // Получаем текущий чарт для бейджей
        $chart = $chartService->getOrCreateCurrentChart();

        // ID песен в текущем чарте (для бейджа "В чарте")
        $chartSongIds = ChartEntry::where('chart_id', $chart->id)
            ->pluck('song_id')
            ->toArray();

        return view('dashboard.songs', compact('songs', 'chartSongIds'));
    })->name('songs.index');
    
    Route::get('/songs/{id}', [DashboardController::class, 'showSong'])->name('songs.show');
    Route::post('/songs/{id}/download/{variant?}', [DashboardController::class, 'createDownloadLink'])
    ->where('variant', '[12]')
    ->name('songs.download');
    
    // Charts (заглушка)
    Route::get('/charts', function () {
        return view('dashboard.charts');
    })->name('charts.index');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/credentials', [ProfileController::class, 'updateCredentials'])->name('profile.update-credentials');

    Route::get('/create', [App\Http\Controllers\GenerateController::class, 'create'])->name('generate.create');
    

    // Charts
    Route::get('/charts', [App\Http\Controllers\ChartController::class, 'index'])->name('charts.index');
    Route::get('/charts/valentine', [App\Http\Controllers\ChartController::class, 'valentine'])->name('charts.valentine');
    Route::get('/charts/all-time', [App\Http\Controllers\ChartController::class, 'allTime'])->name('charts.allTime');
    Route::get('/charts/archive', [App\Http\Controllers\ChartController::class, 'archive'])->name('charts.archive');
    Route::get('/charts/{id}', [App\Http\Controllers\ChartController::class, 'show'])->name('charts.show');
    

    // Payment
    Route::get('/buy', [App\Http\Controllers\PaymentController::class, 'index'])->name('payment.index');
    Route::get('/payment/success', [App\Http\Controllers\PaymentController::class, 'success'])->name('payment.success');

    Route::get('/admin/qr', [App\Http\Controllers\QrCodeController::class, 'adminForm'])->name('admin.qr.index');
    Route::post('/admin/qr/generate', [App\Http\Controllers\QrCodeController::class, 'generate'])->name('admin.qr.generate');
    Route::get('/admin/qr/{token}', [App\Http\Controllers\QrCodeController::class, 'show'])->name('admin.qr.show');
});

// Диагностика cookie
Route::get('/debug-cookie', function (\Illuminate\Http\Request $request) {
    return response()->json([
        'all_cookies' => $request->cookies->all(),
        'tg_session' => $request->cookie('tg_session'),
        'header_cookie' => $request->header('Cookie'),
    ]);
});