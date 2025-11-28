<template>
    <div class="mb-6 border-b border-gray-200 pb-6">
        <div
            class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-center"
        >
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ title }}</h1>
                <p v-if="description" class="mt-1 text-gray-600">
                    {{ description }}
                </p>

                <!-- Breadcrumbs -->
                <nav
                    v-if="breadcrumbs && breadcrumbs.length > 0"
                    class="mt-3 flex items-center gap-2"
                >
                    <ol class="flex items-center gap-2">
                        <li
                            v-for="(item, idx) in breadcrumbs"
                            :key="idx"
                            class="flex items-center"
                        >
                            <span v-if="idx > 0" class="mr-2 text-gray-400"
                                >/</span
                            >
                            <Link
                                v-if="item.href"
                                :href="item.href"
                                class="text-blue-600 hover:text-blue-700"
                            >
                                {{ item.label }}
                            </Link>
                            <span v-else class="text-gray-600">{{
                                item.label
                            }}</span>
                        </li>
                    </ol>
                </nav>
            </div>

            <!-- Actions Slot -->
            <div class="flex gap-2">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface BreadcrumbItem {
    label: string;
    href?: string;
}

defineProps<{
    title: string;
    description?: string;
    breadcrumbs?: BreadcrumbItem[];
}>();
</script>
