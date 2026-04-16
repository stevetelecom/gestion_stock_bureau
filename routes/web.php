<?php
// routes/web.php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\EmployeController;
use App\Http\Controllers\AttributionController;
use App\Http\Controllers\AlerteController;
use App\Http\Controllers\HistoriqueController;
use Illuminate\Support\Facades\Route;

// ─── Redirection racine ───────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

// ─── Routes protégées par auth ────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
   // Profil (généré par Breeze, on garde)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Catégories
  
Route::resource('categories', CategoryController::class)
    ->parameters(['categories' => 'categorie'])
    ->except(['show']);
    // Articles
    Route::resource('articles', ArticleController::class);

    // Employés
Route::resource('employes', EmployeController::class)->except(['show']);
Route::get('/employes/{employe}/articles', [EmployeController::class, 'articles'])
     ->name('employes.articles');
        Route::get('/employes/{employe}', [EmployeController::class, 'show'])->name('employes.show');
    // Attributions
    Route::get('/attributions',                      [AttributionController::class, 'index'])->name('attributions.index');
    // Route::get('/attributions/create',               [AttributionController::class, 'create'])->name('attributions.create');
    Route::post('/attributions',                     [AttributionController::class, 'store'])->name('attributions.store');
    Route::put('/attributions/{attribution}',        [AttributionController::class, 'update'])->name('attributions.update');
    Route::delete('/attributions/{attribution}/restituer',
                                                     [AttributionController::class, 'restituer'])->name('attributions.restituer');

    // Alertes
    Route::get('/alertes', [AlerteController::class, 'index'])->name('alertes.index');

    // Historique
    Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');
});

// ─── Auth (Breeze) ────────────────────────────────────────────────────────────
require __DIR__.'/auth.php';