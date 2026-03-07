<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->cascadeOnDelete();
            $table->foreignId('matiere_id')->constrained('matieres')->cascadeOnDelete();
            $table->foreignId('enseignant_id')->constrained('enseignants')->cascadeOnDelete();
            $table->foreignId('composition_id')->constrained('compositions')->cascadeOnDelete();
            $table->decimal('note', 5, 2);
            $table->decimal('coefficient', 5, 2)->default(1);
            $table->text('observation')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['eleve_id', 'matiere_id', 'enseignant_id', 'composition_id'], 'notes_unique_eleve_matiere_enseignant_composition');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
