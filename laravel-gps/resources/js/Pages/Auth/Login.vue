<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <Head title="Log in" />

    <div class="flex min-h-screen w-full bg-white">
        <!-- Left Side - Marketing/Design -->
        <div class="hidden lg:flex w-1/2 bg-white relative overflow-hidden items-center justify-center">
            <!-- Decorative Background Elements -->
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden">
                <div class="absolute -top-20 -left-20 w-80 h-80 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
                <div class="absolute top-0 -right-20 w-80 h-80 bg-indigo-100 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
                <div class="absolute -bottom-32 left-20 w-80 h-80 bg-blue-50 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>
                
                <!-- Floating geometric shapes mimicking the design -->
                <div class="absolute top-1/4 left-10 w-8 h-8 rounded-full bg-orange-200 opacity-60"></div>
                <div class="absolute top-1/3 right-20 w-4 h-12 rounded-full bg-green-200 rotate-45 opacity-60"></div>
                <div class="absolute bottom-1/4 left-20 w-6 h-6 rounded-lg bg-red-200 rotate-12 opacity-60"></div>
                <div class="absolute bottom-10 right-10 w-10 h-10 rounded-full border-4 border-yellow-100 opacity-60"></div>
            </div>

            <div class="relative z-10 flex flex-col items-center text-center w-full px-12">
                <!-- WSS Branding Image -->
                <div class="relative w-full mb-4 flex justify-center">
                    <img src="/images/logo_principal.png" alt="WSS Insurance Colombia" class="w-full max-w-2xl h-auto object-contain drop-shadow-2xl hover:scale-105 transition-transform duration-500">
                </div>

                <h2 class="text-5xl font-black text-gray-900 mb-2 tracking-tight -mt-8 relative z-20">Bienvenido a WSS GPS</h2>
                <p class="text-gray-500 text-lg max-w-md mx-auto font-medium leading-relaxed">
                    Control y monitoreo de flota en tiempo real.
                </p>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16">
            <div class="w-full max-w-md">
                <h2 class="text-3xl font-black text-center text-gray-800 mb-2">Bienvenido</h2>
                <p class="text-center text-gray-400 text-sm mb-10 font-medium leading-relaxed">
                    Ingresa sus datos para acceder al sistema
                </p>

                <div v-if="status" class="mb-4 font-medium text-sm text-green-600 text-center">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <div class="relative">
                            <TextInput
                                id="email"
                                type="email"
                                class="block w-full pl-4 pr-10 py-4 rounded-xl border-gray-200 bg-white focus:border-blue-500 focus:ring-blue-500 shadow-sm text-sm font-semibold text-gray-800 transition-all placeholder-transparent peer"
                                v-model="form.email"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Email"
                            />
                            <label for="email" class="absolute left-4 -top-2.5 bg-white px-1 text-xs font-bold text-blue-500 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-blue-500">
                                Email
                            </label>
                            <div class="absolute right-4 top-4 text-blue-500 font-bold">@</div>
                        </div>
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <div class="relative">
                            <TextInput
                                id="password"
                                type="password"
                                class="block w-full pl-4 pr-10 py-4 rounded-xl border-gray-200 bg-white focus:border-blue-500 focus:ring-blue-500 shadow-sm text-sm font-semibold text-gray-800 transition-all placeholder-transparent peer"
                                v-model="form.password"
                                required
                                autocomplete="current-password"
                                placeholder="Password"
                            />
                            <label for="password" class="absolute left-4 -top-2.5 bg-white px-1 text-xs font-bold text-gray-400 transition-all peer-placeholder-shown:top-4 peer-placeholder-shown:text-gray-400 peer-placeholder-shown:text-base peer-focus:-top-2.5 peer-focus:text-xs peer-focus:text-blue-500">
                                Password
                            </label>
                            <div class="absolute right-4 top-4 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                        </div>
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <Checkbox name="remember" v-model:checked="form.remember" class="w-5 h-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                            <span class="ms-2 text-sm text-gray-400 font-medium">Remember Me</span>
                        </label>

                        <Link
                            v-if="canResetPassword"
                            :href="route('password.request')"
                            class="text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors"
                        >
                            Recovery Password
                        </Link>
                    </div>

                    <PrimaryButton
                        class="w-full py-4 bg-[#2563EB] hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 transition-all transform hover:-translate-y-0.5 justify-center text-base"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                    >
                        Login
                    </PrimaryButton>


                </form>
            </div>
        </div>
    </div>
</template>

<style>
/* Custom animations for the blobs */
@keyframes blob {
    0% { transform: translate(0px, 0px) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
    100% { transform: translate(0px, 0px) scale(1); }
}
.animate-blob {
    animation: blob 7s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
