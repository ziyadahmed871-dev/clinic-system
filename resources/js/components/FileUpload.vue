<template>
    <div
        @click="handleClick"
        @dragover.prevent="isDragOver = true"
        @dragleave="isDragOver = false"
        @drop.prevent="handleDrop"
        :class="[
            'relative cursor-pointer rounded-lg border-2 border-dashed p-8 text-center transition-colors',
            isDragOver
                ? 'border-blue-500 bg-blue-50'
                : 'border-gray-300 hover:border-gray-400',
        ]"
    >
        <input
            ref="fileInput"
            type="file"
            class="hidden"
            @change="handleFileSelect"
            :accept="acceptTypes"
        />

        <div v-if="!selectedFile" class="space-y-2">
            <CloudArrowUpIcon class="mx-auto h-12 w-12 text-gray-400" />
            <p class="text-sm font-medium text-gray-900">
                {{
                    isDragOver
                        ? 'Drop your file here'
                        : 'Drag and drop your file here'
                }}
            </p>
            <p class="text-xs text-gray-500">
                or
                <button
                    type="button"
                    class="font-medium text-blue-600 hover:text-blue-700"
                >
                    browse your computer
                </button>
            </p>
            <p class="text-xs text-gray-400">
                Accepted formats: {{ acceptTypes || 'all files' }}
            </p>
        </div>

        <div v-else class="space-y-4">
            <div
                class="flex items-center justify-between rounded-lg bg-gray-50 p-4"
            >
                <div class="flex min-w-0 items-center gap-3">
                    <DocumentIcon class="h-8 w-8 flex-shrink-0 text-gray-400" />
                    <div class="min-w-0 text-left">
                        <p class="truncate text-sm font-medium text-gray-900">
                            {{ selectedFile.name }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ formatFileSize(selectedFile.size) }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    @click.stop="clearFile"
                    class="text-gray-400 hover:text-gray-600"
                >
                    <XMarkIcon class="h-5 w-5" />
                </button>
            </div>

            <div v-if="uploadProgress > 0" class="space-y-2">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-gray-600">Uploading...</span>
                    <span class="text-gray-500">{{ uploadProgress }}%</span>
                </div>
                <div class="h-2 w-full rounded-full bg-gray-200">
                    <div
                        class="h-2 rounded-full bg-blue-600 transition-all duration-300"
                        :style="{ width: `${uploadProgress}%` }"
                    ></div>
                </div>
            </div>

            <button
                type="button"
                @click.stop="triggerBrowse"
                class="text-sm font-medium text-blue-600 hover:text-blue-700"
            >
                Choose Different File
            </button>
        </div>
    </div>
</template>

<script setup lang="ts">
import {
    CloudArrowUpIcon,
    DocumentIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline';
import { ref } from 'vue';

interface Props {
    acceptTypes?: string;
    maxSize?: number; // in bytes
}

interface Emits {
    'file-selected': [file: File];
    'file-cleared': [];
}

const props = withDefaults(defineProps<Props>(), {
    acceptTypes: 'image/*,.pdf',
});

const emit = defineEmits<Emits>();

const fileInput = ref<HTMLInputElement>();
const selectedFile = ref<File | null>(null);
const isDragOver = ref(false);
const uploadProgress = ref(0);

const handleClick = () => {
    fileInput.value?.click();
};

const triggerBrowse = () => {
    fileInput.value?.click();
};

const handleFileSelect = (event: Event) => {
    const input = event.target as HTMLInputElement;
    if (input.files?.[0]) {
        selectFile(input.files[0]);
    }
};

const handleDrop = (event: DragEvent) => {
    isDragOver.value = false;
    if (event.dataTransfer?.files?.[0]) {
        selectFile(event.dataTransfer.files[0]);
    }
};

const selectFile = (file: File) => {
    if (props.maxSize && file.size > props.maxSize) {
        alert(`File size exceeds maximum of ${formatFileSize(props.maxSize)}`);
        return;
    }
    selectedFile.value = file;
    uploadProgress.value = 0;
    emit('file-selected', file);
};

const clearFile = () => {
    selectedFile.value = null;
    uploadProgress.value = 0;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    emit('file-cleared');
};

const formatFileSize = (bytes: number): string => {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round((bytes / Math.pow(k, i)) * 100) / 100 + ' ' + sizes[i];
};

// Expose methods for parent components
defineExpose({
    selectedFile,
    uploadProgress,
    clearFile,
    setProgress: (progress: number) => {
        uploadProgress.value = progress;
    },
});
</script>
