<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

defineProps<{
    commissions: Array<{ id: number; name: string; description: string | null; color: string; is_active: boolean; members_count: number }>;
}>();

const createForm = useForm({ name: '', description: '', color: '#64748B', is_active: true });

const editingId = ref<number | null>(null);
const editForm = useForm({ name: '', description: '', color: '#64748B', is_active: true });

const startEdit = (c: any) => {
    editingId.value = c.id;
    editForm.name = c.name;
    editForm.description = c.description ?? '';
    editForm.color = c.color;
    editForm.is_active = c.is_active;
};

const submitCreate = () => createForm.post(route('workspace.commissions.store'), { onSuccess: () => createForm.reset() });
const submitEdit   = () => editForm.put(route('workspace.commissions.update', editingId.value!), { onSuccess: () => editingId.value = null });
const remove = (c: any) => {
    if (confirm(`Supprimer la commission "${c.name}" ?`)) router.delete(route('workspace.commissions.destroy', c.id));
};
</script>

<template>
    <Head title="Commissions" />
    <WorkspaceLayout>
        <template #title>Commissions</template>

        <div class="grid gap-5 lg:grid-cols-3">
            <!-- Formulaire création -->
            <div class="lg:col-span-1">
                <div class="rounded-xl border bg-white p-5 shadow-sm">
                    <h3 class="mb-3 font-bold text-slate-800">➕ Nouvelle commission</h3>
                    <form @submit.prevent="submitCreate" class="space-y-3">
                        <input v-model="createForm.name" placeholder="Nom (ex: Bureau Jeunesse)" class="w-full rounded-lg border-slate-300 text-sm" required />
                        <textarea v-model="createForm.description" placeholder="Description (optionnel)" rows="2" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                        <div class="flex items-center gap-3">
                            <input v-model="createForm.color" type="color" class="h-9 w-12 rounded border-slate-300" />
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="createForm.is_active" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                                Active
                            </label>
                        </div>
                        <button :disabled="createForm.processing" class="w-full rounded-lg bg-orange-500 px-4 py-2 text-sm font-bold text-white hover:bg-orange-600 disabled:opacity-50">
                            Créer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Liste -->
            <div class="space-y-3 lg:col-span-2">
                <div v-if="commissions.length === 0" class="rounded-xl border border-dashed bg-white p-8 text-center text-slate-400">
                    Aucune commission. Créez-en une à gauche.
                </div>

                <div v-for="c in commissions" :key="c.id" class="rounded-xl border bg-white p-4 shadow-sm">
                    <!-- Mode vue -->
                    <div v-if="editingId !== c.id" class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="mt-1 h-3 w-3 rounded-full" :style="{ backgroundColor: c.color }"></div>
                            <div>
                                <div class="font-bold text-slate-800">{{ c.name }}</div>
                                <div class="text-xs text-slate-500">{{ c.description || 'Aucune description' }}</div>
                                <div class="mt-1 flex items-center gap-2 text-xs text-slate-400">
                                    <span>👥 {{ c.members_count }} membre(s)</span>
                                    <span v-if="!c.is_active" class="rounded-full bg-slate-100 px-2 py-0.5 text-slate-600">Inactive</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-2">
                            <button @click="startEdit(c)" class="text-sm text-orange-600 hover:underline">Éditer</button>
                            <button @click="remove(c)" class="text-sm text-red-600 hover:underline">Suppr</button>
                        </div>
                    </div>

                    <!-- Mode édition -->
                    <form v-else @submit.prevent="submitEdit" class="space-y-3">
                        <input v-model="editForm.name" class="w-full rounded-lg border-slate-300 text-sm" required />
                        <textarea v-model="editForm.description" rows="2" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                        <div class="flex items-center gap-3">
                            <input v-model="editForm.color" type="color" class="h-9 w-12 rounded border-slate-300" />
                            <label class="flex items-center gap-2 text-sm">
                                <input v-model="editForm.is_active" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                                Active
                            </label>
                        </div>
                        <div class="flex gap-2">
                            <button :disabled="editForm.processing" class="rounded-lg bg-orange-500 px-4 py-1.5 text-sm font-bold text-white disabled:opacity-50">Sauvegarder</button>
                            <button type="button" @click="editingId = null" class="rounded-lg border border-slate-300 px-4 py-1.5 text-sm">Annuler</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </WorkspaceLayout>
</template>
