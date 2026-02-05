<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    vehiculos: Array
});

const searchQuery = ref('');

const filteredVehiculos = computed(() => {
    if (!searchQuery.value) return props.vehiculos;
    const query = searchQuery.value.toLowerCase();
    return props.vehiculos.filter(v => v.placa.toLowerCase().includes(query));
});
</script>

<template>
    <Head title="Vehículos" />

    <AuthenticatedLayout>
        <template #search>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input v-model="searchQuery" type="text" 
                       class="block w-full pl-12 pr-4 py-3 border-none bg-gray-50 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all font-bold shadow-inner" 
                       placeholder="Buscar vehículo por placa...">
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] p-8 border border-gray-50">
                    <div class="flex justify-between items-center mb-10">
                        <div>
                            <h1 class="text-3xl font-black text-gray-800">Listado de Vehículos</h1>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Control de Flota</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <Link v-for="vehiculo in filteredVehiculos" :key="vehiculo.id" :href="route('vehiculos.show', vehiculo.id)" 
                              class="group bg-gray-50 p-6 rounded-[2rem] border border-transparent hover:border-indigo-100 hover:bg-white hover:shadow-xl hover:shadow-indigo-50 transition-all duration-300 relative">
                            
                            <div class="relative z-10 flex flex-col items-center text-center">
                                <div class="w-20 h-20 bg-white rounded-3xl flex items-center justify-center mb-6 shadow-sm border border-gray-100 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1" />
                                    </svg>
                                </div>
                                <h3 class="text-2xl font-black text-gray-800 uppercase tracking-tighter">{{ vehiculo.placa }}</h3>
                                <p class="text-[10px] font-bold text-indigo-500 uppercase tracking-widest mt-2">{{ vehiculo.movimientos_count }} Movimientos</p>
                                
                                <div class="mt-6 pt-6 border-t border-gray-100 w-full flex justify-between items-center px-2">
                                    <div class="text-left">
                                        <p class="text-[8px] font-bold text-gray-400 uppercase">Estado</p>
                                        <p class="text-[10px] font-black text-green-500 uppercase">Activo</p>
                                    </div>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-300 group-hover:text-indigo-500 transform group-hover:translate-x-1 transition-all" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <div v-if="filteredVehiculos.length === 0" class="text-center py-20">
                        <p class="text-gray-400 font-bold uppercase tracking-widest">No se encontraron vehículos.</p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
