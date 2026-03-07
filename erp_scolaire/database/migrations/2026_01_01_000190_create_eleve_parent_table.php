<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eleve_parent', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->cascadeOnDelete();
            $table->foreignId('parent_id')->constrained('parents')->cascadeOnDelete();
            $table->string('lien_parente')->nullable();
            $table->boolean('est_responsable_legal')->default(false);
            $table->boolean('est_contact_urgence')->default(false);
            $table->boolean('recoit_facture')->default(true);
            $table->timestamps();

            $table->unique(['eleve_id', 'parent_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleve_parent');
    }
};
