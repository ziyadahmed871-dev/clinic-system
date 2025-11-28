<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Profile"
            description="Manage your profile information"
        />

        <div class="rounded-lg bg-white p-6 shadow">
            <form @submit.prevent="submit" class="space-y-6">
                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Full Name *</label
                    >
                    <input
                        v-model="form.name"
                        type="text"
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Email *</label
                    >
                    <input
                        v-model="form.email"
                        type="email"
                        required
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-gray-700"
                        >Phone</label
                    >
                    <input
                        v-model="form.phone"
                        type="tel"
                        class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>

                <!-- Doctor-Specific Fields -->
                <template v-if="isDoctor">
                    <!-- Specialization -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Specialization</label
                        >
                        <input
                            v-model="form.specialization"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- License Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >License Number</label
                        >
                        <input
                            v-model="form.license_number"
                            type="text"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- Bio -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Bio</label
                        >
                        <textarea
                            v-model="form.bio"
                            rows="4"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                </template>

                <!-- Patient-Specific Fields -->
                <template v-else>
                    <!-- Date of Birth -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Date of Birth</label
                        >
                        <input
                            v-model="form.date_of_birth"
                            type="date"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- Gender -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Gender</label
                        >
                        <select
                            v-model="form.gender"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        >
                            <option value="">Select...</option>
                            <option value="M">Male</option>
                            <option value="F">Female</option>
                            <option value="O">Other</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Address</label
                        >
                        <textarea
                            v-model="form.address"
                            rows="2"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <!-- Medical History -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Medical History</label
                        >
                        <textarea
                            v-model="form.medical_history"
                            rows="3"
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>
                </template>

                <!-- Error Display -->
                <FormError v-if="errors" :errors="errors" />

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button
                        type="submit"
                        :disabled="loading"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ loading ? 'Saving...' : 'Save Profile' }}
                    </button>
                </div>
            </form>
        </div>
    </AppLayout>
</template>

<script setup lang="ts">
import FormError from '@/components/FormError.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useApi } from '@/composables/useApi';
import { useAuth } from '@/composables/useAuth';
import AppLayout from '@/layouts/AppLayout.vue';
import { computed, onMounted, ref } from 'vue';

const auth = useAuth();
const api = useApi();

const loading = ref(false);
const errors = ref(null);

const form = ref<any>({
    name: '',
    email: '',
    phone: '',
    specialization: '',
    license_number: '',
    bio: '',
    date_of_birth: '',
    gender: '',
    address: '',
    medical_history: '',
});

const isDoctor = computed(() => auth.isDoctor.value);

const breadcrumbs = [
    {
        label: 'Dashboard',
        href: auth.isDoctor.value ? '/doctor/dashboard' : '/patient/dashboard',
    },
    { label: 'Profile' },
];

onMounted(() => {
    const user = auth.user.value;
    if (user) {
        form.value = {
            name: user.name,
            email: user.email,
            phone: user.phone,
            specialization: (user as any).specialization || '',
            license_number: (user as any).license_number || '',
            bio: (user as any).bio || '',
            date_of_birth: (user as any).date_of_birth || '',
            gender: (user as any).gender || '',
            address: (user as any).address || '',
            medical_history: (user as any).medical_history || '',
        };
    }
});

const submit = async () => {
    loading.value = true;
    errors.value = null;

    try {
        await api.put('/profile', form.value);
        auth.clearError();
    } catch (err: any) {
        errors.value = err.response?.data?.errors || { message: [err.message] };
    } finally {
        loading.value = false;
    }
};
</script>
