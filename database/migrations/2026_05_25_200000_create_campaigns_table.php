<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('association_id')->constrained()->cascadeOnDelete();
            $table->string('name', 200);
            $table->text('description')->nullable();

            // Montant individuel attendu par membre (FCFA)
            $table->decimal('amount_per_member', 10, 2);
            // Objectif total optionnel (calculé sinon par nb membres × montant)
            $table->decimal('target_amount', 12, 2)->nullable();

            // Cible : tous les membres, une commission spécifique, ou liste manuelle (Phase 2)
            $table->enum('audience', ['all', 'commission'])->default('all');
            $table->foreignId('commission_id')->nullable()->constrained()->nullOnDelete();

            // Calendrier
            $table->date('start_date');
            $table->date('end_date')->nullable();

            // Cycle de vie
            $table->enum('status', ['draft', 'active', 'closed', 'archived'])->default('draft');

            // Rappels automatiques (Phase 2 : jobs)
            $table->boolean('reminders_enabled')->default(true);

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['association_id', 'status']);
            $table->index(['association_id', 'start_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
