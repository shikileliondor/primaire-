<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documentables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->cascadeOnDelete();
            $table->morphs('documentable');
            $table->boolean('is_principal')->default(false);
            $table->timestamps();

            $table->unique(['document_id', 'documentable_type', 'documentable_id'], 'documentables_unique_link');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documentables');
    }
};
