<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MemberLayout from '@/Layouts/MemberLayout.vue';

const props = defineProps<{
    member: {
        id: number;
        name: string;
        phone: string;
        membership_number: string | null;
        membership_status: 'active' | 'late' | 'suspended';
        avatar_url: string;
    };
    association: { id: number; name: string; logo_url: string | null; primary_color: string } | null;
    qrPayload: string;
}>();

// QR Code via API publique (180x180, marge 1, dark gris foncé sur blanc)
const qrUrl = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&margin=2&color=0F172A&data=${encodeURIComponent(props.qrPayload)}`;

const statusMap: Record<string, { label: string; color: string }> = {
    active:    { label: 'À jour',     color: 'bg-emerald-100 text-emerald-800 border-emerald-200' },
    late:      { label: 'En retard',  color: 'bg-amber-100 text-amber-800 border-amber-200' },
    suspended: { label: 'Suspendu',   color: 'bg-red-100 text-red-800 border-red-200' },
};
</script>

<template>
    <Head title="Mon espace — OUKALAI" />
    <MemberLayout>
        <!-- Carte de membre digitale -->
        <div class="overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 text-white shadow-xl">
            <div class="flex items-center gap-4">
                <img :src="member.avatar_url" :alt="member.name" class="h-16 w-16 rounded-full border-2 border-white/30 object-cover" />
                <div class="flex-1">
                    <div class="text-lg font-bold">{{ member.name }}</div>
                    <div class="font-mono text-xs text-white/60">N° {{ member.membership_number || '—' }}</div>
                </div>
            </div>
            <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-4">
                <div class="text-xs uppercase tracking-wider text-white/50">Statut</div>
                <span :class="['rounded-full border px-3 py-1 text-xs font-bold', statusMap[member.membership_status].color]">
                    {{ statusMap[member.membership_status].label }}
                </span>
            </div>
            <div v-if="association" class="mt-4 flex items-center gap-2 border-t border-white/10 pt-4 text-xs text-white/70">
                <span>🏛️</span>
                <span>{{ association.name }}</span>
            </div>
        </div>

        <!-- QR Code carte digitale -->
        <div class="mt-6 rounded-2xl border bg-white p-5 text-center shadow-sm">
            <div class="mb-3 text-xs uppercase tracking-wider text-slate-500">📱 Carte digitale</div>
            <div class="mx-auto inline-block rounded-xl border-2 border-slate-100 bg-white p-3">
                <img :src="qrUrl" alt="QR Code carte membre" width="200" height="200" class="block" />
            </div>
            <p class="mt-3 text-xs text-slate-500">
                Présentez ce code à un administrateur pour prouver votre appartenance à l'association.
            </p>
            <p class="mt-2 font-mono text-[10px] text-slate-400">{{ qrPayload }}</p>
        </div>

        <!-- Phase 0 placeholder -->
        <div class="mt-6 rounded-2xl border border-orange-200 bg-orange-50 p-5">
            <h2 class="mb-2 flex items-center gap-2 text-sm font-bold text-orange-900">🚧 Bienvenue sur OUKALAI</h2>
            <p class="text-sm text-orange-800">
                Votre compte est actif. Les fonctionnalités <strong>cotisations</strong>, <strong>vote</strong> et <strong>documents</strong> arriveront prochainement.
            </p>
        </div>
    </MemberLayout>
</template>
