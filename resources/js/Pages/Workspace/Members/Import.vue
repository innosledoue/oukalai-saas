<script setup lang="ts">
import { Head, useForm, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import WorkspaceLayout from '@/Layouts/WorkspaceLayout.vue';

const page = usePage<any>();
const importErrors = computed<Array<{ row: number; reason: string }>>(() => page.props.flash?.import_errors ?? []);

const form = useForm({ file: null as File | null });

const onFileChange = (e: Event) => {
    form.file = (e.target as HTMLInputElement).files?.[0] ?? null;
};

const submit = () => form.post(route('workspace.members.import'), { forceFormData: true });
</script>

<template>
    <Head title="Importer des membres" />
    <WorkspaceLayout>
        <template #title>Importer des membres</template>

        <div class="mx-auto max-w-2xl space-y-5">
            <!-- Étapes -->
            <div class="rounded-xl border bg-white p-6 shadow-sm">
                <h3 class="mb-4 font-bold text-slate-800">📥 Import en 3 étapes</h3>
                <ol class="space-y-3 text-sm text-slate-700">
                    <li><strong>1.</strong> Téléchargez le template CSV pour voir les colonnes attendues</li>
                    <li><strong>2.</strong> Remplissez-le avec vos membres (Excel ou n'importe quel tableur)</li>
                    <li><strong>3.</strong> Uploadez le fichier rempli ci-dessous (.xlsx, .xls ou .csv)</li>
                </ol>
                <a :href="route('workspace.members.import.template')" class="mt-4 inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-slate-50 px-4 py-2 text-sm font-semibold hover:bg-slate-100">
                    📄 Télécharger le template CSV
                </a>
            </div>

            <!-- Form upload -->
            <form @submit.prevent="submit" class="rounded-xl border bg-white p-6 shadow-sm">
                <label class="mb-2 block text-sm font-semibold">Fichier à importer</label>
                <input type="file" accept=".xlsx,.xls,.csv" @change="onFileChange" required class="block w-full text-sm" />
                <p v-if="form.errors.file" class="mt-2 text-xs text-red-600">{{ form.errors.file }}</p>
                <p class="mt-2 text-xs text-slate-400">Max 5 Mo. Formats acceptés : XLSX, XLS, CSV.</p>

                <div class="mt-5 flex items-center justify-between">
                    <Link :href="route('workspace.members.index')" class="text-sm text-slate-600 hover:underline">← Retour</Link>
                    <button :disabled="form.processing || !form.file" class="rounded-lg bg-orange-500 px-6 py-2.5 text-sm font-bold text-white shadow hover:bg-orange-600 disabled:opacity-50">
                        {{ form.processing ? 'Import en cours…' : 'Importer' }}
                    </button>
                </div>
            </form>

            <!-- Erreurs détaillées de la dernière session -->
            <div v-if="importErrors.length > 0" class="rounded-xl border border-amber-200 bg-amber-50 p-6">
                <h3 class="mb-3 font-bold text-amber-900">⚠ Détail des erreurs ({{ importErrors.length }})</h3>
                <div class="max-h-80 space-y-1 overflow-y-auto text-sm">
                    <div v-for="(err, i) in importErrors" :key="i" class="rounded bg-white px-3 py-1.5">
                        <span class="font-mono text-xs text-amber-700">Ligne {{ err.row }}</span> : {{ err.reason }}
                    </div>
                </div>
            </div>

            <!-- Format attendu -->
            <div class="rounded-xl border bg-slate-50 p-4 text-xs text-slate-600">
                <p class="mb-2 font-semibold text-slate-700">📋 Colonnes attendues (ordre libre, en-tête requise)</p>
                <ul class="ml-4 list-disc space-y-1">
                    <li><code>prenom</code>, <code>nom</code>, <code>telephone</code> : <strong>requis</strong></li>
                    <li><code>email</code>, <code>commission</code> : optionnels</li>
                    <li><code>statut</code> : active / late / suspended (défaut : active)</li>
                    <li><code>role</code> : member / moderator (défaut : member)</li>
                </ul>
            </div>
        </div>
    </WorkspaceLayout>
</template>
