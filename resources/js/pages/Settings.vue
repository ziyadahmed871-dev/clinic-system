<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <PageHeader
            title="Settings"
            description="Manage your account settings"
        />

        <div class="space-y-6">
            <!-- Password Change -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold text-gray-900">
                    Change Password
                </h2>

                <form @submit.prevent="changePassword" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Current Password</label
                        >
                        <input
                            v-model="passwordForm.currentPassword"
                            type="password"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >New Password</label
                        >
                        <input
                            v-model="passwordForm.newPassword"
                            type="password"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700"
                            >Confirm Password</label
                        >
                        <input
                            v-model="passwordForm.confirmPassword"
                            type="password"
                            required
                            class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        />
                    </div>

                    <FormError v-if="passwordErrors" :errors="passwordErrors" />

                    <button
                        type="submit"
                        :disabled="passwordLoading"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{
                            passwordLoading ? 'Updating...' : 'Update Password'
                        }}
                    </button>
                </form>
            </div>

            <!-- Preferences -->
            <div class="rounded-lg bg-white p-6 shadow">
                <h2 class="mb-4 text-xl font-semibold text-gray-900">
                    Preferences
                </h2>

                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700"
                            >Email Notifications</label
                        >
                        <input
                            v-model="preferences.emailNotifications"
                            type="checkbox"
                            class="rounded"
                        />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700"
                            >SMS Notifications</label
                        >
                        <input
                            v-model="preferences.smsNotifications"
                            type="checkbox"
                            class="rounded"
                        />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="text-sm font-medium text-gray-700"
                            >Marketing Emails</label
                        >
                        <input
                            v-model="preferences.marketingEmails"
                            type="checkbox"
                            class="rounded"
                        />
                    </div>

                    <button
                        @click="savePreferences"
                        :disabled="prefLoading"
                        class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700 disabled:opacity-50"
                    >
                        {{ prefLoading ? 'Saving...' : 'Save Preferences' }}
                    </button>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="rounded-lg border border-red-200 bg-red-50 p-6">
                <h2 class="mb-4 text-xl font-semibold text-red-900">
                    Danger Zone
                </h2>

                <p class="mb-4 text-sm text-red-700">
                    Once you delete your account, there is no going back. Please
                    be certain.
                </p>

                <button
                    @click="showDeleteConfirm = true"
                    class="rounded-lg bg-red-600 px-6 py-2 text-white hover:bg-red-700"
                >
                    Delete Account
                </button>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <AppModal
            :is-open="showDeleteConfirm"
            title="Delete Account"
            confirm-label="Delete"
            danger-mode
            @confirm="deleteAccount"
            @close="showDeleteConfirm = false"
        >
            <p>
                Are you sure you want to delete your account? This action cannot
                be undone and all your data will be lost.
            </p>
        </AppModal>
    </AppLayout>
</template>

<script setup lang="ts">
import AppModal from '@/components/AppModal.vue';
import FormError from '@/components/FormError.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useApi } from '@/composables/useApi';
import AppLayout from '@/layouts/AppLayout.vue';
import { ref } from 'vue';

const api = useApi();

const passwordLoading = ref(false);
const passwordErrors = ref(null);
const prefLoading = ref(false);
const showDeleteConfirm = ref(false);

const passwordForm = ref({
    currentPassword: '',
    newPassword: '',
    confirmPassword: '',
});

const preferences = ref({
    emailNotifications: true,
    smsNotifications: true,
    marketingEmails: false,
});

const breadcrumbs = [{ label: 'Dashboard' }, { label: 'Settings' }];

const changePassword = async () => {
    if (passwordForm.value.newPassword !== passwordForm.value.confirmPassword) {
        passwordErrors.value = { password: ['Passwords do not match'] };
        return;
    }

    passwordLoading.value = true;
    passwordErrors.value = null;

    try {
        await api.post('/password-change', {
            current_password: passwordForm.value.currentPassword,
            password: passwordForm.value.newPassword,
            password_confirmation: passwordForm.value.confirmPassword,
        });
        passwordForm.value = {
            currentPassword: '',
            newPassword: '',
            confirmPassword: '',
        };
    } catch (err: any) {
        passwordErrors.value = err.response?.data?.errors || {
            message: [err.message],
        };
    } finally {
        passwordLoading.value = false;
    }
};

const savePreferences = async () => {
    prefLoading.value = true;

    try {
        await api.post('/preferences', preferences.value);
    } catch (err: any) {
        console.error('Failed to save preferences', err);
    } finally {
        prefLoading.value = false;
    }
};

const deleteAccount = async () => {
    showDeleteConfirm.value = false;

    try {
        await api.delete('/account');
        window.location.href = '/login';
    } catch (err: any) {
        console.error('Failed to delete account', err);
    }
};
</script>
