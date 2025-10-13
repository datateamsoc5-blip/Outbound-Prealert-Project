<script setup>
import { ref, computed, onMounted } from 'vue';
import { router, Head } from '@inertiajs/vue3';
import { toast, Toaster } from 'vue-sonner';
import { Search, RefreshCw, ArrowRight, User, Lock, Mail } from 'lucide-vue-next';

// Aliases for clarity
const MagnifyingGlassIcon = Search;
const ArrowPathIcon = RefreshCw;

const loginType = ref('backroom'); // 'backroom' or 'fte'
const opsId = ref('');
const name = ref(''); // Will be auto-filled
const password = ref('');
const loading = ref(false);
const opsIdLookupLoading = ref(false);

const isFteLogin = computed(() => loginType.value === 'fte');
const isBackroomLogin = computed(() => loginType.value === 'backroom');

const lookupUser = async () => {
    if (!opsId.value.trim()) {
        name.value = '';
        return;
    }

    opsIdLookupLoading.value = true;
    try {
        const response = await fetch(`/api/lookups/user?ops_id=${encodeURIComponent(opsId.value)}`);
        const data = await response.json();

        if (response.ok) {
            name.value = data.name;
        } else {
            toast.error(data.error || 'Ops ID not exist, contact Data Team');
            name.value = '';
        }
    } catch (error) {
        console.error('Lookup error:', error);
        toast.error('Failed to lookup Ops ID. Please try again.');
        name.value = '';
    } finally {
        opsIdLookupLoading.value = false;
    }
};

const submitForm = (e) => {
    e.preventDefault();

    if (isBackroomLogin.value) {
        if (!name.value) {
            toast.error('Ops ID not found. Please contact Data Team.');
            return;
        }
        
        router.post('/login', {
            ops_id: opsId.value,
            password: password.value,
        }, {
            onError: (errors) => {
                Object.values(errors).forEach(error => toast.error(error));
            },
        });
    } else if (isFteLogin.value) {
        window.location.href = '/auth/google';
    }
};
</script>

<template>
    <Head title="Log in" />

    <!-- Clean, subtle background -->
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <!-- Login Card -->
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-8 relative z-10">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-800">SOC Outbound Pre Alert</h1>
                <p class="text-gray-600 mt-2">Sign in to your account</p>
            </div>

            <!-- Role Toggle -->
            <div class="flex rounded-lg bg-gray-100 p-1 mb-6">
                <button
                    type="button"
                    @click="loginType = 'backroom'"
                    :class="[
                        'flex-1 rounded-md py-3 px-4 text-sm font-medium transition-all duration-200',
                        isBackroomLogin ? 'bg-white shadow text-gray-900' : 'text-gray-700 hover:bg-gray-200'
                    ]"
                >
                    <User class="inline-block mr-2 h-4 w-4" />
                    Backroom
                </button>
                <button
                    type="button"
                    @click="loginType = 'fte'"
                    :class="[
                        'flex-1 rounded-md py-3 px-4 text-sm font-medium transition-all duration-200',
                        isFteLogin ? 'bg-white shadow text-gray-900' : 'text-gray-700 hover:bg-gray-200'
                    ]"
                >
                    <Mail class="inline-block mr-2 h-4 w-4" />
                    FTE
                </button>
            </div>

            <form class="space-y-6" @submit="submitForm">
                <!-- Backroom Fields -->
                <template v-if="isBackroomLogin">
                    <!-- Ops ID Field -->
                    <div>
                        <label for="ops_id" class="block text-sm font-medium text-gray-700"> Ops ID </label>
                        <div class="mt-1 relative rounded-md shadow-sm">
                            <input
                                id="ops_id"
                                v-model="opsId"
                                type="text"
                                autocomplete="off"
                                class="block w-full pl-3 pr-10 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all duration-200"
                                @blur="lookupUser"
                                :class="{ 'border-indigo-500 ring-2 ring-indigo-200': opsId && !opsIdLookupLoading }"
                                placeholder="Enter Ops ID"
                            />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <ArrowPathIcon v-if="opsIdLookupLoading" class="h-5 w-5 text-gray-400 animate-spin" />
                                <MagnifyingGlassIcon v-else class="h-5 w-5 text-gray-400" />
                            </div>
                        </div>
                    </div>

                    <!-- Name Field (Auto-filled) -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700"> Name </label>
                        <div class="mt-1">
                            <input
                                id="name"
                                v-model="name"
                                type="text"
                                readonly
                                class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100 text-gray-500 focus:outline-none sm:text-sm"
                                placeholder="Name will appear here"
                            />
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700"> Password </label>
                        <div class="mt-1">
                            <input
                                id="password"
                                v-model="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition-all duration-200"
                                :class="{ 'border-indigo-500 ring-2 ring-indigo-200': password }"
                                :disabled="!name" <!-- This comment was the issue! -->
                            />
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Default first-time password: <code>SOC5-Outbound</code></p>
                    </div>
                </template>

                <!-- FTE Login Button -->
                <template v-else>
                    <button
                        type="button"
                        @click="window.location.href = '/auth/google'"
                        class="w-full flex items-center justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all duration-200 group"
                    >
                        <svg class="w-5 h-5 mr-2" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12.545 10.239v3.821h5.445c-0.712 2.315-2.647 3.972-5.445 3.972-3.332 0-6.033-2.701-6.033-6.033s2.701-6.033 6.033-6.033c1.498 0 2.866 0.549 3.921 1.453l2.814-2.814C17.503 2.988 15.139 2 12.545 2 7.021 2 2.543 6.478 2.543 12s4.478 10 10.002 10c8.396 0 10.249-7.85 9.426-11.748l-9.426-0.003z"/>
                        </svg>
                        Sign in with Google
                    </button>
                </template>

                <div>
                    <button
                        type="submit"
                        :disabled="loading || (isBackroomLogin && !name)"
                        class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition-all duration-200"
                    >
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <Lock class="h-5 w-5 text-indigo-300 group-hover:text-indigo-200" />
                        </span>
                        <span v-if="!loading">Sign in</span>
                        <span v-else>Signing in...</span>
                        <ArrowRight class="ml-2 h-5 w-5 text-indigo-300 group-hover:text-indigo-200" />
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <div class="absolute bottom-4 text-center text-xs text-gray-500">
        © 2025 SOC Outbound Pre Alert. All rights reserved.
    </div>

    <!-- Toast Container -->
    <Toaster position="top-center" />
</template>