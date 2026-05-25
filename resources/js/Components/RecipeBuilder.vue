<script setup lang="ts">
import { computed } from 'vue';

interface Ingredient {
    id: number; name: string; avg_cost: string;
    unit: { id: number; code: string; name: string };
}
interface Line {
    ingredient_id: number | null;
    qty: string;
    notes: string;
}

const props = defineProps<{
    modelValue: Line[];
    ingredients: Ingredient[];
    /** Prix de vente du plat — pour calculer la marge en bas */
    sellingPrice?: number;
    errors?: Record<string, string>;
}>();

const emit = defineEmits<{ (e: 'update:modelValue', v: Line[]): void }>();

const lines = computed({
    get: () => props.modelValue,
    set: v => emit('update:modelValue', v),
});

const addLine = () => {
    lines.value = [...lines.value, { ingredient_id: null, qty: '', notes: '' }];
};

const removeLine = (idx: number) => {
    lines.value = lines.value.filter((_, i) => i !== idx);
};

const findIngredient = (id: number | null) => props.ingredients.find(i => i.id === id);

const lineCost = (l: Line): number => {
    const ing = findIngredient(l.ingredient_id);
    if (!ing || !l.qty) return 0;
    return Number(l.qty) * Number(ing.avg_cost);
};

const totalCost = computed(() => lines.value.reduce((sum, l) => sum + lineCost(l), 0));
const margin    = computed(() => (props.sellingPrice ?? 0) - totalCost.value);
const marginPct = computed(() => {
    const p = props.sellingPrice ?? 0;
    return p > 0 ? Math.round((margin.value / p) * 100) : 0;
});

const money = (v: number) => Number(v).toLocaleString('fr-FR', { maximumFractionDigits: 0 }) + ' XOF';
</script>

<template>
    <div class="space-y-3">
        <div v-if="lines.length === 0" class="rounded-md border border-dashed border-slate-300 p-6 text-center text-sm text-slate-500">
            Aucun ingrédient dans la recette.
            <button type="button" @click="addLine" class="text-orange-600 hover:underline">Ajouter le premier</button>
        </div>

        <div v-for="(line, idx) in lines" :key="idx"
            class="grid grid-cols-12 items-start gap-2 rounded-md border border-slate-200 bg-slate-50 p-3">
            <!-- Ingrédient -->
            <div class="col-span-12 md:col-span-5">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Ingrédient</label>
                <select v-model.number="line.ingredient_id"
                    class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500">
                    <option :value="null" disabled>— Choisir —</option>
                    <option v-for="i in ingredients" :key="i.id" :value="i.id">
                        {{ i.name }} ({{ i.unit.code }})
                    </option>
                </select>
                <p v-if="errors?.[`recipe.${idx}.ingredient_id`]" class="mt-1 text-xs text-red-600">
                    {{ errors[`recipe.${idx}.ingredient_id`] }}
                </p>
            </div>

            <!-- Quantité -->
            <div class="col-span-6 md:col-span-2">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Quantité</label>
                <div class="mt-1 flex">
                    <input type="number" step="0.001" min="0.001" v-model="line.qty"
                        class="block w-full rounded-l-md border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500" />
                    <span class="inline-flex items-center rounded-r-md border border-l-0 border-slate-300 bg-slate-100 px-2 text-xs text-slate-600">
                        {{ findIngredient(line.ingredient_id)?.unit.code ?? '—' }}
                    </span>
                </div>
                <p v-if="errors?.[`recipe.${idx}.qty`]" class="mt-1 text-xs text-red-600">
                    {{ errors[`recipe.${idx}.qty`] }}
                </p>
            </div>

            <!-- Notes -->
            <div class="col-span-12 md:col-span-3">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Notes</label>
                <input type="text" v-model="line.notes" maxlength="200"
                    class="mt-1 block w-full rounded-md border-slate-300 text-sm shadow-sm focus:border-orange-500 focus:ring-orange-500"
                    placeholder="Ex : cuit, haché…" />
            </div>

            <!-- Coût + suppression -->
            <div class="col-span-6 md:col-span-2 flex items-end justify-between gap-2">
                <div class="flex-1">
                    <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">Coût</label>
                    <div class="mt-1 rounded-md bg-white px-2 py-2 text-sm font-semibold text-slate-700 tabular-nums">
                        {{ money(lineCost(line)) }}
                    </div>
                </div>
                <button type="button" @click="removeLine(idx)"
                    class="mb-0.5 rounded-md p-2 text-red-600 hover:bg-red-50" title="Supprimer cette ligne">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        </div>

        <button v-if="lines.length > 0" type="button" @click="addLine"
            class="rounded-md border border-dashed border-slate-300 px-4 py-2 text-sm text-slate-600 hover:border-orange-500 hover:text-orange-700">
            + Ajouter un ingrédient
        </button>

        <!-- Totaux -->
        <div v-if="lines.length > 0" class="rounded-md border border-orange-200 bg-orange-50 p-4">
            <div class="grid grid-cols-3 gap-4 text-sm">
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-orange-700">Coût matière</div>
                    <div class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ money(totalCost) }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-orange-700">Prix de vente</div>
                    <div class="mt-1 text-lg font-bold text-slate-900 tabular-nums">{{ money(sellingPrice ?? 0) }}</div>
                </div>
                <div>
                    <div class="text-[10px] font-bold uppercase tracking-wider text-orange-700">Marge brute</div>
                    <div class="mt-1 text-lg font-bold tabular-nums" :class="margin >= 0 ? 'text-green-700' : 'text-red-700'">
                        {{ money(margin) }} <span class="text-xs">({{ marginPct }}%)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
