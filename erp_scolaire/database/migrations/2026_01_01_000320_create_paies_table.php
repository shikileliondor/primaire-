<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personnel_id')->constrained('personnels')->cascadeOnDelete();
            $table->string('periode', 7);
            $table->decimal('salaire_base', 10, 2);
            $table->decimal('primes', 10, 2)->default(0);
            $table->decimal('retenues', 10, 2)->default(0);
            $table->decimal('net_a_payer', 10, 2);
            $table->date('date_paiement')->nullable();
            $table->string('statut')->default('en_attente')->index();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['personnel_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paies');
    }
};
