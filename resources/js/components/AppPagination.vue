<template>
    <div class="space-y-4">
        <!-- Pagination Info -->
        <div class="flex items-center justify-between text-sm text-gray-600">
            <span>
                Showing
                <span class="font-semibold">{{ startItem }}</span>
                to
                <span class="font-semibold">{{ endItem }}</span>
                of
                <span class="font-semibold">{{ totalItems }}</span>
                items
            </span>
        </div>

        <!-- Pagination Controls -->
        <div class="flex items-center justify-center gap-2">
            <button
                @click="goToPage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="rounded-lg border border-gray-300 px-3 py-2 hover:bg-gray-50 disabled:opacity-50"
            >
                ← Previous
            </button>

            <div class="flex gap-1">
                <button
                    v-for="page in visiblePages"
                    :key="page"
                    @click="goToPage(page)"
                    :class="[
                        'rounded-lg px-3 py-2 font-medium',
                        page === currentPage
                            ? 'bg-blue-600 text-white'
                            : 'border border-gray-300 hover:bg-gray-50',
                    ]"
                >
                    {{ page }}
                </button>
            </div>

            <button
                @click="goToPage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="rounded-lg border border-gray-300 px-3 py-2 hover:bg-gray-50 disabled:opacity-50"
            >
                Next →
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    currentPage: number;
    totalPages: number;
    itemsPerPage?: number;
    totalItems?: number;
}

const props = withDefaults(defineProps<Props>(), {
    itemsPerPage: 15,
    totalItems: 0,
});

const emit = defineEmits<{
    pageChange: [page: number];
}>();

const visiblePages = computed(() => {
    const delta = 2;
    const left = Math.max(1, props.currentPage - delta);
    const right = Math.min(props.totalPages, props.currentPage + delta);

    const pages = [];
    if (left > 1) {
        pages.push(1);
        if (left > 2) pages.push('...');
    }

    for (let i = left; i <= right; i++) {
        pages.push(i);
    }

    if (right < props.totalPages) {
        if (right < props.totalPages - 1) pages.push('...');
        pages.push(props.totalPages);
    }

    return pages as (number | string)[];
});

const startItem = computed(
    () => (props.currentPage - 1) * props.itemsPerPage + 1,
);
const endItem = computed(() =>
    Math.min(props.currentPage * props.itemsPerPage, props.totalItems || 0),
);

const goToPage = (page: number | string) => {
    if (typeof page === 'number') {
        emit('pageChange', page);
    }
};
</script>
