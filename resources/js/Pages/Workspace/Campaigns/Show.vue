<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    campaign: any;
    computedTargetAmount: number;
}>();

const fmt = (n: number | string) => new Intl.NumberFormat('fr-FR').format(Number(n)) + ' FCFA';

const statusBadge: Record<string, string> = {
    draft:    'bg-slate-100 text-slate-700 border-slate-200',
    active:   'bg-emerald-100 text-emerald-700 border-emerald-200',
    closed:   'bg-blue-100 text-blue-700 border-blue-200',
    archived: 'bg-gray-100 text-gray-500 border-gray-200',
};

const nextAction: Record<string, string> = { draft: 'Publier', active: 'Clôturer', closed: 'Archiver' };

const toggle = () => router.patch(route('workspace.campaigns.toggle-status', props.campaign.id));
</script>

<template>
    <Head :title="campaign.name" />
    <WorkspaceLayout>
        <template #title>{{ campaign.name }}</template>
        <template #actions>
            <button v-if="nextAction[campaign.status]" @click="toggle"
                    class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-bold text-white hover:bg-slate-900">
                → {{ nextAction[campaign.status] }}
            </button>
            <Link :href="route('workspace.campaigns.edit', campaign.id)" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-bold text-white hover:bg-orange-600">
                ✏ Éditer
            </Link>
        </template>

        <div class="mx-auto max-w-3xl space-y-5">
            <!-- En-tête -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-start justify-between gap-3">
                    <div>
                        <span :class="['inline-block rounded-full border px-2.5 py-0.5 text-xs font-semibold', statusBadge[campaign.status]]">
                            {{ campaign.status }}
                        </span>
                        <h2 class="mt-2 text-2xl font-bold text-slate-800">{{ campaign.name }}</h2>
                        <p v-if="campaign.description" class="mt-2 text-sm text-slate-600">{{ campaign.description }}</p>
                    </div>
                </div>

                <!-- Stats grid -->
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-lg bg-orange-50 p-4">
                        <div class="text-xs uppercase text-orange-700">Montant / membre</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-orange-800">{{ fmt(campaign.amount_per_member) }}</div>
                    </div>
                    <div class="rounded-lg bg-blue-50 p-4">
                        <div class="text-xs uppercase text-blue-700">Objectif total</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-blue-800">{{ fmt(campaign.target_amount || computedTargetAmount) }}</div>
                        <div v-if="!campaign.target_amount" class="mt-0.5 text-[10px] text-blue-500">(estimé selon nb membres)</div>
                    </div>
                    <div class="rounded-lg bg-emerald-50 p-4">
                        <div class="text-xs uppercase text-emerald-700">Collecté (Phase 2)</div>
                        <div class="mt-1 font-mono text-2xl font-bold text-emerald-800">{{ fmt(0) }}</div>
                    </div>
                </div>
            </div>

            <!-- Détails -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <h3 class="mb-3 font-bold text-slate-800">📅 Calendrier & cible</h3>
                <dl class="grid gap-3 sm:grid-cols-2 text-sm">
                    <div><dt class="text-slate-500">Début</dt><dd class="font-semibold">{{ new Date(campaign.start_date).toLocaleDateString('fr-FR') }}</dd></div>
                    <div><dt class="text-slate-500">Fin</dt><dd class="font-semibold">{{ campaign.end_date ? new Date(campaign.end_date).toLocaleDateString('fr-FR') : 'Sans limite' }}</dd></div>
                    <div><dt class="text-slate-500">Cible</dt>
                        <dd>
                            <span v-if="campaign.commission" class="rounded-full px-2 py-0.5 text-xs text-white" :style="{ backgroundColor: campaign.commission.color }">
                                {{ campaign.commission.name }}
                            </span>
                            <span v-else class="font-semibold">Tous les membres</span>
                        </dd>
                    </div>
                    <div><dt class="text-slate-500">Rappels auto</dt><dd class="font-semibold">{{ campaign.reminders_enabled ? '✅ Activés' : '❌ Désactivés' }}</dd></div>
                    <div><dt class="text-slate-500">Créée par</dt><dd class="font-semibold">{{ campaign.creator?.name ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500">Créée le</dt><dd class="font-semibold">{{ new Date(campaign.created_at).toLocaleDateString('fr-FR') }}</dd></div>
                </dl>
            </div>

            <!-- Placeholder Phase 2 -->
            <div class="rounded-xl border border-orange-200 bg-orange-50 p-5">
                <h3 class="mb-2 font-bold text-orange-900">🚧 Paiements arrivent en Phase 2</h3>
                <p class="text-sm text-orange-800">
                    Une fois la passerelle CinetPay ou FedPay intégrée, vous verrez ici les paiements reçus en temps réel,
                    le taux de recouvrement, et la liste des membres n'ayant pas encore payé.
                </p>
            </div>
        </div>
    </WorkspaceLayout>
</template>
