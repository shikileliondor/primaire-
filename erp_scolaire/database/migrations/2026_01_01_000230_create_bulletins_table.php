<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eleve_id')->constrained('eleves')->cascadeOnDelete();
            $table->foreignId('composition_id')->constrained('compositions')->cascadeOnDelete();
            $table->decimal('moyenne_generale', 5, 2)->nullable();
            $table->unsignedInteger('classement')->nullable();
            $table->text('appreciation')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['eleve_id', 'composition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
