<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthBase from '@/layouts/AuthLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const role = ref<'doctor' | 'patient'>('doctor');

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    phone: '',
    // Doctor fields
    specialization: '',
    license_number: '',
    // Patient fields
    date_of_birth: '',
    gender: 'male',
});

const submit = () => {
    const endpoint =
        role.value === 'doctor' ? '/register/doctor' : '/register/patient';
    form.post(endpoint, {
        onSuccess: () => {
            window.location.href =
                role.value === 'doctor'
                    ? '/doctor/dashboard'
                    : '/patient/dashboard';
        },
        onError: () => {
            // Errors are automatically shown via form.errors
        },
    });
};
</script>

<template>
    <AuthBase
        :title="`Create a ${role} account`"
        description="Enter your details below to create your account"
    >
        <!-- Role Selection -->
        <div class="mb-6 grid grid-cols-2 gap-3">
            <button
                @click="role = 'doctor'"
                :class="[
                    'rounded-lg border-2 px-4 py-3 font-medium transition-all',
                    role === 'doctor'
                        ? 'border-blue-600 bg-blue-50 text-blue-600'
                        : 'border-gray-300 bg-white text-gray-600 hover:border-gray-400',
                ]"
            >
                👨‍⚕️ Doctor
            </button>
            <button
                @click="role = 'patient'"
                :class="[
                    'rounded-lg border-2 px-4 py-3 font-medium transition-all',
                    role === 'patient'
                        ? 'border-blue-600 bg-blue-50 text-blue-600'
                        : 'border-gray-300 bg-white text-gray-600 hover:border-gray-400',
                ]"
            >
                🧑‍🤝‍🧑 Patient
            </button>
        </div>

        <form @submit.prevent="submit" class="flex flex-col gap-6">
            <div class="grid gap-6">
                <!-- Common Fields -->
                <div class="grid gap-2">
                    <Label for="name">Full Name</Label>
                    <Input
                        id="name"
                        v-model="form.name"
                        type="text"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Full name"
                    />
                    <InputError
                        v-if="form.errors.name"
                        :message="form.errors.name"
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        v-model="form.email"
                        type="email"
                        required
                        autocomplete="email"
                        placeholder="email@example.com"
                    />
                    <InputError
                        v-if="form.errors.email"
                        :message="form.errors.email"
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="phone">Phone</Label>
                    <Input
                        id="phone"
                        v-model="form.phone"
                        type="tel"
                        required
                        autocomplete="tel"
                        placeholder="Phone number"
                    />
                    <InputError
                        v-if="form.errors.phone"
                        :message="form.errors.phone"
                    />
                </div>

                <!-- Doctor Fields -->
                <template v-if="role === 'doctor'">
                    <div class="grid gap-2">
                        <Label for="specialization">Specialization</Label>
                        <Input
                            id="specialization"
                            v-model="form.specialization"
                            type="text"
                            required
                            placeholder="e.g., Cardiology"
                        />
                        <InputError
                            v-if="form.errors.specialization"
                            :message="form.errors.specialization"
                        />
                    </div>

                    <div class="grid gap-2">
                        <Label for="license_number">License Number</Label>
                        <Input
                            id="license_number"
                            v-model="form.license_number"
                            type="text"
                            required
                            placeholder="License number"
                        />
                        <InputError
                            v-if="form.errors.license_number"
                            :message="form.errors.license_number"
                        />
                    </div>
                </template>

                <!-- Patient Fields -->
                <template v-if="role === 'patient'">
                    <div class="grid gap-2">
                        <Label for="date_of_birth">Date of Birth</Label>
                        <Input
                            id="date_of_birth"
                            v-model="form.date_of_birth"
                            type="date"
                            required
                        />
                        <InputError
                            v-if="form.errors.date_of_birth"
                            :message="form.errors.date_of_birth"
                        />
                    </div>

                    <div class="grid gap-2">
                        <Label for="gender">Gender</Label>
                        <select
                            id="gender"
                            v-model="form.gender"
                            class="rounded-lg border border-gray-300 px-4 py-2 focus:border-transparent focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                        <InputError
                            v-if="form.errors.gender"
                            :message="form.errors.gender"
                        />
                    </div>
                </template>

                <!-- Password Fields -->
                <div class="grid gap-2">
                    <Label for="password">Password</Label>
                    <Input
                        id="password"
                        v-model="form.password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Password (min 8 characters)"
                    />
                    <InputError
                        v-if="form.errors.password"
                        :message="form.errors.password"
                    />
                </div>

                <div class="grid gap-2">
                    <Label for="password_confirmation">Confirm password</Label>
                    <Input
                        id="password_confirmation"
                        v-model="form.password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="Confirm password"
                    />
                    <InputError
                        v-if="form.errors.password_confirmation"
                        :message="form.errors.password_confirmation"
                    />
                </div>

                <Button
                    type="submit"
                    class="mt-2 w-full"
                    :disabled="form.processing"
                >
                    <Spinner v-if="form.processing" />
                    Create account
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground">
                Already have an account?
                <Link href="/login" class="underline underline-offset-4"
                    >Log in</Link
                >
            </div>
        </form>
    </AuthBase>
</template>
