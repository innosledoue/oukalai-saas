<script setup lang="ts">
import { Head, useForm, router } from '@inertiajs/vue3';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const props = defineProps<{ association: any }>();

const form = useForm({
    name: props.association.name,
    region: props.association.region ?? '',
    city: props.association.city ?? '',
    phone: props.association.phone ?? '',
    email: props.association.email ?? '',
    primary_color: props.association.primary_color,
    secondary_color: props.association.secondary_color,
    default_contribution_amount: props.association.default_contribution_amount ?? '',
    default_frequency: props.association.default_frequency,
    logo: null as File | null,
});

const submit = () => form.post(route('workspace.settings.update'), { forceFormData: true, preserveScroll: true });

const removeLogo = () => {
    if (confirm('Supprimer le logo ?')) router.delete(route('workspace.settings.logo.remove'), { preserveScroll: true });
};

const onLogoChange = (e: Event) => {
    form.logo = (e.target as HTMLInputElement).files?.[0] ?? null;
};
</script>

<template>
    <Head title="Paramètres" />
    <WorkspaceLayout>
        <template #title>Paramètres de l'association</template>

        <form @submit.prevent="submit" class="mx-auto max-w-3xl space-y-5">
            <!-- Identité visuelle -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <h3 class="mb-4 font-bold text-slate-800">🎨 Identité visuelle</h3>
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-1">
                        <label class="mb-2 block text-sm font-semibold">Logo</label>
                        <div class="flex flex-col items-center gap-2 rounded-lg border border-dashed p-4">
                            <img v-if="association.logo_url" :src="association.logo_url" class="h-24 w-24 rounded-lg object-cover" />
                            <div v-else class="flex h-24 w-24 items-center justify-center rounded-lg bg-slate-100 text-3xl">🏛️</div>
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="onLogoChange" class="text-xs" />
                            <button v-if="association.logo_url" type="button" @click="removeLogo" class="text-xs text-red-600 underline">Retirer</button>
                        </div>
                        <p v-if="form.errors.logo" class="mt-1 text-xs text-red-600">{{ form.errors.logo }}</p>
                    </div>
                    <div class="space-y-3 sm:col-span-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Nom de l'association</label>
                            <input v-model="form.name" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="mb-1 block text-sm font-semibold">Couleur principale</label>
                                <input v-model="form.primary_color" type="color" class="h-10 w-full rounded border-slate-300" />
                            </div>
                            <div>
                                <label class="mb-1 block text-sm font-semibold">Couleur secondaire</label>
                                <input v-model="form.secondary_color" type="color" class="h-10 w-full rounded border-slate-300" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <h3 class="mb-4 font-bold text-slate-800">📍 Contact & localisation</h3>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Région</label>
                        <input v-model="form.region" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Ville</label>
                        <input v-model="form.city" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Téléphone du bureau</label>
                        <input v-model="form.phone" type="tel" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Email du bureau</label>
                        <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                </div>
            </div>

            <!-- Cotisation par défaut -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <h3 class="mb-2 font-bold text-slate-800">💰 Cotisation par défaut</h3>
                <p class="mb-4 text-sm text-slate-500">Ces valeurs pré-remplissent le formulaire de création de campagne.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Montant (FCFA)</label>
                        <input v-model="form.default_contribution_amount" type="number" min="0" step="100" class="w-full rounded-lg border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Fréquence</label>
                        <select v-model="form.default_frequency" class="w-full rounded-lg border-slate-300 text-sm">
                            <option value="monthly">Mensuelle</option>
                            <option value="quarterly">Trimestrielle</option>
                            <option value="yearly">Annuelle</option>
                            <option value="punctual">Ponctuelle</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                    {{ form.processing ? 'Sauvegarde…' : 'Sauvegarder' }}
                </button>
            </div>
        </form>
    </WorkspaceLayout>
</template>
