<script setup lang="ts">
import { ref } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';

const page = usePage<any>();
const user = page.props.auth?.user;
const sidebarOpen = ref(false);

const nav = [
    { name: 'Tableau de bord', icon: '🏠', href: route('workspace.dashboard'),       active: () => route().current('workspace.dashboard') },
    { name: 'Membres',         icon: '👥', href: route('workspace.members.index'),   active: () => route().current('workspace.members.*') },
    { name: 'Commissions',     icon: '🧩', href: route('workspace.commissions.index'), active: () => route().current('workspace.commissions.*') },
    { name: 'Campagnes',       icon: '💰', href: route('workspace.campaigns.index'), active: () => route().current('workspace.campaigns.*') },
    { name: 'Finances',        icon: '📊', href: '#', disabled: true },
    { name: 'Communication',   icon: '📢', href: '#', disabled: true },
    { name: 'Votes',           icon: '🗳️', href: '#', disabled: true },
    { name: 'Documents',       icon: '📁', href: '#', disabled: true },
    { name: 'Paramètres',      icon: '⚙️', href: route('workspace.settings.index'), active: () => route().current('workspace.settings.*') },
];

const logout = () => router.post(route('logout'));
</script>

<template>
    <div class="min-h-screen bg-slate-100">
        <!-- Overlay mobile -->
        <div v-if="sidebarOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden" @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <aside :class="['fixed inset-y-0 left-0 z-50 w-64 transform bg-gradient-to-b from-slate-900 to-slate-800 text-white transition-transform lg:translate-x-0', sidebarOpen ? 'translate-x-0' : '-translate-x-full']">
            <div class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-500 text-lg">📚</div>
                <div>
                    <div class="text-base font-bold">OUKALAI</div>
                    <div class="text-xs text-white/50">Bureau Association</div>
                </div>
            </div>
            <div class="border-b border-white/10 px-5 py-4">
                <div class="text-sm font-semibold">{{ user?.name }}</div>
                <div class="text-xs text-white/50">{{ user?.email || user?.phone }}</div>
            </div>
            <nav class="flex-1 px-2 py-3">
                <template v-for="item in nav" :key="item.name">
                    <Link v-if="!item.disabled"
                          :href="item.href"
                          :class="['flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition hover:bg-white/10', item.active && item.active() ? 'bg-orange-500/20 text-orange-400 border-l-2 border-orange-400' : 'text-white/70']">
                        <span>{{ item.icon }}</span>
                        <span>{{ item.name }}</span>
                    </Link>
                    <span v-else class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-white/30 cursor-not-allowed">
                        <span>{{ item.icon }}</span>
                        <span>{{ item.name }}</span>
                        <span class="ml-auto rounded-full bg-white/10 px-2 py-0.5 text-[10px]">P1+</span>
                    </span>
                </template>
            </nav>
            <div class="border-t border-white/10 p-3">
                <button @click="logout" class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm text-white/60 hover:bg-red-500/20 hover:text-red-300">
                    🚪 Déconnexion
                </button>
            </div>
        </aside>

        <!-- Main -->
        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 flex h-14 items-center gap-3 border-b bg-white px-4 shadow-sm">
                <button class="rounded p-2 hover:bg-slate-100 lg:hidden" @click="sidebarOpen = !sidebarOpen">☰</button>
                <h1 class="flex-1 truncate text-base font-semibold text-slate-800"><slot name="title">Tableau de bord</slot></h1>
                <slot name="actions" />
            </header>
            <main class="p-4 sm:p-6">
                <div v-if="page.props.flash?.success" class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    ✔ {{ page.props.flash.success }}
                </div>
                <div v-if="page.props.flash?.error" class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    ⚠ {{ page.props.flash.error }}
                </div>
                <slot />
            </main>
        </div>
    </div>
</template>
