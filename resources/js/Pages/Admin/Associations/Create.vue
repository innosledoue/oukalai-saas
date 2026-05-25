<script setup lang="ts">
import { Head, useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    name: '', type: 'mudev', region: '', city: '',
    phone: '', email: '', primary_color: '#F97316', subscription_plan: 'free',
    admin_first_name: '', admin_last_name: '',
    admin_phone: '', admin_email: '',
    admin_password: '', admin_password_confirmation: '',
});

const submit = () => form.post(route('admin.associations.store'));
</script>

<template>
    <Head title="Créer une association — OUKALAI" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nouvelle association</h2>
        </template>

        <div class="py-6">
            <form @submit.prevent="submit" class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
                <!-- Bloc Association -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-bold text-slate-800">🏛️ Identité de l'association</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-sm font-semibold">Nom *</label>
                            <input v-model="form.name" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Ex: MUDEV de Kongo" required />
                            <div v-if="form.errors.name" class="mt-1 text-xs text-red-600">{{ form.errors.name }}</div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Type *</label>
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
                            <input v-model="form.region" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Ex: Gôh" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Ville</label>
                            <input v-model="form.city" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Ex: Gagnoa" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Téléphone bureau</label>
                            <input v-model="form.phone" type="tel" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Email bureau</label>
                            <input v-model="form.email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Couleur principale</label>
                            <input v-model="form.primary_color" type="color" class="h-10 w-full rounded-lg border-slate-300" />
                        </div>
                    </div>
                </div>

                <!-- Bloc Admin -->
                <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-base font-bold text-slate-800">👤 Premier administrateur (Président / Trésorier)</h3>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Prénom *</label>
                            <input v-model="form.admin_first_name" class="w-full rounded-lg border-slate-300 text-sm" required />
                            <div v-if="form.errors.admin_first_name" class="mt-1 text-xs text-red-600">{{ form.errors.admin_first_name }}</div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Nom *</label>
                            <input v-model="form.admin_last_name" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Téléphone *</label>
                            <input v-model="form.admin_phone" type="tel" placeholder="07XXXXXXXX" class="w-full rounded-lg border-slate-300 text-sm" required />
                            <div v-if="form.errors.admin_phone" class="mt-1 text-xs text-red-600">{{ form.errors.admin_phone }}</div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Email</label>
                            <input v-model="form.admin_email" type="email" class="w-full rounded-lg border-slate-300 text-sm" />
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Mot de passe *</label>
                            <input v-model="form.admin_password" type="password" minlength="8" class="w-full rounded-lg border-slate-300 text-sm" required />
                            <div v-if="form.errors.admin_password" class="mt-1 text-xs text-red-600">{{ form.errors.admin_password }}</div>
                        </div>
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Confirmer *</label>
                            <input v-model="form.admin_password_confirmation" type="password" minlength="8" class="w-full rounded-lg border-slate-300 text-sm" required />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <Link :href="route('admin.associations.index')" class="text-sm text-slate-600 hover:underline">← Annuler</Link>
                    <button :disabled="form.processing" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                        {{ form.processing ? 'Création…' : 'Créer l\'association' }}
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>
