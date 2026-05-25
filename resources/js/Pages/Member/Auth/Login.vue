<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({ phone: '' });
const submit = () => form.post(route('member.otp.send'));
</script>

<template>
    <Head title="Connexion membre — OUKALAI" />
    <div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 px-4 py-10 text-white">
        <div class="mx-auto max-w-md">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-500 text-2xl shadow-lg shadow-orange-500/40">📚</div>
                <h1 class="text-2xl font-extrabold">OUKALAI</h1>
                <p class="mt-1 text-sm text-white/60">Connectez-vous avec votre numéro</p>
            </div>

            <form @submit.prevent="submit" class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <label class="mb-2 block text-sm font-semibold">Numéro de téléphone</label>
                <input
                    v-model="form.phone"
                    type="tel"
                    inputmode="tel"
                    placeholder="07 XX XX XX XX"
                    class="w-full rounded-xl border border-white/20 bg-white/10 px-4 py-3.5 text-base text-white placeholder-white/40 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-400/30"
                    required
                />
                <p class="mt-2 text-xs text-white/40">Vous recevrez un code à 6 chiffres par SMS.</p>
                <div v-if="form.errors.phone" class="mt-2 text-sm text-red-300">{{ form.errors.phone }}</div>

                <button
                    type="submit"
                    :disabled="form.processing"
                    class="mt-5 w-full rounded-xl bg-orange-500 px-4 py-3.5 text-base font-bold transition hover:bg-orange-600 disabled:opacity-50"
                >
                    {{ form.processing ? 'Envoi…' : 'Recevoir le code' }}
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-white/40">
                Vous êtes membre du bureau ?
                <a :href="route('login')" class="text-orange-400 underline">Connexion bureau</a>
            </p>
        </div>
    </div>
</template>
