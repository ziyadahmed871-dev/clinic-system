<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Upload Scan"
            description="Upload a medical scan for AI analysis"
        />

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Upload Form -->
            <div class="lg:col-span-2">
                <div class="rounded-lg bg-white p-6 shadow">
                    <form @submit.prevent="submit" class="space-y-6">
                        <!-- Scan Type -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Scan Type *</label
                            >
                            <select
                                v-model="form.scan_type"
                                required
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">Select type...</option>
                                <option value="CT">CT Scan</option>
                                <option value="MRI">MRI</option>
                                <option value="X-ray">X-ray</option>
                                <option value="Ultrasound">Ultrasound</option>
                            </select>
                        </div>

                        <!-- File Upload with Drag-Drop -->
                        <div
                            @dragover.prevent="dragover = true"
                            @dragleave.prevent="dragover = false"
                            @drop.prevent="handleDrop"
                            :class="[
                                'rounded-lg border-2 border-dashed p-6 text-center transition',
                                dragover
                                    ? 'border-blue-600 bg-blue-50'
                                    : 'border-gray-300 bg-gray-50',
                            ]"
                        >
                            <input
                                ref="fileInput"
                                type="file"
                                accept="image/*,.pdf,.dicom"
                                @change="handleFileSelect"
                                class="hidden"
                            />

                            <button
                                type="button"
                                @click="$refs.fileInput?.click()"
                                class="text-blue-600 hover:text-blue-700"
                            >
                                <CloudArrowUpIcon class="mx-auto h-12 w-12" />
                                <p class="mt-2 font-medium">
                                    Click to upload or drag and drop
                                </p>
                            </button>

                            <p class="mt-2 text-sm text-gray-500">
                                PNG, JPG, PDF or DICOM (max. 50MB)
                            </p>

                            <div v-if="selectedFile" class="mt-4">
                                <p class="text-sm font-semibold text-gray-700">
                                    {{ selectedFile.name }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{
                                        (
                                            selectedFile.size /
                                            1024 /
                                            1024
                                        ).toFixed(2)
                                    }}
                                    MB
                                </p>
                            </div>
                        </div>

                        <!-- Upload Progress -->
                        <div
                            v-if="uploadProgress > 0 && uploadProgress < 100"
                            class="space-y-2"
                        >
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700"
                                    >Uploading...</span
                                >
                                <span class="text-sm text-gray-600"
                                    >{{ uploadProgress }}%</span
                                >
                            </div>
                            <div class="h-2 w-full rounded-full bg-gray-200">
                                <div
                                    class="h-full rounded-full bg-blue-600 transition-all"
                                    :style="{ width: `${uploadProgress}%` }"
                                />
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700"
                                >Notes</label
                            >
                            <textarea
                                v-model="form.notes"
                                rows="3"
                                placeholder="Any relevant clinical information..."
                                class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            />
                        </div>

                        <!-- Error Display -->
                        <FormError v-if="errors" :errors="errors" />

                        <!-- Buttons -->
                        <div class="flex gap-3">
                            <button
                                type="submit"
                                :disabled="loading || !selectedFile"
                                class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                            >
                                {{ loading ? 'Uploading...' : 'Upload Scan' }}
                            </button>
                            <Link
                                href="/patient/scans"
                                class="rounded-lg border border-gray-300 px-6 py-2 hover:bg-gray-50"
                            >
                                Cancel
                            </Link>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Sidebar -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h3 class="font-semibold text-gray-900">Upload Information</h3>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <p>
                        <strong>• Supported formats:</strong> JPEG, PNG, PDF,
                        DICOM
                    </p>
                    <p><strong>• Maximum size:</strong> 50 MB</p>
                    <p>
                        <strong>• Processing:</strong> AI analysis happens
                        automatically
                    </p>
                    <p>
                        <strong>• Timeline:</strong> Results available within 1
                        minute
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import FormError from '@/components/FormError.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useScans } from '@/composables/useScans';
import AppLayout from '@/layouts/AppLayout.vue';
import { CloudArrowUpIcon } from '@heroicons/vue/24/outline';
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const scans = useScans();

const dragover = ref(false);
const fileInput = ref<HTMLInputElement>();
const selectedFile = ref<File | null>(null);
const uploadProgress = ref(0);
const loading = ref(false);
const errors = ref(null);

const form = ref({
    scan_type: '',
    notes: '',
});

const breadcrumbs = [
    { label: 'Dashboard', href: '/patient/dashboard' },
    { label: 'Scans', href: '/patient/scans' },
    { label: 'Upload' },
];

const handleFileSelect = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const files = target.files;
    if (files && files[0]) {
        selectedFile.value = files[0];
    }
};

const handleDrop = (event: DragEvent) => {
    dragover.value = false;
    const files = event.dataTransfer?.files;
    if (files && files[0]) {
        selectedFile.value = files[0];
    }
};

const submit = async () => {
    if (!selectedFile.value) return;

    loading.value = true;
    errors.value = null;
    uploadProgress.value = 0;

    try {
        await scans.upload(
            selectedFile.value,
            form.value.scan_type,
            form.value.notes,
            (progress) => {
                uploadProgress.value = progress;
            },
        );
        window.location.href = '/patient/scans';
    } catch (err: any) {
        errors.value = err.response?.data?.errors || { message: [err.message] };
    } finally {
        loading.value = false;
    }
};
</script>
