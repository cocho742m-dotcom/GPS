<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const props = defineProps({
    buques: Array,
    status: {
        type: String,
        default: 'active' // 'active' or 'history'
    }
});

const searchQuery = ref('');
const viewMode = ref('grid');

const filteredBuques = computed(() => {
    if (!searchQuery.value) return props.buques;
    const query = searchQuery.value.toLowerCase();
    return props.buques.filter(b => b.nombre.toLowerCase().includes(query));
});

const finishBuque = (id) => {
    if (confirm('¿Estás seguro de finalizar esta motonave? Pasará al historial.')) {
        router.post(route('buques.finish', id));
    }
};

const activateBuque = (id) => {
    if (confirm('¿Estás seguro de reactivar esta motonave?')) {
        router.post(route('buques.activate', id));
    }
};
</script>

<template>
    <Head :title="status === 'active' ? 'Motonaves' : 'Historial de Motonaves'" />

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
                       :placeholder="status === 'active' ? 'Buscar Motonave...' : 'Buscar en Historial...'">
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] p-8 border border-gray-50">
                    <div class="flex justify-between items-center mb-10">
                        <div>
                            <h1 class="text-3xl font-black text-gray-800">
                                {{ status === 'active' ? 'Listado de Motonaves' : 'Historial de Motonaves' }}
                            </h1>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">
                                {{ status === 'active' ? 'Gestión de Embarcaciones Activas' : 'Registro de Embarcaciones Finalizadas' }}
                            </p>
                        </div>

                        <!-- View Toggles -->
                        <div class="bg-gray-100 p-1 rounded-xl flex items-center">
                            <button @click="viewMode = 'grid'" 
                                    :class="['p-2 rounded-lg transition-all', viewMode === 'grid' ? 'bg-white shadow-sm text-indigo-600' : 'text-gray-400 hover:text-gray-600']">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                            <button @click="viewMode = 'list'" 
                                    :class="['p-2 rounded-lg transition-all', viewMode === 'list' ? 'bg-white shadow-sm text-indigo-600' : 'text-gray-400 hover:text-gray-600']">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- GRID VIEW -->
                    <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="buque in filteredBuques" :key="buque.id" 
                              class="group bg-gray-50 p-8 rounded-[2rem] border border-transparent hover:border-indigo-100 hover:bg-white hover:shadow-xl hover:shadow-indigo-50 transition-all duration-300 relative overflow-hidden flex flex-col">
                            
                            <Link :href="route('buques.show', buque.id)" class="absolute inset-0 z-0"></Link>

                            <!-- Decorative Circle -->
                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-500/5 rounded-full group-hover:scale-150 transition-transform duration-500"></div>
                            
                            <div class="relative z-10 flex-1">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center mb-6 transition-colors"
                                    :class="status === 'active' ? 'bg-indigo-100 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white' : 'bg-gray-200 text-gray-500'">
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
                                        <span v-if="status === 'active'" class="px-3 py-1 bg-green-50 text-green-600 rounded-full text-[10px] font-bold uppercase">Activo</span>
                                        <span v-else class="px-3 py-1 bg-gray-200 text-gray-600 rounded-full text-[10px] font-bold uppercase">Finalizado</span>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-between items-center z-20">
                                <Link :href="route('buques.show', buque.id)" class="text-indigo-500 font-bold text-sm flex items-center gap-2 hover:underline">
                                    Ver Detalle
                                </Link>

                                <button v-if="status === 'active'" @click.stop="finishBuque(buque.id)" class="px-3 py-1 bg-white border border-red-100 text-red-500 hover:bg-red-50 hover:border-red-200 rounded-lg text-xs font-bold transition-colors">
                                    Finalizar
                                </button>
                                <button v-else @click.stop="activateBuque(buque.id)" class="px-3 py-1 bg-white border border-green-100 text-green-500 hover:bg-green-50 hover:border-green-200 rounded-lg text-xs font-bold transition-colors">
                                    Activar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- LIST VIEW -->
                    <div v-else class="bg-gray-50 rounded-[2rem] overflow-hidden border border-gray-100">
                        <table class="w-full">
                            <thead class="bg-white border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Motonave</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Movimientos</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="buque in filteredBuques" :key="buque.id" class="group hover:bg-white transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-colors"
                                                :class="status === 'active' ? 'bg-indigo-50 text-indigo-600' : 'bg-gray-200 text-gray-500'">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                                </svg>
                                            </div>
                                            <span class="text-lg font-black text-gray-800 uppercase">{{ buque.nombre }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-white border border-gray-100 rounded-full text-xs font-bold text-indigo-600 shadow-sm">
                                            {{ buque.movimientos_count }} Registros
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full" :class="status === 'active' ? 'bg-green-500' : 'bg-gray-400'"></span>
                                            <span class="text-xs font-bold text-gray-600">{{ status === 'active' ? 'Activo' : 'Finalizado' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right flex justify-end items-center gap-2">
                                        <Link :href="route('buques.show', buque.id)" class="inline-flex items-center justify-center p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all" title="Ver Detalle">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </Link>

                                        <button v-if="status === 'active'" @click="finishBuque(buque.id)" class="inline-flex items-center justify-center p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Finalizar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                        <button v-else @click="activateBuque(buque.id)" class="inline-flex items-center justify-center p-2 text-green-400 hover:text-green-600 hover:bg-green-50 rounded-lg transition-all" title="Reactivar">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="filteredBuques.length === 0" class="text-center py-20">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V19a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800">No hay motonaves {{ status === 'active' ? 'activas' : 'en el historial' }}</h3>
                        <p class="text-gray-400 text-sm mt-1 font-medium">
                            {{ status === 'active' ? 'Las motonaves se crean automáticamente al registrar un movimiento.' : 'No se han finalizado motonaves aún.' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
