<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    campaigns: { data: any[]; links: any[] };
    filters: { status: string };
}>();

const status = ref(props.filters.status);
const filterStatus = () => router.get(route('workspace.campaigns.index'), { status: status.value || undefined }, { preserveState: true, replace: true });

const statusBadge: Record<string, string> = {
    draft:    'bg-slate-100 text-slate-700 border-slate-200',
    active:   'bg-emerald-100 text-emerald-700 border-emerald-200',
    closed:   'bg-blue-100 text-blue-700 border-blue-200',
    archived: 'bg-gray-100 text-gray-500 border-gray-200',
};
const statusLabel: Record<string, string> = { draft: 'Brouillon', active: 'Active', closed: 'Clôturée', archived: 'Archivée' };

const fmt = (n: number) => new Intl.NumberFormat('fr-FR').format(n) + ' FCFA';
</script>

<template>
    <Head title="Campagnes" />
    <WorkspaceLayout>
        <template #title>Campagnes de cotisation</template>
        <template #actions>
            <Link :href="route('workspace.campaigns.create')" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-bold text-white shadow hover:bg-orange-600">
                ➕ Nouvelle campagne
            </Link>
        </template>

        <div class="mb-4 flex gap-2">
            <select v-model="status" @change="filterStatus" class="rounded-lg border-slate-300 text-sm">
                <option value="">Tous statuts</option>
                <option value="draft">Brouillon</option>
                <option value="active">Active</option>
                <option value="closed">Clôturée</option>
                <option value="archived">Archivée</option>
            </select>
        </div>

        <div v-if="campaigns.data.length === 0" class="rounded-xl border border-dashed bg-white p-12 text-center text-slate-400">
            Aucune campagne. <Link :href="route('workspace.campaigns.create')" class="text-orange-600 underline">Créer la première</Link>
        </div>

        <div v-else class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div v-for="c in campaigns.data" :key="c.id" class="rounded-xl border bg-white p-5 shadow-sm transition hover:shadow-md">
                <div class="mb-3 flex items-start justify-between gap-2">
                    <Link :href="route('workspace.campaigns.show', c.id)" class="font-bold text-slate-800 hover:text-orange-600">{{ c.name }}</Link>
                    <span :class="['shrink-0 rounded-full border px-2.5 py-0.5 text-xs font-semibold', statusBadge[c.status]]">
                        {{ statusLabel[c.status] }}
                    </span>
                </div>
                <p v-if="c.description" class="mb-3 line-clamp-2 text-xs text-slate-500">{{ c.description }}</p>
                <div class="space-y-1.5 border-t pt-3 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Montant / membre</span><span class="font-mono font-bold text-orange-600">{{ fmt(c.amount_per_member) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Début</span><span>{{ new Date(c.start_date).toLocaleDateString('fr-FR') }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Fin</span><span>{{ c.end_date ? new Date(c.end_date).toLocaleDateString('fr-FR') : 'Sans limite' }}</span></div>
                    <div v-if="c.commission" class="flex justify-between">
                        <span class="text-slate-500">Cible</span>
                        <span class="rounded-full px-2 py-0.5 text-xs text-white" :style="{ backgroundColor: c.commission.color }">{{ c.commission.name }}</span>
                    </div>
                    <div v-else class="flex justify-between"><span class="text-slate-500">Cible</span><span class="text-xs">Tous les membres</span></div>
                </div>
                <div class="mt-4 flex gap-2 border-t pt-3 text-sm">
                    <Link :href="route('workspace.campaigns.show', c.id)" class="flex-1 rounded-lg bg-slate-100 px-3 py-1.5 text-center font-semibold text-slate-700 hover:bg-slate-200">Détail</Link>
                    <Link :href="route('workspace.campaigns.edit', c.id)" class="flex-1 rounded-lg bg-orange-100 px-3 py-1.5 text-center font-semibold text-orange-700 hover:bg-orange-200">Éditer</Link>
                </div>
            </div>
        </div>

        <div v-if="campaigns.links?.length > 3" class="mt-5 flex flex-wrap gap-1">
            <Link v-for="(l, i) in campaigns.links" :key="i" :href="l.url || '#'" v-html="l.label"
                  :class="['rounded-lg border px-3 py-1.5 text-sm', l.active ? 'border-orange-500 bg-orange-500 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50', !l.url && 'opacity-40 pointer-events-none']"
            />
        </div>
    </WorkspaceLayout>
</template>
