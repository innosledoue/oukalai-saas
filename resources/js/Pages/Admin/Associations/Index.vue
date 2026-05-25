<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
    associations: {
        data: Array<{
            id: number; name: string; slug: string; type: string; region: string | null;
            subscription_plan: string; is_active: boolean; users_count: number; admins_count: number; members_count: number;
            created_at: string;
        }>;
        links: any[]; meta: any;
    };
    filters: { q: string };
}>();

const search = ref(props.filters.q ?? '');
const submitSearch = () => router.get(route('admin.associations.index'), { q: search.value }, { preserveState: true, replace: true });

const typeLabels: Record<string, string> = { mudev: 'MUDEV', club: 'Club', association: 'Association', autre: 'Autre' };
const planColors: Record<string, string> = { free: 'bg-slate-100 text-slate-700', starter: 'bg-blue-100 text-blue-700', pro: 'bg-orange-100 text-orange-700' };
</script>

<template>
    <Head title="Associations — OUKALAI Admin" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Associations OUKALAI</h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl space-y-4 sm:px-6 lg:px-8">
                <!-- Toolbar -->
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <form @submit.prevent="submitSearch" class="flex flex-1 gap-2">
                        <input v-model="search" type="search" placeholder="Rechercher (nom, slug, région…)" class="flex-1 rounded-lg border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500" />
                        <button class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white">Rechercher</button>
                    </form>
                    <Link :href="route('admin.associations.create')" class="inline-flex items-center justify-center gap-2 rounded-lg bg-orange-500 px-4 py-2 text-sm font-bold text-white shadow hover:bg-orange-600">
                        ➕ Nouvelle association
                    </Link>
                </div>

                <!-- Table -->
                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3 text-left">Association</th>
                                <th class="px-4 py-3 text-left">Type</th>
                                <th class="px-4 py-3 text-left">Région</th>
                                <th class="px-4 py-3 text-center">Membres</th>
                                <th class="px-4 py-3 text-left">Plan</th>
                                <th class="px-4 py-3 text-left">Statut</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="a in associations.data" :key="a.id" class="hover:bg-slate-50">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-800">{{ a.name }}</div>
                                    <div class="text-xs text-slate-400">/{{ a.slug }}</div>
                                </td>
                                <td class="px-4 py-3 text-slate-600">{{ typeLabels[a.type] ?? a.type }}</td>
                                <td class="px-4 py-3 text-slate-600">{{ a.region || '—' }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="rounded-full bg-blue-100 px-2.5 py-0.5 text-xs font-semibold text-blue-700">{{ a.users_count }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span :class="['rounded-full px-2.5 py-0.5 text-xs font-semibold', planColors[a.subscription_plan]]">{{ a.subscription_plan }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span v-if="a.is_active" class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Active</span>
                                    <span v-else class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Suspendue</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <Link :href="route('admin.associations.edit', a.id)" class="text-sm font-semibold text-orange-600 hover:underline">Éditer</Link>
                                </td>
                            </tr>
                            <tr v-if="associations.data.length === 0">
                                <td colspan="7" class="px-4 py-12 text-center text-slate-400">
                                    Aucune association. <Link :href="route('admin.associations.create')" class="text-orange-600 underline">Créer la première</Link>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination (simplifiée) -->
                <div v-if="associations.links?.length > 3" class="flex flex-wrap gap-1">
                    <Link v-for="(l, i) in associations.links" :key="i"
                          :href="l.url || '#'"
                          v-html="l.label"
                          :class="['rounded-lg border px-3 py-1.5 text-sm', l.active ? 'border-orange-500 bg-orange-500 text-white' : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50', !l.url && 'opacity-40 pointer-events-none']"
                    />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
