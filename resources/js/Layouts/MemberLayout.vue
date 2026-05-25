<script setup lang="ts">
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage<any>();
const user = page.props.auth?.user;

const tabs = [
    { name: 'Accueil',    icon: '🏠', href: route('member.dashboard'), active: () => route().current('member.dashboard') },
    { name: 'Cotisations', icon: '💳', href: '#', disabled: true },
    { name: 'Vote',        icon: '🗳️', href: '#', disabled: true },
    { name: 'Profil',      icon: '👤', href: '#', disabled: true },
];

const logout = () => router.post(route('member.logout'));
</script>

<template>
    <div class="min-h-screen bg-slate-100 pb-20">
        <!-- Topbar mobile-first -->
        <header class="sticky top-0 z-30 flex items-center justify-between border-b bg-white px-4 py-3 shadow-sm">
            <div class="flex items-center gap-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-orange-500 text-sm text-white">📚</div>
                <div>
                    <div class="text-sm font-bold text-slate-800">OUKALAI</div>
                    <div class="text-[10px] text-slate-500">{{ page.props.auth?.user?.association?.name || 'Membre' }}</div>
                </div>
            </div>
            <button @click="logout" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100">🚪</button>
        </header>

        <!-- Flash -->
        <div v-if="page.props.flash?.success" class="mx-4 mt-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            ✔ {{ page.props.flash.success }}
        </div>
        <div v-if="page.props.flash?.info" class="mx-4 mt-3 rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
            ℹ {{ page.props.flash.info }}
        </div>

        <!-- Contenu -->
        <main class="px-4 py-4">
            <slot />
        </main>

        <!-- Bottom tab bar (PWA style) -->
        <nav class="fixed bottom-0 left-0 right-0 z-40 flex border-t bg-white shadow-[0_-2px_8px_rgba(0,0,0,0.04)]">
            <template v-for="tab in tabs" :key="tab.name">
                <Link v-if="!tab.disabled"
                      :href="tab.href"
                      :class="['flex flex-1 flex-col items-center justify-center py-2.5 text-xs', tab.active && tab.active() ? 'text-orange-600' : 'text-slate-400']">
                    <span class="text-lg">{{ tab.icon }}</span>
                    <span class="mt-0.5">{{ tab.name }}</span>
                </Link>
                <span v-else class="flex flex-1 flex-col items-center justify-center py-2.5 text-xs text-slate-300">
                    <span class="text-lg opacity-50">{{ tab.icon }}</span>
                    <span class="mt-0.5">{{ tab.name }}</span>
                </span>
            </template>
        </nav>
    </div>
</template>
