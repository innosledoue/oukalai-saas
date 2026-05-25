<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    campaign: any;
    commissions: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    name: props.campaign.name,
    description: props.campaign.description ?? '',
    amount_per_member: props.campaign.amount_per_member,
    target_amount: props.campaign.target_amount ?? '',
    audience: props.campaign.audience,
    commission_id: props.campaign.commission_id,
    start_date: props.campaign.start_date,
    end_date: props.campaign.end_date ?? '',
    reminders_enabled: props.campaign.reminders_enabled,
    status: props.campaign.status,
});

const submit = () => form.put(route('workspace.campaigns.update', props.campaign.id));
const archive = () => {
    if (confirm('Archiver cette campagne ?')) router.delete(route('workspace.campaigns.destroy', props.campaign.id));
};
</script>

<template>
    <Head :title="`Éditer ${campaign.name}`" />
    <WorkspaceLayout>
        <template #title>Éditer — {{ campaign.name }}</template>

        <form @submit.prevent="submit" class="mx-auto max-w-2xl space-y-5">
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="grid gap-4">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Nom *</label>
                        <input v-model="form.name" class="w-full rounded-lg border-slate-300 text-sm" required />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Description</label>
                        <textarea v-model="form.description" rows="3" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Montant / membre (FCFA) *</label>
                            <input v-model="form.amount_per_member" type="number" min="0" step="100" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Objectif total</label>
                            <input v-model="form.target_amount" type="number" min="0" step="1000" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Début *</label>
                            <input v-model="form.start_date" type="date" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Fin</label>
                            <input v-model="form.end_date" type="date" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Cible</label>
                        <select v-model="form.audience" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="all">Tous les membres</option>
                            <option value="commission">Une commission</option>
                        </select>
                        <select v-if="form.audience === 'commission'" v-model="form.commission_id" class="mt-2 w-full rounded-lg border-slate-300 text-sm">
                            <option :value="null">— Choisir —</option>
                            <option v-for="c in commissions" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Statut</label>
                        <select v-model="form.status" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="draft">Brouillon</option>
                            <option value="active">Active</option>
                            <option value="closed">Clôturée</option>
                            <option value="archived">Archivée</option>
                        </select>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input v-model="form.reminders_enabled" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                        <span class="text-sm">Rappels automatiques activés</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <Link :href="route('workspace.campaigns.show', campaign.id)" class="text-sm text-slate-600 hover:underline">← Retour</Link>
                <div class="flex gap-3">
                    <button type="button" @click="archive" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Archiver</button>
                    <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                        {{ form.processing ? 'Sauvegarde…' : 'Sauvegarder' }}
                    </button>
                </div>
            </div>
        </form>
    </WorkspaceLayout>
</template>
