import { computed, ref } from 'vue';

export interface Toast {
    id: string;
    message: string;
    type: 'success' | 'error' | 'warning' | 'info';
    duration?: number;
}

const toasts = ref<Toast[]>([]);
let nextId = 0;

export const useToast = () => {
    const show = (
        message: string,
        type: Toast['type'] = 'info',
        duration: number = 3000,
    ) => {
        const id = `toast-${nextId++}`;
        const toast: Toast = {
            id,
            message,
            type,
            duration,
        };

        toasts.value.push(toast);

        if (duration > 0) {
            setTimeout(() => {
                remove(id);
            }, duration);
        }

        return id;
    };

    const success = (message: string, duration?: number) =>
        show(message, 'success', duration);
    const error = (message: string, duration?: number) =>
        show(message, 'error', duration);
    const warning = (message: string, duration?: number) =>
        show(message, 'warning', duration);
    const info = (message: string, duration?: number) =>
        show(message, 'info', duration);

    const remove = (id: string) => {
        const idx = toasts.value.findIndex((t) => t.id === id);
        if (idx > -1) {
            toasts.value.splice(idx, 1);
        }
    };

    const clear = () => {
        toasts.value = [];
    };

    return {
        toasts: computed(() => toasts.value),
        show,
        success,
        error,
        warning,
        info,
        remove,
        clear,
    };
};
