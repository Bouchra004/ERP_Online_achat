<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->text('description');
            $table->decimal('montant_total', 10, 2);
            $table->enum('mode_paiement', ['immediat', 'reception']);
            $table->enum('statut_paiement', ['en_attente', 'valide', 'echoue'])->default('en_attente');
            $table->enum('statut', ['en_attente', 'confirmee', 'en_traitement', 'expediee', 'livree', 'annulee'])->default('en_attente');
            $table->enum('mode_expedition', ['aerien', 'maritime'])->nullable();
            $table->string('document_pdf')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commandes');
    }
};