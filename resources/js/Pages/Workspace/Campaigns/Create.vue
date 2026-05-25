<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    commissions: Array<{ id: number; name: string }>;
    defaultAmount: string | null;
    defaultFrequency: string;
}>();

const today = new Date().toISOString().slice(0, 10);

const form = useForm({
    name: '',
    description: '',
    amount_per_member: props.defaultAmount ?? '',
    target_amount: '',
    audience: 'all' as 'all' | 'commission',
    commission_id: null as number | null,
    start_date: today,
    end_date: '',
    reminders_enabled: true,
    status: 'draft' as 'draft' | 'active',
});

const submit = () => form.post(route('workspace.campaigns.store'));
</script>

<template>
    <Head title="Nouvelle campagne" />
    <WorkspaceLayout>
        <template #title>Nouvelle campagne</template>

        <form @submit.prevent="submit" class="mx-auto max-w-2xl space-y-5">
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="grid gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Nom de la campagne *</label>
                        <input v-model="form.name" placeholder="Ex: Cotisation annuelle 2026" class="w-full rounded-lg border-slate-300 text-sm" required />
                        <p v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Objectif, contexte, message pour les membres..."></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Montant par membre (FCFA) *</label>
                            <input v-model="form.amount_per_member" type="number" min="0" step="100" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Objectif total (FCFA)</label>
                            <input v-model="form.target_amount" type="number" min="0" step="1000" class="w-full rounded-lg border-slate-300 text-sm" />
                            <p class="mt-1 text-xs text-slate-400">Auto-calculé sinon (nb membres × montant)</p>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Date de début *</label>
                            <input v-model="form.start_date" type="date" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Date de fin</label>
                            <input v-model="form.end_date" type="date" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-semibold">Cible</label>
                        <div class="flex gap-3">
                            <label class="flex flex-1 cursor-pointer items-center gap-2 rounded-lg border p-3 text-sm" :class="form.audience === 'all' ? 'border-orange-500 bg-orange-50' : 'border-slate-200'">
                                <input v-model="form.audience" type="radio" value="all" class="text-orange-500" />
                                <span>👥 Tous les membres</span>
                            </label>
                            <label class="flex flex-1 cursor-pointer items-center gap-2 rounded-lg border p-3 text-sm" :class="form.audience === 'commission' ? 'border-orange-500 bg-orange-50' : 'border-slate-200'">
                                <input v-model="form.audience" type="radio" value="commission" class="text-orange-500" />
                                <span>🧩 Une commission</span>
                            </label>
                        </div>
                        <select v-if="form.audience === 'commission'" v-model="form.commission_id" class="mt-3 w-full rounded-lg border-slate-300 text-sm" required>
                            <option :value="null">— Choisir une commission —</option>
                            <option v-for="c in commissions" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="inline-flex items-center gap-2">
                            <input v-model="form.reminders_enabled" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                            <span class="text-sm">Activer les rappels automatiques (J-7, J-3, J-0)</span>
                        </label>
                        <p class="mt-1 text-xs text-slate-400">Les rappels seront envoyés en Phase 2 (jobs Laravel).</p>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Statut</label>
                        <select v-model="form.status" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="draft">Brouillon (invisible)</option>
                            <option value="active">Active (visible aux membres)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <Link :href="route('workspace.campaigns.index')" class="text-sm text-slate-600 hover:underline">← Annuler</Link>
                <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                    {{ form.processing ? 'Création…' : 'Créer la campagne' }}
                </button>
            </div>
        </form>
    </WorkspaceLayout>
</template>
