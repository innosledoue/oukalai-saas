<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

defineProps<{
    association: { id: number; name: string; type: string; logo_url: string | null; primary_color: string };
    kpis: {
        total_members: number;
        active_members: number;
        late_members: number;
        suspended_members: number;
        total_collected: number;
        open_campaigns: number;
        open_votes: number;
    };
}>();
</script>

<template>
    <Head title="Tableau de bord — OUKALAI" />
    <WorkspaceLayout>
        <template #title>Tableau de bord — {{ association.name }}</template>

        <!-- KPIs -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-5">
                <div class="text-3xl">👥</div>
                <div class="mt-2 text-2xl font-bold text-slate-800">{{ kpis.total_members }}</div>
                <div class="text-sm text-slate-500">Membres totaux</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">
                <div class="text-3xl">✅</div>
                <div class="mt-2 text-2xl font-bold text-emerald-700">{{ kpis.active_members }}</div>
                <div class="text-sm text-emerald-600">À jour</div>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                <div class="text-3xl">⏰</div>
                <div class="mt-2 text-2xl font-bold text-amber-700">{{ kpis.late_members }}</div>
                <div class="text-sm text-amber-600">En retard</div>
            </div>
            <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                <div class="text-3xl">🚫</div>
                <div class="mt-2 text-2xl font-bold text-red-700">{{ kpis.suspended_members }}</div>
                <div class="text-sm text-red-600">Suspendus</div>
            </div>
        </div>

        <!-- Roadmap -->
        <div class="mt-8 rounded-xl border border-orange-200 bg-orange-50 p-6">
            <h2 class="mb-3 flex items-center gap-2 text-base font-bold text-orange-900">🚧 Phase 0 — Setup terminé</h2>
            <p class="text-sm text-orange-800">
                L'infrastructure OUKALAI est prête : multi-tenant, auth OTP, rôles, Vue 3 + PWA.
                Les modules <strong>Membres</strong>, <strong>Campagnes</strong>, <strong>Paiements Mobile Money</strong>, <strong>Vote</strong> arrivent en Phase 1 à 3.
            </p>
        </div>
    </WorkspaceLayout>
</template>
