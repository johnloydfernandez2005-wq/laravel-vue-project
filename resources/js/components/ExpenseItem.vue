<script setup lang="ts">
import { computed } from 'vue';

interface Expense {
    id: number;
    title: string;
    category: string;
    amount: number;
}

const props = defineProps<{ expense: Expense }>();
const emit = defineEmits<{ (e: 'remove', id: number): void }>();

const isExpensive = computed(() => props.expense.amount >= 1000);
</script>

<template>
    <li
        class="mb-2 flex items-center justify-between rounded border p-3 "
        :class="isExpensive ? 'border-red-400 bg-red-50 text-black' : 'border-gray-300 text-white'"
    >
        <div>
            <p class="font-semibold ">{{ expense.title }}</p>
            <p class="text-sm text-gray-500 ">{{ expense.category }}</p>
        </div>
        <div class="flex items-center gap-4">
            <span
                class="font-bold "
                :style="{ color: isExpensive ? '#dc2626' : '#16a34a' }"
            >
                ₱{{ expense.amount.toFixed(2) }}
            </span>
            <button class="text-red-600 underline" @click="emit('remove', expense.id)">
                Remove
            </button>
        </div>
    </li>
</template>
