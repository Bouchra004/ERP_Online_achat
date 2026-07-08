<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\PdfExtractionController;
use App\Http\Controllers\UtilisateurController;
use App\Http\Controllers\ConversationController;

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

    Route::resource('utilisateurs', UtilisateurController::class)->except(['show']);
});

Route::middleware(['auth', 'role:admin,agent'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'total_clients'         => \App\Models\Client::count(),
            'total_commandes'       => \App\Models\Commande::count(),
            'commandes_en_attente'  => \App\Models\Commande::where('statut', 'en_attente')->count(),
            'commandes_livrees'     => \App\Models\Commande::where('statut', 'livree')->count(),
            'montant_total'         => \App\Models\Commande::sum('montant_total'),
            'colis_aujourdhui'      => \App\Models\Commande::whereDate('date_livraison_estimee', today())->count(),
        ];

        $colisAujourdhui = \App\Models\Commande::with('client')
            ->whereDate('date_livraison_estimee', today())
            ->get();

        return view('agent.dashboard', compact('stats', 'colisAujourdhui'));
    })->name('dashboard');

    Route::get('/clients/create', [ClientController::class, 'create'])
        ->name('clients.create');
    Route::post('/clients', [ClientController::class, 'storeNew'])
        ->name('clients.storeNew');
    Route::resource('clients', ClientController::class)->only([
        'index', 'show', 'edit', 'update', 'destroy'
    ]);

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

    Route::get('/conversations', [ConversationController::class, 'index'])
        ->name('conversations.index');
    Route::get('/conversations/{conversation}', [ConversationController::class, 'show'])
        ->name('conversations.show');
    Route::post('/conversations/{conversation}/messages', [ConversationController::class, 'sendMessage'])
        ->name('conversations.messages.store');
});

require __DIR__.'/auth.php';