<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    auth: Object
});

const emit = defineEmits(['toggleSettings']);
const showingNavigationDropdown = ref(false);
const showingConfigMenu = ref(false);
const showingBuquesMenu = ref(false);
</script>

<template>
    <div class="flex h-screen bg-[#F8F9FD]">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-100 flex flex-col hidden md:flex">
            <div class="p-6 flex flex-col items-center">
                <Link :href="route('dashboard')" class="mb-0">
                    <img src="/images/logo_principal.png" alt="WSS Logo" class="w-48 h-auto object-contain transition-transform hover:scale-105 duration-300">
                </Link>
                <span class="text-3xl font-black text-gray-800 tracking-tighter mb-4 -mt-5">WSS GPS</span>
                <div class="h-px w-full bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
            </div>

            <nav class="flex-1 px-4 space-y-2 mt-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-4 px-2">Descripción General</p>
                <NavLink :href="route('dashboard')" :active="route().current('dashboard')" class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Panel de control
                </NavLink>

                <NavLink :href="route('vehiculos.index')" :active="route().current('vehiculos.*')" class="flex items-center gap-3 px-3 py-2 rounded-xl transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0l-8 8-8-8" />
                    </svg>
                    Vehículos
                </NavLink>
                
                <!-- Motonaves Dropdown -->
                <div class="space-y-1">
                    <button @click="showingBuquesMenu = !showingBuquesMenu" 
                        class="flex items-center justify-between w-full px-3 py-2 rounded-xl text-gray-500 hover:bg-blue-50 hover:text-blue-600 transition-all duration-200 group"
                        :class="{ 'bg-blue-50 text-blue-600': route().current('buques.*') || showingBuquesMenu }">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10l-4-4m4 4l4-4" />
                            </svg>
                            <span class="font-medium">Motonaves</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': showingBuquesMenu }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu -->
                    <div v-show="showingBuquesMenu" class="pl-4 space-y-1 overflow-hidden transition-all duration-300">
                        <Link :href="route('buques.index')" 
                            class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all duration-200"
                            :class="route().current('buques.index') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-500 hover:text-blue-600 hover:bg-gray-50'">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            Activas
                        </Link>
                        <Link :href="route('buques.history')" 
                            class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all duration-200"
                            :class="route().current('buques.history') ? 'bg-blue-100 text-blue-700 font-semibold' : 'text-gray-500 hover:text-blue-600 hover:bg-gray-50'">
                            <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                            Finalizadas
                        </Link>
                    </div>
                </div>



                <!-- Configuración Menu (Admin Only) -->
                <div v-if="$page.props.auth.user.role === 'admin'" class="space-y-1">
                    <button @click="showingConfigMenu = !showingConfigMenu" 
                        class="flex items-center justify-between w-full px-3 py-2 rounded-xl text-gray-500 hover:bg-indigo-50 hover:text-indigo-600 transition-all duration-200 group"
                        :class="{ 'bg-indigo-50 text-indigo-600': route().current('users.*') || showingConfigMenu }">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="font-medium">Configuración</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180': showingConfigMenu }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <!-- Submenu -->
                    <div v-show="showingConfigMenu" class="pl-4 space-y-1 overflow-hidden transition-all duration-300">
                        <Link :href="route('users.index')" 
                            class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all duration-200"
                            :class="route().current('users.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Gestión de Usuarios
                        </Link>
                        
                        <Link :href="route('tipos.index')" 
                            class="flex items-center gap-3 px-3 py-2 rounded-xl text-sm transition-all duration-200"
                            :class="route().current('tipos.*') ? 'bg-indigo-100 text-indigo-700 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Tipos de Operación
                        </Link>
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-100">
                <Link :href="route('logout')" method="post" as="button" class="flex items-center gap-3 w-full px-3 py-2 rounded-xl text-red-500 hover:bg-red-50 transition-all duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </Link>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white border-b border-gray-100 h-16 flex items-center justify-between px-8">
                <div class="flex-1 max-w-xl">
                    <slot name="search" />
                </div>

                <div class="flex items-center gap-4">
                    <button class="p-2 text-gray-400 hover:bg-gray-50 rounded-full transition-colors relative">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>

                    <div class="flex items-center gap-3 pl-4 border-l border-gray-100">
                        <img class="h-8 w-8 rounded-full border border-gray-200" :src="`https://ui-avatars.com/api/?name=${$page.props.auth.user.name}&background=6366f1&color=fff`" :alt="$page.props.auth.user.name">
                        <div class="text-sm font-semibold text-gray-800">{{ $page.props.auth.user.name }}</div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-8">
                <slot />
            </main>
        </div>
    </div>
</template>

<style>
/* Global smooth transitions */
.transition-all {
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}
</style>
