<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    buque: Object,
    movimientos: Array
});

const modalVisible = ref(false);
const expandedImage = ref('');

const openImage = (url) => {
    if (!url) return;
    expandedImage.value = url;
    modalVisible.value = true;
};

const calculateDuration = (inicio, fin) => {
    if (!inicio || !fin) return "En curso";
    const diff = new Date(fin) - new Date(inicio);
    return diff < 0 ? "Error" : `${Math.floor(diff / 3600000)}h ${Math.floor((diff % 3600000) / 60000)}m`;
};
</script>

<template>
    <Head :title="`Historial - ${buque.nombre}`" />

    <AuthenticatedLayout>
        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Header Card -->
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-50 mb-8 relative overflow-hidden">
                    <div class="absolute right-0 top-0 h-full w-1/3 bg-gradient-to-l from-indigo-50/50 to-transparent pointer-events-none"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div class="flex items-center gap-6">
                            <div class="w-20 h-20 bg-indigo-600 text-white rounded-3xl flex items-center justify-center shadow-lg shadow-indigo-100">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Detalle del Buque</p>
                                <h1 class="text-4xl font-black text-gray-800 uppercase">{{ buque.nombre }}</h1>
                                <div class="flex items-center gap-3 mt-2">
                                    <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-black">{{ movimientos.length }} Movimientos Registrados</span>
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    <span class="text-xs font-bold text-gray-400">Estado: Activo</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <a :href="route('buques.pdf', buque.id)" target="_blank" class="px-6 py-3 bg-red-50 text-red-600 hover:bg-red-100 rounded-2xl font-bold transition-all flex items-center gap-2 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                PDF
                            </a>
                            <Link :href="route('buques.index')" class="px-6 py-3 bg-gray-50 text-gray-500 hover:bg-gray-100 rounded-2xl font-bold transition-all flex items-center gap-2 group">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                Volver al Listado
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- History Section -->
                <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-50">
                    <h2 class="text-2xl font-black text-gray-800 mb-8">Historial de Operaciones</h2>
                    
                    <div v-if="movimientos.length > 0" class="relative">
                        <!-- Vertical line for timeline if on desktop -->
                        <div class="hidden md:block absolute left-12 top-0 bottom-0 w-px bg-gray-100"></div>

                        <div class="space-y-8">
                            <div v-for="mov in movimientos" :key="mov.id" class="relative md:pl-24 group">
                                <!-- Timeline Point -->
                                <div class="hidden md:flex absolute left-[44px] top-6 w-2.5 h-2.5 bg-indigo-200 border-2 border-white rounded-full group-hover:bg-indigo-600 group-hover:scale-150 transition-all z-10 shadow-sm"></div>
                                
                                <div class="bg-gray-50 rounded-[2rem] p-8 border border-transparent hover:border-indigo-100 hover:bg-white hover:shadow-xl hover:shadow-indigo-50 transition-all duration-300 grid grid-cols-1 lg:grid-cols-4 gap-8">
                                    <!-- Photo & Vehicle -->
                                    <div class="flex items-center gap-6">
                                        <div @click="openImage(mov.foto_base64)" 
                                             :class="['w-20 h-20 rounded-3xl bg-white flex items-center justify-center text-gray-300 overflow-hidden shadow-sm border-2 border-gray-100 transition-all', 
                                                      mov.foto_base64 ? 'cursor-zoom-in hover:scale-110 active:scale-95' : '']">
                                            <img v-if="mov.foto_base64" :src="mov.foto_base64" class="w-full h-full object-cover">
                                            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Vehículo / Placa</p>
                                            <Link :href="route('vehiculos.show', mov.vehiculo_id)" class="text-xl font-black text-gray-800 hover:text-indigo-600 transition-colors">{{ mov.vehiculo.placa }}</Link>
                                        </div>
                                    </div>

                                    <!-- Operation Details -->
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Operación</p>
                                            <span class="px-4 py-1.5 bg-indigo-600 text-white rounded-full text-[10px] font-black uppercase shadow-lg shadow-indigo-100">{{ mov.tipo_movimiento }}</span>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Ubicación / Bodega</p>
                                            <span class="text-sm font-bold text-gray-700">Bodega: {{ mov.bodega || 'N/A' }}</span>
                                        </div>
                                    </div>

                                    <!-- Timing -->
                                    <div class="space-y-4">
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Ingreso</p>
                                            <p class="text-sm font-bold text-gray-700">{{ new Date(mov.fecha_ingreso).toLocaleString() }}</p>
                                        </div>
                                        <div>
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Salida</p>
                                            <p class="text-sm font-bold text-gray-700">{{ mov.fecha_salida ? new Date(mov.fecha_salida).toLocaleString() : 'En curso...' }}</p>
                                        </div>
                                    </div>

                                    <!-- Duration & Notes -->
                                    <div class="flex flex-col justify-between items-end">
                                        <div class="text-right">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Duración Total</p>
                                            <span class="text-lg font-black text-indigo-600">{{ calculateDuration(mov.fecha_ingreso, mov.fecha_salida) }}</span>
                                        </div>
                                        <div v-if="mov.observaciones" class="mt-4 text-right">
                                            <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Notas</p>
                                            <p class="text-xs font-semibold text-gray-500 italic max-w-[150px] truncate group-hover:whitespace-normal group-hover:bg-white group-hover:p-3 group-hover:rounded-xl group-hover:shadow-lg transition-all">"{{ mov.observaciones }}"</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div v-else class="text-center py-20 bg-gray-50 rounded-[2rem]">
                        <p class="text-gray-400 font-bold uppercase tracking-widest">No hay movimientos registrados para este buque.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal Viewer -->
        <div v-if="modalVisible" 
             @click="modalVisible = false"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-in fade-in duration-300">
            <div class="relative max-w-5xl w-full h-[80vh] flex items-center justify-center" @click.stop>
                <button @click="modalVisible = false" 
                        class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-colors bg-white/10 p-2 rounded-full backdrop-blur-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img :src="expandedImage" 
                     class="max-w-full max-h-full object-contain rounded-3xl shadow-2xl border-4 border-white/20 animate-in zoom-in-95 duration-300" 
                     alt="Captura ampliada">
            </div>
        </div>
    </AuthenticatedLayout>
</template>
