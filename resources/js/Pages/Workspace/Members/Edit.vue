<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{
    member: any;
    commissions: Array<{ id: number; name: string }>;
}>();

const form = useForm({
    first_name: props.member.first_name ?? '',
    last_name:  props.member.last_name ?? '',
    phone:      props.member.phone ?? '',
    email:      props.member.email ?? '',
    commission_id: props.member.commission_id,
    membership_status: props.member.membership_status,
    is_active:  props.member.is_active,
});

const submit = () => form.put(route('workspace.members.update', props.member.id));
const remove = () => {
    if (confirm(`Supprimer ${props.member.name} ?`)) {
        router.delete(route('workspace.members.destroy', props.member.id));
    }
};
</script>

<template>
    <Head :title="`Éditer ${member.name}`" />
    <WorkspaceLayout>
        <template #title>Éditer — {{ member.name }}</template>

        <form @submit.prevent="submit" class="mx-auto max-w-2xl space-y-5">
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center gap-4 border-b pb-4">
                    <img :src="member.avatar_url" class="h-14 w-14 rounded-full object-cover" />
                    <div>
                        <div class="font-mono text-xs text-slate-500">N° {{ member.membership_number || '—' }}</div>
                        <div class="text-xs text-slate-400">Inscrit le {{ new Date(member.created_at).toLocaleDateString('fr-FR') }}</div>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Prénom</label>
                        <input v-model="form.first_name" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Nom</label>
                        <input v-model="form.last_name" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Téléphone</label>
                        <input v-model="form.phone" type="tel" class="w-full rounded-lg border-slate-300 text-sm" />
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
                        <label class="mb-1 block text-sm font-semibold">Statut adhésion</label>
                        <select v-model="form.membership_status" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="active">À jour</option>
                            <option value="late">En retard</option>
                            <option value="suspended">Suspendu</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="inline-flex items-center gap-2">
                            <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                            <span class="text-sm">Compte actif (peut se connecter)</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <Link :href="route('workspace.members.index')" class="text-sm text-slate-600 hover:underline">← Retour</Link>
                <div class="flex gap-3">
                    <button type="button" @click="remove" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Supprimer</button>
                    <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                        {{ form.processing ? 'Sauvegarde…' : 'Sauvegarder' }}
                    </button>
                </div>
            </div>
        </form>
    </WorkspaceLayout>
</template>
