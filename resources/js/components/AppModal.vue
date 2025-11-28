<template>
    <Teleport to="body">
        <Transition name="modal">
            <div
                v-if="isOpen"
                class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black"
            >
                <div
                    class="relative w-full max-w-md rounded-lg bg-white shadow-lg"
                >
                    <!-- Close button -->
                    <button
                        @click="$emit('close')"
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-600"
                    >
                        <XMarkIcon class="h-6 w-6" />
                    </button>

                    <!-- Content -->
                    <div class="p-6">
                        <h2
                            v-if="title"
                            class="mb-4 text-xl font-bold text-gray-900"
                        >
                            {{ title }}
                        </h2>

                        <div class="mb-6 text-gray-700">
                            <slot />
                        </div>

                        <!-- Buttons -->
                        <div class="flex gap-3">
                            <button
                                @click="$emit('close')"
                                class="flex-1 rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 hover:bg-gray-50"
                            >
                                {{ cancelLabel }}
                            </button>
                            <button
                                @click="$emit('confirm')"
                                :class="[
                                    'flex-1 rounded-lg px-4 py-2 font-medium text-white',
                                    dangerMode
                                        ? 'bg-red-600 hover:bg-red-700'
                                        : 'bg-blue-600 hover:bg-blue-700',
                                ]"
                            >
                                {{ confirmLabel }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>

<script setup lang="ts">
import { XMarkIcon } from '@heroicons/vue/24/outline';

defineProps<{
    isOpen: boolean;
    title?: string;
    confirmLabel?: string;
    cancelLabel?: string;
    dangerMode?: boolean;
}>();

defineEmits<{
    confirm: [];
    close: [];
}>();
</script>

<style scoped>
.modal-enter-active,
.modal-leave-active {
    transition: opacity 0.3s ease;
}

.modal-enter-from,
.modal-leave-to {
    opacity: 0;
}
</style>
