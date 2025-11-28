<template>
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div
            :class="[
                'fixed inset-y-0 left-0 z-50 w-64 bg-gray-900 text-white transition-transform duration-300 lg:relative lg:translate-x-0',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full',
            ]"
        >
            <!-- Logo -->
            <div
                class="flex h-16 items-center justify-between border-b border-gray-800 px-6"
            >
                <h1 class="text-2xl font-bold">Clinic</h1>
                <button
                    @click="sidebarOpen = false"
                    class="text-gray-400 hover:text-white lg:hidden"
                >
                    <XMarkIcon class="h-6 w-6" />
                </button>
            </div>

            <!-- Navigation -->
            <nav class="mt-6 space-y-1 px-4">
                <Link
                    v-for="item in navigationItems"
                    :key="item.href"
                    :href="item.href"
                    :class="[
                        'flex items-center gap-3 rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                        isActive(item.href)
                            ? 'bg-blue-600 text-white'
                            : 'text-gray-300 hover:bg-gray-800',
                    ]"
                >
                    <component :is="getIcon(item.icon)" class="h-5 w-5" />
                    {{ item.label }}
                </Link>
            </nav>
        </div>

        <!-- Main content -->
        <div class="flex flex-1 flex-col overflow-hidden">
            <!-- Top navbar -->
            <header class="border-b border-gray-200 bg-white">
                <div
                    class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8"
                >
                    <button
                        @click="sidebarOpen = !sidebarOpen"
                        class="text-gray-600 hover:text-gray-900 lg:hidden"
                    >
                        <Bars3Icon class="h-6 w-6" />
                    </button>

                    <!-- Breadcrumbs -->
                    <nav v-if="breadcrumbs.length > 0" class="hidden sm:flex">
                        <ol class="flex items-center gap-2">
                            <li
                                v-for="(item, index) in breadcrumbs"
                                :key="index"
                                class="flex items-center"
                            >
                                <span
                                    v-if="index > 0"
                                    class="mx-2 text-gray-400"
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

                    <!-- User menu -->
                    <div class="ml-auto flex items-center gap-4">
                        <span class="text-sm text-gray-700">
                            {{ auth.user.value?.name }}
                        </span>
                        <Menu as="div" class="relative">
                            <MenuButton
                                class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-gray-100"
                            >
                                <img
                                    v-if="auth.user.value"
                                    src="https://ui-avatars.com/api/?name="
                                    :alt="auth.user.value.name"
                                    class="h-8 w-8 rounded-full"
                                />
                            </MenuButton>
                            <MenuItems
                                class="absolute right-0 z-10 mt-2 w-48 rounded-lg bg-white py-1 shadow-lg"
                            >
                                <MenuItem>
                                    <Link
                                        href="/profile"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                    >
                                        Profile
                                    </Link>
                                </MenuItem>
                                <MenuItem>
                                    <Link
                                        href="/settings"
                                        class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
                                    >
                                        Settings
                                    </Link>
                                </MenuItem>
                                <div class="border-t border-gray-100"></div>
                                <MenuItem>
                                    <button
                                        @click="handleLogout"
                                        class="w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50"
                                    >
                                        Logout
                                    </button>
                                </MenuItem>
                            </MenuItems>
                        </Menu>
                    </div>
                </div>
            </header>

            <!-- Page content -->
            <main class="flex-1 overflow-auto">
                <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                    <slot />
                </div>
            </main>
        </div>

        <!-- Sidebar overlay for mobile -->
        <div
            v-if="sidebarOpen"
            @click="sidebarOpen = false"
            class="bg-opacity-50 fixed inset-0 z-40 bg-black lg:hidden"
        ></div>
    </div>
</template>

<script setup lang="ts">
import { useAuth } from '@/composables/useAuth';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import {
    Bars3Icon,
    CalendarIcon,
    ChatBubbleLeftIcon,
    Cog6ToothIcon,
    DocumentIcon,
    HomeIcon,
    PhotoIcon,
    UserIcon,
    XMarkIcon,
} from '@heroicons/vue/24/outline';
import { Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface BreadcrumbItem {
    label: string;
    href?: string;
}

interface Props {
    breadcrumbs?: BreadcrumbItem[];
}

const props = withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const auth = useAuth();
const page = usePage();
const sidebarOpen = ref(false);

const navigationItems = computed(() => {
    const baseItems = [
        {
            label: 'Dashboard',
            href: auth.isDoctor.value
                ? '/doctor/dashboard'
                : '/patient/dashboard',
            icon: 'home',
        },
        {
            label: 'Appointments',
            href: auth.isDoctor.value
                ? '/doctor/appointments'
                : '/patient/appointments',
            icon: 'calendar',
        },
    ];

    if (auth.isDoctor.value) {
        return [
            ...baseItems,
            {
                label: 'Prescriptions',
                href: '/doctor/prescriptions',
                icon: 'document',
            },
            { label: 'Messages', href: '/doctor/messages', icon: 'chat' },
        ];
    } else {
        return [
            ...baseItems,
            {
                label: 'Prescriptions',
                href: '/patient/prescriptions',
                icon: 'document',
            },
            { label: 'Scans', href: '/patient/scans', icon: 'photo' },
            { label: 'Messages', href: '/patient/messages', icon: 'chat' },
        ];
    }
});

const isActive = (href: string): boolean => {
    return page.url === href || page.url.startsWith(href + '/');
};

const getIcon = (name: string) => {
    const icons: Record<string, any> = {
        home: HomeIcon,
        calendar: CalendarIcon,
        document: DocumentIcon,
        chat: ChatBubbleLeftIcon,
        photo: PhotoIcon,
        user: UserIcon,
        settings: Cog6ToothIcon,
    };
    return icons[name] || HomeIcon;
};

const handleLogout = async () => {
    const form = useForm({});
    form.post('/logout', {
        onFinish: () => {
            window.location.href = '/';
        },
    });
};
</script>
