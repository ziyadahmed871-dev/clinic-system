<template>
    <Teleport to="body">
        <div class="fixed right-4 bottom-4 z-50 space-y-2">
            <Transition
                v-for="toast in toasts"
                :key="toast.id"
                name="toast"
                @enter="onEnter"
                @leave="onLeave"
            >
                <div
                    :class="[
                        'rounded-lg px-4 py-3 text-white shadow-lg',
                        {
                            'bg-green-600': toast.type === 'success',
                            'bg-red-600': toast.type === 'error',
                            'bg-yellow-600': toast.type === 'warning',
                            'bg-blue-600': toast.type === 'info',
                        },
                    ]"
                >
                    <div class="flex items-center justify-between gap-3">
                        <p>{{ toast.message }}</p>
                        <button
                            @click="remove(toast.id)"
                            class="hover:opacity-75"
                        >
                            ✕
                        </button>
                    </div>
                </div>
            </Transition>
        </div>
    </Teleport>
</template>

<script setup lang="ts">
import { useToast } from '@/composables/useToast';

const { toasts, remove } = useToast();

const onEnter = (el: Element) => {
    const animate = el as HTMLElement;
    animate.style.opacity = '0';
    animate.style.transform = 'translateX(100%)';

    requestAnimationFrame(() => {
        animate.style.transition = 'all 0.3s ease';
        animate.style.opacity = '1';
        animate.style.transform = 'translateX(0)';
    });
};

const onLeave = (el: Element) => {
    const animate = el as HTMLElement;
    animate.style.transition = 'all 0.3s ease';
    animate.style.opacity = '0';
    animate.style.transform = 'translateX(100%)';
};
</script>
