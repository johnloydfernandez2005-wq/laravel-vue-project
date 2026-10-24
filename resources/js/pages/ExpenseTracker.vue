<script setup lang="ts">
import { ref, reactive, computed, watch } from 'vue';
import ExpenseItem from '@/components/ExpenseItem.vue';

interface Expense {
    id: number;
    title: string;
    category: string;
    amount: number;
}

const categories = ['Food', 'Transport', 'School', 'Bills', 'Other'];

// ref() + arrays
const expenses = ref<Expense[]>([]);
const filter = ref('All');
const budget = ref(5000);
const notice = ref('');
let nextId = 1;

// Reactive data (object)
const form = reactive({ title: '', category: 'Food', amount: '' });
const errors = reactive({ title: '', amount: '' });

// Form validation
function validate(): boolean {
    const amt = Number(form.amount);
    errors.title = form.title.trim() ? '' : 'Title is required.';
    errors.amount =
        form.amount === '' || isNaN(amt) || amt <= 0 ? 'Enter an amount greater than 0.' : '';
    return !errors.title && !errors.amount;
}

// Event methods
function addExpense() {
    if (!validate()) return;
    expenses.value.unshift({
        id: nextId++,
        title: form.title.trim(),
        category: form.category,
        amount: Number(form.amount),
    });
    form.title = '';
    form.amount = '';
}

function removeExpense(id: number) {
    expenses.value = expenses.value.filter((e) => e.id !== id);
}

function resetAll() {
    expenses.value = [];
    filter.value = 'All';
}

// Computed / reactive calculations
const filtered = computed(() =>
    filter.value === 'All'
        ? expenses.value
        : expenses.value.filter((e) => e.category === filter.value),
);

const totalSpent = computed(() => expenses.value.reduce((sum, e) => sum + e.amount, 0));
const remaining = computed(() => budget.value - totalSpent.value);
const overBudget = computed(() => remaining.value < 0);
const percentUsed = computed(() =>
    budget.value > 0 ? Math.min(100, Math.round((totalSpent.value / budget.value) * 100)) : 0,
);

// Watcher
watch(overBudget, (isOver) => {
    notice.value = isOver ? 'Warning: you are over budget!' : '';
});
</script>

<template>
    <div class="mx-auto max-w-2xl p-6">
        <h1 class="mb-4 text-2xl font-bold">Expense Tracker</h1>

        <!-- Budget input -->
        <div class="mb-4 flex items-center gap-2">
            <label class="font-medium">Budget (₱):</label>
            <input v-model.number="budget" type="number" class="w-32 rounded border p-1 text-black" />
        </div>

        <!-- 1. Data entry form -->
        <form class="mb-6 grid gap-3 rounded border p-4" @submit.prevent="addExpense">
            <div>
                <input v-model="form.title" placeholder="Expense title" class="w-full rounded border p-2 text-black" />
                <p v-if="errors.title" class="text-sm text-red-600">{{ errors.title }}</p>
            </div>
            <select v-model="form.category" class="rounded border p-2 text-black">
                <option v-for="c in categories" :key="c" :value="c">{{ c }}</option>
            </select>
            <div>
                <input v-model="form.amount" placeholder="Amount" class="w-full rounded border p-2 text-black" />
                <p v-if="errors.amount" class="text-sm text-red-600">{{ errors.amount }}</p>
            </div>
            <button type="submit" class="rounded bg-blue-600 p-2 text-white">Add Expense</button>
        </form>

        <!-- Watcher notice -->
        <p v-if="notice" class="mb-3 rounded bg-red-100 p-2 text-red-700">{{ notice }}</p>

        <!-- 7. Computed results -->
        <div class="mb-3 grid grid-cols-3 gap-2 text-center">
            <div class="rounded border p-2">Spent<br /><b>₱{{ totalSpent.toFixed(2) }}</b></div>
            <div class="rounded border p-2">
                Remaining<br />
                <b :class="overBudget ? 'text-red-600' : 'text-green-600'">₱{{ remaining.toFixed(2) }}</b>
            </div>
            <div class="rounded border p-2">Entries<br /><b>{{ expenses.length }}</b></div>
        </div>

        <!-- Dynamic style binding -->
        <div class="mb-1 h-3 w-full rounded bg-gray-200">
            <div
                class="h-3 rounded"
                :class="overBudget ? 'bg-red-500' : 'bg-green-500'"
                :style="{ width: percentUsed + '%' }"
            ></div>
        </div>
        <p class="mb-4 text-sm text-gray-500">{{ percentUsed }}% of budget used</p>

        <!-- 3. User interaction: filter + reset -->
        <div class="mb-3 flex items-center gap-2">
            <button
                v-for="c in ['All', ...categories]"
                :key="c"
                class="rounded border px-2 py-1 text-sm"
                :class="filter === c ? 'bg-blue-600 text-white' : ''"
                @click="filter = c"
            >
                {{ c }}
            </button>
            <button v-show="expenses.length > 0" class="ml-auto text-sm text-red-600 underline" @click="resetAll">
                Reset
            </button>
        </div>

        <!-- 4. Conditional rendering + 2/5. Data display & list rendering -->
        <ul v-if="filtered.length > 0">
            <ExpenseItem
                v-for="expense in filtered"
                :key="expense.id"
                :expense="expense"
                @remove="removeExpense"
            />
        </ul>
        <p v-else class="py-4 text-gray-500">No expenses to show.</p>
    </div>
</template>
