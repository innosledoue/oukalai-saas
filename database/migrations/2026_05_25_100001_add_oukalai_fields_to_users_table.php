<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // association_id NULLABLE : les super_admin OUKALAI n'appartiennent à aucune association
            $table->foreignId('association_id')
                ->nullable()
                ->after('id')
                ->constrained('associations')
                ->nullOnDelete();

            // Identité étendue
            $table->string('first_name', 100)->nullable()->after('name');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('avatar_path')->nullable()->after('phone');

            // OUKALAI : numéro d'adhésion unique par association
            $table->string('membership_number', 50)->nullable()->after('avatar_path');

            // Statut adhésion : à jour / en retard / suspendu
            $table->enum('membership_status', ['active', 'late', 'suspended'])->default('active')->after('membership_number');

            // Cycle de vie compte
            $table->boolean('is_active')->default(true)->after('membership_status');
            $table->timestamp('last_login_at')->nullable()->after('is_active');

            // Phone -> rendu requis pour les membres (login OTP), email reste optionnel
            // (on ne touche pas à la contrainte email ici, géré dans les Form Requests)

            $table->index(['association_id', 'is_active']);
            $table->index(['association_id', 'membership_status']);
            $table->unique(['association_id', 'membership_number'], 'users_asso_membership_unique');
            // Le phone doit être unique globalement (login OTP)
            $table->unique('phone', 'users_phone_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['association_id']);
            $table->dropUnique('users_asso_membership_unique');
            $table->dropUnique('users_phone_unique');
            $table->dropIndex(['association_id', 'is_active']);
            $table->dropIndex(['association_id', 'membership_status']);
            $table->dropColumn([
                'association_id', 'first_name', 'last_name', 'phone', 'avatar_path',
                'membership_number', 'membership_status', 'is_active', 'last_login_at',
            ]);
        });
    }
};
