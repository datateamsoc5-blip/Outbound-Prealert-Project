<script setup>
import { Head } from '@inertiajs/vue3';
import { Toaster } from 'vue-sonner';

</script>

<template>
    <Head title="Change Password" />
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Change Your Password
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Please set a new password for your account.
                </p>
            </div>
            <div class="mt-8 bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
                <p class="text-center">Password change form will be implemented here.</p>
                <!-- TODO: Implement password change form -->
            </div>
        </div>
    </div>

    <Toaster position="top-center" />
</template>