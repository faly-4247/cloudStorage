<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\FileController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ApiController;
use App\Models\User;

// ============================================
// ROUTES PUBLIQUES (Vue étudiants)
// ============================================
Route::get('/', [StudentController::class, 'index'])->name('student.index');
Route::get('/student', [StudentController::class, 'index'])->name('student.home');
Route::get('/student/folders/{id}', [StudentController::class, 'show'])->name('student.folders.show');
Route::get('/student/download/{id}', [StudentController::class, 'download'])->name('student.download');
Route::get('/student/view/{id}', [StudentController::class, 'view'])->name('student.view');
Route::get('/student/download-folder/{id}', [StudentController::class, 'downloadFolder'])->name('student.download.folder');

// ============================================
// INTERFACE D'AUTHENTIFICATION ADMIN
// ============================================
Route::get('/admin-login', function() {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('admin-login');
})->name('admin.login');

Route::post('/register-admin', function(Request $request) {
    try {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
        ]);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('424744'),
            'email_verified_at' => now(),
        ]);
        
        Auth::login($user);
        $request->session()->regenerate();
        
        return response()->json([
            'success' => true,
            'redirect' => route('dashboard')
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
})->name('register.admin');

Route::post('/login-admin', function(Request $request) {
    try {
        $request->validate([
            'email' => 'required|email',
        ]);
        
        $user = User::where('email', $request->email)->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Email non trouvé'
            ], 404);
        }
        
        if (!Hash::check('424744', $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mot de passe incorrect'
            ], 401);
        }
        
        Auth::login($user, true);
        $request->session()->regenerate();
        
        return response()->json([
            'success' => true,
            'redirect' => route('dashboard')
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
})->name('login.admin');

// ============================================
// ROUTES PROTÉGÉES (Admin Dashboard)
// ============================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard principal
    Route::get('/dashboard', [FileController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des fichiers
    Route::post('/upload', [FileController::class, 'upload'])->name('upload');
    Route::get('/download/{id}', [FileController::class, 'download'])->name('download');
    Route::get('/view/{id}', [FileController::class, 'view'])->name('view');
    
    // Gestion des dossiers
    Route::post('/create-folder', [FolderController::class, 'createFolder'])->name('folders.create');
    Route::get('/folders/{id}', [FolderController::class, 'show'])->name('folders.show');
    
    // Routes API pour AJAX - CORRIGÉES
    Route::post('/move-file/{id}', [ApiController::class, 'moveFile'])->name('api.move.file');
    Route::delete('/delete-file/{id}', [ApiController::class, 'deleteFile'])->name('api.delete.file');
    Route::delete('/delete-folder/{id}', [ApiController::class, 'deleteFolder'])->name('api.delete.folder');
    
    // Déconnexion
    Route::post('/logout', function(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    })->name('logout');
});

// ============================================
// ROUTES DE DEBUG ET TEST
// ============================================
Route::get('/debug-app-url', function() {
    return response()->json([
        'app_url' => url('/'),
        'base_url' => base_path(),
        'current_url' => url()->current(),
        'routes' => [
            'move_file' => url('/move-file/{id}'),
            'delete_file' => url('/delete-file/{id}'),
            'delete_folder' => url('/delete-folder/{id}')
        ]
    ]);
});

// Routes de test API
Route::post('/test-api/post', function(Request $request) {
    return response()->json([
        'success' => true,
        'message' => 'POST test successful',
        'data_received' => $request->all(),
        'csrf_valid' => true,
        'timestamp' => now()
    ]);
});

Route::delete('/test-api/delete', function() {
    return response()->json([
        'success' => true,
        'message' => 'DELETE test successful',
        'timestamp' => now()
    ]);
});

// Route de test pour le téléchargement de dossier
Route::get('/test-download-folder/{id}', [StudentController::class, 'testDownload']);