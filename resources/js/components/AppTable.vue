<template>
    <div class="rounded-lg border border-gray-200 bg-white shadow">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="border-b border-gray-200 bg-gray-50">
                    <tr>
                        <th
                            v-for="col in columns"
                            :key="col.key"
                            class="px-6 py-3 text-left text-sm font-semibold text-gray-900"
                        >
                            <button
                                v-if="col.sortable"
                                @click="toggleSort(col.key)"
                                class="flex items-center gap-1 hover:text-blue-600"
                            >
                                {{ col.label }}
                                <span
                                    v-if="sortField === col.key"
                                    class="text-xs"
                                >
                                    {{ sortOrder === 'asc' ? '↑' : '↓' }}
                                </span>
                            </button>
                            <span v-else>{{ col.label }}</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <tr v-if="loading" class="hover:bg-gray-50">
                        <td
                            :colspan="columns.length"
                            class="px-6 py-4 text-center"
                        >
                            Loading...
                        </td>
                    </tr>
                    <tr v-else-if="data.length === 0" class="hover:bg-gray-50">
                        <td
                            :colspan="columns.length"
                            class="px-6 py-4 text-center text-gray-500"
                        >
                            No data available
                        </td>
                    </tr>
                    <tr
                        v-for="(row, idx) in sortedData"
                        :key="idx"
                        class="hover:bg-gray-50"
                    >
                        <td
                            v-for="col in columns"
                            :key="col.key"
                            class="px-6 py-4 text-sm"
                        >
                            <slot :name="col.key" :row="row">
                                {{ row[col.key] }}
                            </slot>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue';

interface Column {
    key: string;
    label: string;
    sortable?: boolean;
}

interface Props {
    columns: Column[];
    data: Record<string, any>[];
    loading?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    loading: false,
});

const sortField = ref('');
const sortOrder = ref<'asc' | 'desc'>('asc');

const toggleSort = (key: string) => {
    if (sortField.value === key) {
        sortOrder.value = sortOrder.value === 'asc' ? 'desc' : 'asc';
    } else {
        sortField.value = key;
        sortOrder.value = 'asc';
    }
};

const sortedData = computed(() => {
    if (!sortField.value) return props.data;

    const sorted = [...props.data].sort((a, b) => {
        const aVal = a[sortField.value];
        const bVal = b[sortField.value];

        if (aVal < bVal) return sortOrder.value === 'asc' ? -1 : 1;
        if (aVal > bVal) return sortOrder.value === 'asc' ? 1 : -1;
        return 0;
    });

    return sorted;
});
</script>
