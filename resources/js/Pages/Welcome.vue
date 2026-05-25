<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
    laravelVersion?: string;
    phpVersion?: string;
}>();
</script>

<template>
    <Head title="OUKALAI — Gestion d'associations en Côte d'Ivoire" />

    <div class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-orange-900 text-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-orange-500 text-lg">📚</div>
                <span class="text-xl font-bold">OUKALAI</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <Link v-if="canLogin" :href="route('login')" class="rounded-lg border border-white/20 px-4 py-2 hover:bg-white/10">Bureau</Link>
                <Link :href="route('member.login')" class="rounded-lg bg-orange-500 px-4 py-2 font-semibold hover:bg-orange-600">Membre</Link>
            </div>
        </nav>

        <section class="mx-auto max-w-4xl px-6 py-20 text-center">
            <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-1.5 text-xs font-semibold">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                Plateforme Made in Côte d'Ivoire 🇨🇮
            </div>
            <h1 class="text-4xl font-extrabold leading-tight sm:text-6xl">
                Gérez votre association.<br>
                <span class="bg-gradient-to-r from-orange-400 to-amber-300 bg-clip-text text-transparent">Sans cash. Sans papier.</span>
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-lg text-white/70">
                OUKALAI digitalise les cotisations, la communication et les votes de votre MUDEV, club ou association.
                Mobile Money intégré. Tableau de bord temps réel. 100% transparent.
            </p>
            <div class="mt-10 flex flex-wrap justify-center gap-4">
                <Link :href="route('login')" class="rounded-xl bg-orange-500 px-7 py-3.5 font-bold shadow-lg shadow-orange-500/40 hover:bg-orange-600">
                    🚀 Espace bureau
                </Link>
                <Link :href="route('member.login')" class="rounded-xl border border-white/30 bg-white/5 px-7 py-3.5 font-semibold backdrop-blur hover:bg-white/10">
                    📱 Je suis membre
                </Link>
            </div>
        </section>

        <section class="mx-auto grid max-w-5xl gap-4 px-6 pb-16 sm:grid-cols-3">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-3 text-3xl">💳</div>
                <h3 class="mb-1 font-bold">Mobile Money intégré</h3>
                <p class="text-sm text-white/60">Wave, Orange Money, MTN Moov. Paiement en 30 secondes.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-3 text-3xl">📊</div>
                <h3 class="mb-1 font-bold">100% transparent</h3>
                <p class="text-sm text-white/60">Chaque membre voit l'état financier en temps réel.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur">
                <div class="mb-3 text-3xl">🗳️</div>
                <h3 class="mb-1 font-bold">Vote sécurisé à distance</h3>
                <p class="text-sm text-white/60">Organisez vos AG en ligne. Anti-double-vote garanti.</p>
            </div>
        </section>

        <footer class="border-t border-white/10 px-6 py-6 text-center text-xs text-white/40">
            © 2026 OUKALAI · Laravel {{ laravelVersion }} · PHP {{ phpVersion }}
        </footer>
    </div>
</template>
