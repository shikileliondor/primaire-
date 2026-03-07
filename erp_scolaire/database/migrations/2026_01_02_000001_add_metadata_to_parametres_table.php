<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('parametres', function (Blueprint $table) {
            $table->string('section')->default('general')->after('cle');
            $table->string('input_type')->default('text')->after('valeur');
            $table->json('options')->nullable()->after('input_type');
            $table->boolean('is_system')->default(false)->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('parametres', function (Blueprint $table) {
            $table->dropColumn(['section', 'input_type', 'options', 'is_system']);
        });
    }
};
