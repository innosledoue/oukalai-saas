<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

defineProps<{ commissions: Array<{ id: number; name: string }> }>();

const form = useForm({
    first_name: '', last_name: '', phone: '', email: '',
    commission_id: null as number | null,
    role: 'member' as 'member' | 'moderator',
    membership_status: 'active' as 'active' | 'late' | 'suspended',
});

const submit = () => form.post(route('workspace.members.store'));
</script>

<template>
    <Head title="Ajouter un membre" />
    <WorkspaceLayout>
        <template #title>Ajouter un membre</template>

        <form @submit.prevent="submit" class="mx-auto max-w-2xl space-y-5">
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Prénom *</label>
                        <input v-model="form.first_name" class="w-full rounded-lg border-slate-300 text-sm" required />
                        <p v-if="form.errors.first_name" class="mt-1 text-xs text-red-600">{{ form.errors.first_name }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Nom *</label>
                        <input v-model="form.last_name" class="w-full rounded-lg border-slate-300 text-sm" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Téléphone *</label>
                        <input v-model="form.phone" type="tel" placeholder="07XXXXXXXX" class="w-full rounded-lg border-slate-300 text-sm" required />
                        <p v-if="form.errors.phone" class="mt-1 text-xs text-red-600">{{ form.errors.phone }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Email</label>
                        <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Commission</label>
                        <select v-model="form.commission_id" class="w-full rounded-lg border-slate-300 text-sm">
                            <option :value="null">— Aucune —</option>
                            <option v-for="c in commissions" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Rôle *</label>
                        <select v-model="form.role" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="member">Membre</option>
                            <option value="moderator">Modérateur</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1 block text-sm font-semibold">Statut adhésion</label>
                        <select v-model="form.membership_status" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="active">À jour</option>
                            <option value="late">En retard</option>
                            <option value="suspended">Suspendu</option>
                        </select>
                    </div>
                </div>
                <p class="mt-4 rounded-lg bg-blue-50 p-3 text-xs text-blue-800">
                    ℹ Un numéro d'adhésion sera généré automatiquement. Le membre se connectera via OTP par SMS sur son téléphone.
                </p>
            </div>

            <div class="flex items-center justify-between">
                <Link :href="route('workspace.members.index')" class="text-sm text-slate-600 hover:underline">← Annuler</Link>
                <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                    {{ form.processing ? 'Création…' : 'Ajouter le membre' }}
                </button>
            </div>
        </form>
    </WorkspaceLayout>
</template>
