<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    buques: Array
});
</script>

<template>
    <Head title="Buques" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buques</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] p-8 border border-gray-50">
                    <div class="flex justify-between items-center mb-10">
                        <div>
                            <h1 class="text-3xl font-black text-gray-800">Listado de Buques</h1>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Gestión de Embarcaciones</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <Link v-for="buque in buques" :key="buque.id" :href="route('buques.show', buque.id)" 
                              class="group bg-gray-50 p-8 rounded-[2rem] border border-transparent hover:border-indigo-100 hover:bg-white hover:shadow-xl hover:shadow-indigo-50 transition-all duration-300 relative overflow-hidden">
                            <!-- Decorative Circle -->
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                            
                            <div class="relative z-10">
                                <div class="w-14 h-14 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-black text-gray-800 group-hover:text-indigo-600 transition-colors uppercase">{{ buque.nombre }}</h3>
                                <div class="mt-4 flex items-center gap-4">
                                    <div class="text-center">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Movimientos</p>
                                        <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black">{{ buque.movimientos_count }}</span>
                                    </div>
                                    <div class="h-8 w-px bg-gray-200 mx-2"></div>
                                    <div class="text-center">
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Estado</p>
                                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-bold uppercase">Activo</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end">
                                <span class="text-indigo-500 font-bold text-sm flex items-center gap-2">
                                    Ver Historial
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </span>
                            </div>
                        </Link>
                    </div>

                    <div v-if="buques.length === 0" class="text-center py-20">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V19a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">No hay buques registrados</h3>
                        <p class="text-gray-400 text-sm mt-1 font-medium">Los buques se crean automáticamente al registrar un movimiento.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
