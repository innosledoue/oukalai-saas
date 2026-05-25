<script setup lang="ts">
import { Head, useForm, usePage } from '@inertiajs/vue3';

const props = defineProps<{ phone?: string }>();
const page = usePage<any>();

const form = useForm({
    phone: props.phone ?? '',
    code: '',
});

const submit = () => form.post(route('member.otp.verify'));
</script>

<template>
    <Head title="Code OTP — OUKALAI" />
    <div class="min-h-screen bg-gradient-to-b from-slate-900 to-slate-800 px-4 py-10 text-white">
        <div class="mx-auto max-w-md">
            <div class="mb-8 text-center">
                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-500 text-2xl">🔐</div>
                <h1 class="text-2xl font-extrabold">Vérification</h1>
                <p class="mt-1 text-sm text-white/60">
                    Code envoyé au <span class="font-mono text-orange-300">{{ form.phone }}</span>
                </p>
            </div>

            <div v-if="page.props.flash?.success" class="mb-4 rounded-lg border border-emerald-400/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                ✔ {{ page.props.flash.success }}
            </div>
            <div v-if="page.props.flash?.info" class="mb-4 rounded-lg border border-blue-400/30 bg-blue-500/10 px-4 py-3 text-sm text-blue-200">
                ℹ {{ page.props.flash.info }}
            </div>

            <form @submit.prevent="submit" class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <label class="mb-2 block text-sm font-semibold">Code à 6 chiffres</label>
                <input
                    v-model="form.code"
                    type="text"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    maxlength="6"
                    placeholder="● ● ● ● ● ●"
                    autofocus
                    class="w-full rounded-xl border border-white/20 bg-white/10 px-4 py-4 text-center font-mono text-3xl tracking-[0.5em] text-white placeholder-white/30 focus:border-orange-400 focus:outline-none focus:ring-2 focus:ring-orange-400/30"
                    required
                />
                <div v-if="form.errors.code" class="mt-2 text-sm text-red-300">{{ form.errors.code }}</div>

                <button
                    type="submit"
                    :disabled="form.processing || form.code.length !== 6"
                    class="mt-5 w-full rounded-xl bg-orange-500 px-4 py-3.5 text-base font-bold hover:bg-orange-600 disabled:opacity-50"
                >
                    {{ form.processing ? 'Vérification…' : 'Se connecter' }}
                </button>

                <a :href="route('member.login')" class="mt-4 block text-center text-xs text-white/50 underline hover:text-white">
                    Changer de numéro
                </a>
            </form>
        </div>
    </div>
</template>
