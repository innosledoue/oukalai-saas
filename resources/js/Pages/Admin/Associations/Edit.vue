<script setup lang="ts">
import { Head, useForm, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps<{
    association: {
        id: number; name: string; type: string; region: string | null; city: string | null;
        phone: string | null; email: string | null; primary_color: string;
        subscription_plan: string; is_active: boolean;
        default_contribution_amount: string | null; default_frequency: string;
    };
}>();

const form = useForm({
    name: props.association.name,
    type: props.association.type,
    region: props.association.region ?? '',
    city: props.association.city ?? '',
    phone: props.association.phone ?? '',
    email: props.association.email ?? '',
    primary_color: props.association.primary_color,
    subscription_plan: props.association.subscription_plan,
    is_active: props.association.is_active,
    default_contribution_amount: props.association.default_contribution_amount ?? '',
    default_frequency: props.association.default_frequency,
});

const submit = () => form.put(route('admin.associations.update', props.association.id));
const archive = () => {
    if (confirm('Archiver cette association ? (action réversible par DB)')) {
        router.delete(route('admin.associations.destroy', props.association.id));
    }
};
</script>

<template>
    <Head :title="`Éditer ${association.name}`" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold text-gray-800">Éditer — {{ association.name }}</h2>
        </template>

        <div class="py-6">
            <form @submit.prevent="submit" class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-sm font-semibold">Nom</label>
                            <input v-model="form.name" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Type</label>
                            <select v-model="form.type" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="mudev">MUDEV</option>
                                <option value="club">Club</option>
                                <option value="association">Association</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Plan</label>
                            <select v-model="form.subscription_plan" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="free">Free</option>
                                <option value="starter">Starter</option>
                                <option value="pro">Pro</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Région</label>
                            <input v-model="form.region" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Ville</label>
                            <input v-model="form.city" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Téléphone</label>
                            <input v-model="form.phone" type="tel" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Email</label>
                            <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Couleur</label>
                            <input v-model="form.primary_color" type="color" class="h-10 w-full rounded-lg border-slate-300" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Cotisation par défaut (FCFA)</label>
                            <input v-model="form.default_contribution_amount" type="number" min="0" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Fréquence</label>
                            <select v-model="form.default_frequency" class="w-full rounded-lg border-slate-300 text-sm">
                                <option value="monthly">Mensuel</option>
                                <option value="quarterly">Trimestriel</option>
                                <option value="yearly">Annuel</option>
                                <option value="punctual">Ponctuel</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="inline-flex items-center gap-2">
                                <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-orange-500" />
                                <span class="text-sm">Association active</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <Link :href="route('admin.associations.index')" class="text-sm text-slate-600 hover:underline">← Retour</Link>
                    <div class="flex gap-3">
                        <button type="button" @click="archive" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">Archiver</button>
                        <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                            {{ form.processing ? 'Sauvegarde…' : 'Sauvegarder' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
