<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->id();

            // relation avec paiements
            $table->foreignId('paiement_id')
                ->constrained('paiements')
                ->onDelete('cascade');

            $table->string('etat'); // ex: en cours, validé, rejeté
            $table->text('commentaire')->nullable();
            $table->date('date_suivi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivis');
    }
};