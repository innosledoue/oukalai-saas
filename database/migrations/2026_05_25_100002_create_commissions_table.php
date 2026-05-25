<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('association_id')->constrained()->cascadeOnDelete();
            $table->string('name', 150);
            $table->string('slug', 150);
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#64748B');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['association_id', 'slug']);
            $table->index(['association_id', 'is_active']);
        });

        // FK depuis users vers commissions (en seconde étape : table créée)
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('commission_id')
                ->nullable()
                ->after('membership_number')
                ->constrained('commissions')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['commission_id']);
            $table->dropColumn('commission_id');
        });
        Schema::dropIfExists('commissions');
    }
};
