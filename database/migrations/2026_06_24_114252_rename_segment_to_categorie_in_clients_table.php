<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('categorie', ['standard', 'vip', 'prospect', 'inactif'])->default('standard')->after('segment');
        });

        DB::statement('UPDATE clients SET categorie = segment');

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('segment');
        });
    }

    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->enum('segment', ['standard', 'vip', 'prospect', 'inactif'])->default('standard')->after('categorie');
        });

        DB::statement('UPDATE clients SET segment = categorie');

        Schema::table('clients', function (Blueprint $table) {
            $table->dropColumn('categorie');
        });
    }
};