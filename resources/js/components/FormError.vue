<template>
    <div v-if="errors && Object.keys(errors).length > 0" class="mb-4">
        <div v-for="(fieldErrors, field) in errors" :key="field" class="mb-3">
            <p
                v-for="(error, index) in fieldErrors"
                :key="index"
                class="flex items-start gap-2 text-sm text-red-600"
            >
                <span class="mt-0.5 text-red-500">•</span>
                <span>{{ error }}</span>
            </p>
        </div>
    </div>
</template>

<script setup lang="ts">
interface Props {
    errors?: Record<string, string[]> | null;
}

defineProps<Props>();
</script>
