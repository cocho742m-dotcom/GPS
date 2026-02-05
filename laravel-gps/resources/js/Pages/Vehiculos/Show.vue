<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    vehiculo: Object,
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
    <Head :title="`Historial - ${vehiculo.placa}`" />

    <AuthenticatedLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Vehicle Detail Card -->
                <div class="bg-indigo-600 rounded-[3rem] p-12 text-white shadow-2xl shadow-indigo-200 mb-10 relative overflow-hidden">
                    <!-- Top Right Sparkle -->
                    <div class="absolute -right-20 -top-20 w-80 h-80 bg-white/10 rounded-full blur-[100px]"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8 text-center md:text-left">
                        <div class="flex flex-col md:flex-row items-center gap-10">
                            <div class="w-28 h-28 bg-white/20 backdrop-blur-md rounded-[2.5rem] flex items-center justify-center border-2 border-white/30 shadow-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-indigo-200 text-xs font-black uppercase tracking-[0.2em] mb-2">Detalles del Historial</p>
                                <h1 class="text-6xl font-black tracking-tighter">{{ vehiculo.placa }}</h1>
                                <div class="flex items-center gap-4 mt-4 justify-center md:justify-start">
                                    <span class="px-4 py-2 bg-white/10 rounded-2xl text-xs font-bold border border-white/20">{{ movimientos.length }} SESIONES</span>
                                    <span class="px-4 py-2 bg-green-400 text-green-900 rounded-2xl text-xs font-black uppercase tracking-widest">Activo en Base</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex gap-4">
                            <Link :href="route('vehiculos.index')" class="bg-white/10 hover:bg-white/20 text-white px-8 py-4 rounded-3xl font-bold transition-all border border-white/10 flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                                Salir
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- History Legend -->
                <div class="flex items-center gap-4 mb-8">
                    <h2 class="text-2xl font-black text-gray-800">Recorrido Completo</h2>
                    <div class="h-px flex-1 bg-gray-100"></div>
                </div>

                <!-- Timeline of Movements -->
                <div class="space-y-6">
                    <div v-for="(mov, index) in movimientos" :key="mov.id" class="group relative flex flex-col md:flex-row gap-8 bg-white p-10 rounded-[3rem] shadow-sm border border-gray-50 hover:shadow-2xl hover:shadow-indigo-50 transition-all duration-500">
                        
                        <!-- Side Date Display -->
                        <div class="md:w-32 flex flex-col justify-center items-center md:items-start">
                            <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest">{{ new Date(mov.fecha_ingreso).toLocaleString('es-ES', { month: 'short' }) }}</p>
                            <p class="text-4xl font-black text-indigo-600 tracking-tighter">{{ new Date(mov.fecha_ingreso).getDate() }}</p>
                            <p class="text-[10px] font-bold text-gray-400">{{ new Date(mov.fecha_ingreso).getFullYear() }}</p>
                        </div>

                        <!-- Card Divider (Mobile) -->
                        <div class="h-px w-full bg-gray-50 md:hidden"></div>

                        <!-- Main Info -->
                        <div class="flex-1 grid grid-cols-1 lg:grid-cols-3 gap-10">
                            <!-- Vessel & Operation -->
                            <div class="space-y-6">
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Embarcación / Buque</p>
                                    <Link v-if="mov.buque" :href="route('buques.show', mov.buque_id)" class="text-xl font-black text-gray-800 hover:text-indigo-600 transition-colors uppercase leading-tight">{{ mov.buque.nombre }}</Link>
                                    <p v-else class="text-lg font-bold text-gray-300">SIN BUQUE</p>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Tipo de Movimiento</p>
                                    <span class="inline-flex px-4 py-2 bg-indigo-50 text-indigo-600 rounded-2xl text-[10px] font-black uppercase self-start ring-1 ring-indigo-100">{{ mov.tipo_movimiento }}</span>
                                </div>
                            </div>

                            <!-- Timing & Location -->
                            <div class="space-y-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Ingreso</p>
                                        <p class="text-sm font-black text-gray-700">{{ new Date(mov.fecha_ingreso).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Salida</p>
                                        <p class="text-sm font-black text-gray-700">{{ mov.fecha_salida ? new Date(mov.fecha_salida).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : 'PENDIENTE' }}</p>
                                    </div>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Bodega Registrada</p>
                                    <div class="flex items-center gap-2">
                                        <div class="w-8 h-8 bg-gray-100 rounded-xl flex items-center justify-center text-xs font-black text-gray-500">{{ mov.bodega || '?' }}</div>
                                        <span class="text-xs font-bold text-gray-400">Bodega Seleccionada</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Actions & Stats -->
                            <div class="flex flex-col justify-between items-center lg:items-end">
                                <div class="text-center lg:text-right">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase mb-1">Tiempo Transcurrido</p>
                                    <p class="text-2xl font-black text-indigo-600 tracking-tighter">{{ calculateDuration(mov.fecha_ingreso, mov.fecha_salida) }}</p>
                                </div>
                                
                                <div @click="openImage(mov.foto_base64)" v-if="mov.foto_base64"
                                     class="w-full lg:w-32 h-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden cursor-zoom-in hover:border-indigo-400 hover:bg-indigo-50/50 transition-all group overflow-hidden">
                                     <img :src="mov.foto_base64" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                     <div class="absolute inset-0 bg-indigo-600/0 group-hover:bg-indigo-600/20 flex items-center justify-center transition-all opacity-0 group-hover:opacity-100">
                                         <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                                     </div>
                                </div>
                                <div v-else class="w-full lg:w-32 h-20 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-100 flex items-center justify-center text-gray-300 text-[10px] font-bold uppercase tracking-widest">SIN FOTO</div>
                            </div>
                        </div>

                        <!-- Absolute Index Number -->
                        <div class="absolute -left-4 -top-4 w-10 h-10 bg-white border border-gray-50 rounded-full shadow-lg flex items-center justify-center text-xs font-black text-gray-300 group-hover:bg-indigo-600 group-hover:text-white transition-all transform group-hover:rotate-12">
                            {{ movimientos.length - index }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal Viewer -->
        <div v-if="modalVisible" 
             @click="modalVisible = false"
             class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/90 backdrop-blur-md animate-in fade-in duration-300">
            <div class="relative max-w-6xl w-full h-[85vh] flex items-center justify-center" @click.stop>
                <button @click="modalVisible = false" 
                        class="absolute -top-12 right-0 text-white hover:text-gray-300 transition-all bg-white/10 p-3 rounded-full backdrop-blur-md hover:scale-110">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <img :src="expandedImage" 
                     class="max-w-full max-h-full object-contain rounded-[2.5rem] shadow-2xl border-4 border-white/20 animate-in zoom-in-95 duration-500" 
                     alt="Evidencia fotográfica">
            </div>
        </div>
    </AuthenticatedLayout>
</template>
