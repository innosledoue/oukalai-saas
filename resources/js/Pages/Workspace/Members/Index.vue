<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    members: { data: any[]; links: any[]; meta?: any };
    commissions: Array<{ id: number; name: string; color: string }>;
    filters: { q: string; status: string; commission_id: number | null; role: string };
    kpis: { total: number; active: number; late: number; suspended: number };
}>();

const filters = ref({ ...props.filters });

const apply = () => router.get(route('workspace.members.index'), {
    q: filters.value.q || undefined,
    status: filters.value.status || undefined,
    commission_id: filters.value.commission_id || undefined,
    role: filters.value.role || undefined,
}, { preserveState: true, replace: true });

const reset = () => {
    filters.value = { q: '', status: '', commission_id: null, role: '' };
    apply();
};

const statusBadge: Record<string, string> = {
    active:    'bg-emerald-100 text-emerald-700 border-emerald-200',
    late:      'bg-amber-100 text-amber-700 border-amber-200',
    suspended: 'bg-red-100 text-red-700 border-red-200',
};
const statusLabel: Record<string, string> = { active: 'À jour', late: 'En retard', suspended: 'Suspendu' };
const roleLabel: Record<string, string>   = { admin: 'Admin', moderator: 'Modérateur', member: 'Membre' };
</script>

<template>
    <Head title="Membres — OUKALAI" />
    <WorkspaceLayout>
        <template #title>Membres</template>
        <template #actions>
            <a :href="route('workspace.members.export', filters)" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                📊 Exporter
            </a>
            <Link :href="route('workspace.members.import.form')" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold hover:bg-slate-50">
                📥 Importer
            </Link>
            <Link :href="route('workspace.members.create')" class="rounded-lg bg-orange-500 px-4 py-2 text-sm font-bold text-white shadow hover:bg-orange-600">
                ➕ Ajouter
            </Link>
        </template>

        <!-- KPIs -->
        <div class="mb-5 grid gap-3 sm:grid-cols-4">
            <div class="rounded-xl border bg-white p-4">
                <div class="text-xs uppercase text-slate-500">Total</div>
                <div class="mt-1 text-2xl font-bold text-slate-800">{{ kpis.total }}</div>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
                <div class="text-xs uppercase text-emerald-700">À jour</div>
                <div class="mt-1 text-2xl font-bold text-emerald-800">{{ kpis.active }}</div>
            </div>
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                <div class="text-xs uppercase text-amber-700">En retard</div>
                <div class="mt-1 text-2xl font-bold text-amber-800">{{ kpis.late }}</div>
            </div>
            <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                <div class="text-xs uppercase text-red-700">Suspendus</div>
                <div class="mt-1 text-2xl font-bold text-red-800">{{ kpis.suspended }}</div>
            </div>
        </div>

        <!-- Filtres -->
        <div class="mb-4 rounded-xl border bg-white p-4">
            <div class="grid gap-3 sm:grid-cols-4">
                <input v-model="filters.q" @keyup.enter="apply" type="search" placeholder="Nom, téléphone, n° d'adhésion..." class="rounded-lg border-slate-300 text-sm" />
                <select v-model="filters.status" @change="apply" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Tous statuts</option>
                    <option value="active">À jour</option>
                    <option value="late">En retard</option>
                    <option value="suspended">Suspendu</option>
                </select>
                <select v-model="filters.commission_id" @change="apply" class="rounded-lg border-slate-300 text-sm">
                    <option :value="null">Toutes commissions</option>
                    <option v-for="c in commissions" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
                <select v-model="filters.role" @change="apply" class="rounded-lg border-slate-300 text-sm">
                    <option value="">Tous rôles</option>
                    <option value="admin">Admin</option>
                    <option value="moderator">Modérateur</option>
                    <option value="member">Membre</option>
                </select>
            </div>
            <div class="mt-3 flex justify-between text-xs">
                <button @click="apply" class="rounded-lg bg-slate-800 px-3 py-1.5 font-semibold text-white">Filtrer</button>
                <button @click="reset" class="text-slate-500 underline">Réinitialiser</button>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-hidden rounded-xl border bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3 text-left">Membre</th>
                        <th class="px-4 py-3 text-left">N° d'adhésion</th>
                        <th class="px-4 py-3 text-left">Téléphone</th>
                        <th class="px-4 py-3 text-left">Commission</th>
                        <th class="px-4 py-3 text-left">Rôle</th>
                        <th class="px-4 py-3 text-left">Statut</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="m in members.data" :key="m.id" class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img :src="m.avatar_url" class="h-9 w-9 rounded-full object-cover" />
                                <div>
                                    <div class="font-semibold text-slate-800">{{ m.name }}</div>
                                    <div class="text-xs text-slate-400">{{ m.email || '—' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ m.membership_number || '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ m.phone }}</td>
                        <td class="px-4 py-3">
                            <span v-if="m.commission" class="rounded-full px-2 py-0.5 text-xs font-semibold text-white" :style="{ backgroundColor: m.commission.color }">
                                {{ m.commission.name }}
                            </span>
                            <span v-else class="text-xs text-slate-400">—</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">{{ roleLabel[m.primary_role] || m.primary_role }}</td>
                        <td class="px-4 py-3">
                            <span :class="['rounded-full border px-2.5 py-0.5 text-xs font-semibold', statusBadge[m.membership_status]]">
                                {{ statusLabel[m.membership_status] }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <Link :href="route('workspace.members.edit', m.id)" class="text-sm font-semibold text-orange-600 hover:underline">Éditer</Link>
                        </td>
                    </tr>
                    <tr v-if="members.data.length === 0">
                        <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                            Aucun membre. <Link :href="route('workspace.members.create')" class="text-orange-600 underline">Ajouter le premier</Link>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div v-if="members.links?.length > 3" class="mt-4 flex flex-wrap gap-1">
            <Link v-for="(l, i) in members.links" :key="i" :href="l.url || '#'" v-html="l.label"
                  :class="['rounded-lg border px-3 py-1.5 text-sm', l.active ? 'border-orange-500 bg-orange-500 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50', !l.url && 'opacity-40 pointer-events-none']"
            />
        </div>
    </WorkspaceLayout>
</template>
