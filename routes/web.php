<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\InteractionController;
use App\Http\Controllers\ClientTagController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PdfExtractionController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin,agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'total_clients' => \App\Models\Client::count(),
            'total_commandes' => \App\Models\Commande::count(),
            'commandes_en_attente' => \App\Models\Commande::where('statut', 'en_attente')->count(),
            'commandes_livrees' => \App\Models\Commande::where('statut', 'livree')->count(),
            'montant_total' => \App\Models\Commande::sum('montant_total'),
            'rappels_aujourdhui' => \App\Models\Interaction::whereDate('date_rappel', today())->count(),
        ];
        return view('agent.dashboard', compact('stats'));
    })->name('dashboard');

    Route::get('/clients/create', [ClientController::class, 'create'])
        ->name('clients.create');
    Route::post('/clients', [ClientController::class, 'storeNew'])
        ->name('clients.storeNew');

    Route::resource('clients', ClientController::class)->only([
        'index', 'show', 'edit', 'update', 'destroy'
    ]);

    Route::post('/clients/{client}/interactions', [InteractionController::class, 'store'])
        ->name('clients.interactions.store');
    Route::delete('/interactions/{interaction}', [InteractionController::class, 'destroy'])
        ->name('interactions.destroy');

    Route::post('/clients/{client}/tags', [ClientTagController::class, 'store'])
        ->name('clients.tags.store');
    Route::delete('/clients/{client}/tags/{tag}', [ClientTagController::class, 'destroy'])
        ->name('clients.tags.destroy');

    Route::get('/clients/{client}/commandes/create', [CommandeController::class, 'create'])
        ->name('clients.commandes.create');
    Route::post('/clients/{client}/commandes', [CommandeController::class, 'store'])
        ->name('clients.commandes.store');

    Route::get('/commandes/create', [CommandeController::class, 'createGeneral'])
        ->name('commandes.create');
    Route::post('/commandes', [CommandeController::class, 'storeGeneral'])
        ->name('commandes.storeGeneral');

    Route::resource('commandes', CommandeController::class)->only([
        'index', 'show', 'edit', 'update', 'destroy'
    ]);

    Route::post('/pdf/extract', [PdfExtractionController::class, 'extract'])
        ->name('pdf.extract');
});

Route::middleware(['auth', 'role:client'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', function () {
        return view('client.dashboard');
    })->name('dashboard');
});

require __DIR__.'/auth.php';