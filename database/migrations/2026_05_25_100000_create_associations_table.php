<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('associations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 150)->unique();
            $table->enum('type', ['mudev', 'club', 'association', 'autre'])->default('association');

            // Localisation
            $table->string('region', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('country', 2)->default('CI');

            // Identité visuelle
            $table->string('logo_path')->nullable();
            $table->char('primary_color', 7)->default('#F97316');
            $table->char('secondary_color', 7)->default('#1E3A5F');

            // Contact bureau
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();

            // Paramètres SaaS
            $table->enum('subscription_plan', ['free', 'starter', 'pro'])->default('free');
            $table->string('currency', 3)->default('XOF');
            $table->string('timezone', 64)->default('Africa/Abidjan');

            // Paramètres cotisation par défaut
            $table->decimal('default_contribution_amount', 10, 2)->nullable();
            $table->enum('default_frequency', ['monthly', 'quarterly', 'yearly', 'punctual'])->default('yearly');

            // Cycle de vie
            $table->boolean('is_active')->default(true);
            $table->timestamp('suspended_at')->nullable();
            $table->text('suspension_reason')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('associations');
    }
};
