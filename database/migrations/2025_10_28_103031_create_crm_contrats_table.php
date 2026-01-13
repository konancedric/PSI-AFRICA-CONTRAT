<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('crm_contrats', function (Blueprint $table) {
            $table->id();
            $table->string('numero_fiche')->nullable();
            $table->string('candidat')->nullable();
            $table->string('destination')->nullable();
            $table->string('type_visa')->nullable();
            $table->decimal('montant_total', 15, 2)->default(0);
            $table->decimal('avance_versee', 15, 2)->default(0);
            $table->decimal('reste_a_payer', 15, 2)->default(0);
            $table->decimal('reliquat', 15, 2)->default(0);
            $table->string('mode_paiement')->nullable();
            $table->string('montant_lettres')->nullable();
            $table->string('nom_conseiller')->nullable();
            $table->string('lieu_contrat')->nullable();
            $table->date('date_contrat')->nullable();
            $table->text('observations')->nullable();
            $table->string('statut')->default('actif');
            
            // ✅ AJOUT DU CHAMP user_id MANQUANT
            $table->unsignedBigInteger('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crm_contrats');
    }
};