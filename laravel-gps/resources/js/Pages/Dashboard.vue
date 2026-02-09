<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref, computed, onMounted } from 'vue';
import Chart from 'chart.js/auto';

const props = defineProps({
    movimientos: Array,
    performanceData: Array,
    operationsDistribution: Array,
    tiposMovimiento: Array,
    buques: Array // New prop for autocomplete
});

// Form state
const form = useForm({
    id: null,
    placa: '',
    tipo_movimiento: '',
    fecha_ingreso: '',
    fecha_salida: '',
    buque_nombre: '',
    bodega: '',
    observaciones: '',
    foto_base64: null,
});

const buqueNombreGlobal = ref('');
const isEditing = ref(false);
const modalVisible = ref(false);
const expandedImage = ref('');
const showForm = ref(false);
const activeFilter = ref('all');
const searchQuery = ref(''); // Plate search query
const settingsModalVisible = ref(false);
const newTypeForm = useForm({
    nombre: '',
});

// Charts
const miniChartRef = ref(null);
const opsChartRef = ref(null);
let miniChart = null;
let opsChart = null;

// Derived Statistics & Filtering
const vehiculosDentro = computed(() => props.movimientos.filter(m => !m.fecha_salida).length);
const movimientosHoy = computed(() => {
    const today = new Date().toISOString().split('T')[0];
    return props.movimientos.filter(m => m.fecha_ingreso.startsWith(today)).length;
});

const movimientoFrecuente = computed(() => {
    if (props.movimientos.length === 0) return 'N/A';
    const counts = {};
    props.movimientos.forEach(m => { counts[m.tipo_movimiento] = (counts[m.tipo_movimiento] || 0) + 1; });
    return Object.keys(counts).reduce((a, b) => counts[a] > counts[b] ? a : b);
});

const filteredMovimientos = computed(() => {
    let result = props.movimientos;
    
    // Plate search filter
    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        result = result.filter(m => m.vehiculo.placa.toLowerCase().includes(query));
    }

    if (activeFilter.value === 'within') return result.filter(m => !m.fecha_salida);
    if (activeFilter.value === 'today') {
        const today = new Date().toISOString().split('T')[0];
        return result.filter(m => m.fecha_ingreso.startsWith(today));
    }
    if (activeFilter.value === 'frequent') {
        const frequent = movimientoFrecuente.value;
        return result.filter(m => m.tipo_movimiento === frequent);
    }
    return result;
});

const quickAddFromSearch = () => {
    form.reset();
    form.placa = searchQuery.value.toUpperCase();
    showForm.value = true;
    isEditing.value = false;
};

const toggleFilter = (filter) => {
    if (activeFilter.value === filter) activeFilter.value = 'all';
    else activeFilter.value = filter;
};

// Methods
const handleFileUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => { form.foto_base64 = e.target.result; };
        reader.readAsDataURL(file);
    }
};

const submit = () => {
    form.buque_nombre = buqueNombreGlobal.value;
    
    // Auto-fill time if only date is provided
    if (form.fecha_ingreso && form.fecha_ingreso.length === 10) {
        form.fecha_ingreso += 'T12:00';
    }

    const options = {
        preserveScroll: true,
        onSuccess: () => {
            cancelEdit();
            showForm.value = false;
        },
        onError: (errors) => {
            console.error('Submission errors:', errors);
        },
        onFinish: () => {
            // Processing finished
        }
    };

    if (isEditing.value) {
        form.put(route('movimientos.update', form.id), options);
    } else {
        form.post(route('movimientos.store'), options);
    }
};

const editMovement = (mov) => {
    isEditing.value = true;
    showForm.value = true;
    form.id = mov.id;
    form.placa = mov.vehiculo.placa;
    form.tipo_movimiento = mov.tipo_movimiento;
    form.fecha_ingreso = mov.fecha_ingreso.slice(0, 16);
    form.fecha_salida = mov.fecha_salida ? mov.fecha_salida.slice(0, 16) : '';
    form.bodega = mov.bodega || '';
    form.observaciones = mov.observaciones || '';
    form.foto_base64 = mov.foto_base64;
    buqueNombreGlobal.value = mov.buque ? mov.buque.nombre : '';
};

const cancelEdit = () => {
    isEditing.value = false;
    form.reset();
    form.id = null;
};

const deleteMovement = (id) => {
    if (confirm('¿Estás seguro de eliminar este registro?')) router.delete(route('movimientos.destroy', id));
};

const addTipoMovimiento = () => {
    newTypeForm.post(route('tipos.store'), {
        onSuccess: () => {
            newTypeForm.reset();
        }
    });
};

const deleteTipoMovimiento = (id) => {
    if (confirm('¿Estás seguro de eliminar este tipo de movimiento?')) {
        router.delete(route('tipos.destroy', id));
    }
};

const calculateDuration = (inicio, fin) => {
    if (!inicio || !fin) return "En curso";
    const diff = new Date(fin) - new Date(inicio);
    return diff < 0 ? "Error" : `${Math.floor(diff / 3600000)}h ${Math.floor((diff % 3600000) / 60000)}m`;
};

const isLongDuration = (inicio, fin) => {
    if (!inicio || !fin) return false;
    const diff = new Date(fin) - new Date(inicio);
    return diff > 45 * 60000; // 45 minutes in milliseconds
};

const openImage = (url) => {
    if (!url) return;
    expandedImage.value = url;
    modalVisible.value = true;
};

onMounted(() => {
    if (miniChartRef.value && props.performanceData) {
        miniChart = new Chart(miniChartRef.value, {
            type: 'bar',
            data: {
                labels: props.performanceData.map(d => d.month),
                datasets: [{
                    label: 'Horas Acumuladas',
                    data: props.performanceData.map(d => d.hours),
                    backgroundColor: (ctx) => {
                        const colors = ['#6366F1', '#8B5CF6', '#EC4899', '#3B82F6', '#10B981', '#F59E0B'];
                        return colors[ctx.dataIndex % colors.length];
                    },
                    borderRadius: 12,
                    borderSkipped: false,
                    barThickness: 16
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        padding: 12,
                        cornerRadius: 12,
                        titleFont: { size: 12, weight: 'bold' },
                        bodyFont: { size: 11 },
                        callbacks: {
                            label: (context) => ` ${context.raw}h acumuladas`
                        }
                    }
                },
                scales: { 
                    y: { 
                        display: false,
                        beginAtZero: true 
                    }, 
                    x: { 
                        grid: { display: false },
                        border: { display: false },
                        ticks: {
                            font: { size: 10, weight: 'bold' },
                            color: '#94a3b8'
                        }
                    } 
                }
            }
        });
    }
    if (opsChartRef.value && props.operationsDistribution) {
        opsChart = new Chart(opsChartRef.value, {
            type: 'doughnut',
            data: {
                labels: props.operationsDistribution.map(d => d.label),
                datasets: [{
                    data: props.operationsDistribution.map(d => d.value),
                    backgroundColor: ['#6366F1', '#8B5CF6', '#EC4899', '#3B82F6', '#10B981', '#F59E0B'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: { size: 10, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1e1b4b',
                        padding: 12,
                        cornerRadius: 12,
                        callbacks: {
                            label: (context) => ` ${context.raw} vehículos`
                        }
                    }
                }
            }
        });
    }
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout @toggle-settings="settingsModalVisible = true">
        <template #search>
            <div class="relative group">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-indigo-400 transition-colors group-focus-within:text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
                <input v-model="searchQuery" type="text" 
                       class="block w-full pl-12 pr-32 py-3 border-none bg-gray-50 rounded-2xl text-sm placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 transition-all font-bold shadow-inner" 
                       placeholder="Buscar placa (ej: ABC-123)...">
                
                <!-- Quick Add Action Inside Search -->
                <div v-if="searchQuery.length >= 3" class="absolute inset-y-0 right-0 p-1.5 flex transition-all">
                    <button @click="quickAddFromSearch" class="bg-indigo-600 text-white px-4 rounded-xl text-[10px] font-black uppercase hover:bg-indigo-700 shadow-lg shadow-indigo-100 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Registrar {{ searchQuery.toUpperCase() }}
                    </button>
                </div>
            </div>
        </template>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Side: Dashboard Main Content -->
            <div class="flex-1 space-y-8">
                <!-- Welcome Banner -->
                <div class="relative bg-gradient-to-r from-indigo-600 to-purple-600 rounded-[2.5rem] p-10 overflow-hidden text-white shadow-xl shadow-indigo-100">
                    <div class="relative z-10 max-w-lg">
                        <p class="text-indigo-100 font-medium uppercase tracking-widest text-xs mb-3">WSS Insurance System</p>
                        <h1 class="text-4xl font-bold mb-4 leading-tight">Optimiza el seguimiento con nuestro sistema inteligente.</h1>
                        <div class="flex gap-3">
                            <button @click="showForm = !showForm" class="bg-white text-indigo-600 px-8 py-3 rounded-full font-bold text-sm hover:bg-gray-50 transition-all flex items-center gap-2">
                                {{ showForm ? 'Cerrar Registro' : 'Nuevo Registro' }}
                                <svg v-if="!showForm" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>
                    </div>
                    <!-- Decorative sparkle -->
                    <div class="absolute right-[-50px] top-[-50px] w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                </div>

                <!-- Registration Form (Conditional) -->
                <div v-if="showForm" class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-50 animate-in fade-in slide-in-from-top-4 duration-300">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
                        <div>
                            <h2 class="text-2xl font-black text-gray-800">{{ isEditing ? 'Actualizar Movimiento' : 'Ingreso de Vehículo' }}</h2>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Formulario de Registro</p>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Formulario de Registro</p>
                        </div>
                        <div class="relative w-full md:w-64">
                             <input v-model="buqueNombreGlobal" type="text" list="buques-list" placeholder="Nombre del Buque (Opcional)" 
                                   class="p-4 bg-gray-50 border-none rounded-2xl text-sm w-full focus:ring-2 focus:ring-indigo-500 font-bold placeholder-gray-300">
                             <datalist id="buques-list">
                                 <option v-for="buque in props.buques" :key="buque" :value="buque"></option>
                             </datalist>
                        </div>
                    </div>

                    <!-- Enhanced Error Messages -->
                    <div v-if="Object.keys(form.errors).length > 0" class="mb-8 p-6 bg-red-50 border border-red-100 rounded-[1.5rem] flex items-start gap-4 animate-in shake duration-300">
                        <div class="w-10 h-10 bg-red-100 text-red-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" /></svg>
                        </div>
                        <div>
                            <p class="text-sm font-black text-red-600 uppercase mb-2">Error de Validación</p>
                            <ul class="space-y-1">
                                <li v-for="(error, field) in form.errors" :key="field" class="text-xs text-red-500 font-bold flex items-center gap-2">
                                    <span class="w-1 h-1 bg-red-400 rounded-full"></span> {{ error }}
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div v-if="$page.props.flash?.error" class="mb-8 p-6 bg-orange-50 border border-orange-100 rounded-[1.5rem] flex items-center gap-4">
                        <div class="w-10 h-10 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                        </div>
                        <p class="text-sm font-bold text-orange-600">{{ $page.props.flash.error }}</p>
                    </div>
                    
                    <form @submit.prevent="submit" class="space-y-8">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Placa <span class="text-red-500">*</span></label>
                                <input v-model="form.placa" type="text" required placeholder="ABC-123" 
                                       class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-black text-gray-700 placeholder-gray-300 transition-all uppercase">
                            </div>
                            <div>
                                <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Bodega <span class="text-gray-300 text-[10px]">(Opcional)</span></label>
                                <select v-model="form.bodega" 
                                        class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-black text-gray-600">
                                    <option value="">Seleccione Bodega...</option>
                                    <option v-for="n in 5" :key="n" :value="'B'+n">Bodega B{{n}}</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Tipo Movimiento <span class="text-red-500">*</span></label>
                                <select v-model="form.tipo_movimiento" required 
                                        class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-black text-gray-600">
                                    <option value="">Seleccione Operación...</option>
                                    <option v-for="tipo in props.tiposMovimiento" :key="tipo.id" :value="tipo.nombre">
                                        {{ tipo.nombre }}
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Fecha Ingreso <span class="text-red-500">*</span></label>
                                    <input v-model="form.fecha_ingreso" type="datetime-local" required 
                                           class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold">
                                </div>
                                <div>
                                    <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Fecha Salida</label>
                                    <input v-model="form.fecha_salida" type="datetime-local" 
                                           class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 text-sm font-bold">
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-black text-gray-400 uppercase ml-1 block mb-2">Observaciones</label>
                                <textarea v-model="form.observaciones" rows="1" placeholder="Detalles adicionales..."
                                           class="w-full p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-medium placeholder-gray-300 h-[58px] resize-none"></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-6 pt-4 border-t border-gray-100">
                            <div class="flex items-center gap-4">
                                <label class="group flex items-center gap-3 cursor-pointer bg-gray-50 hover:bg-indigo-50 px-6 py-4 rounded-2xl transition-all border-2 border-transparent hover:border-indigo-100">
                                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-indigo-500 shadow-sm group-hover:scale-110 transition-transform">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-xs font-black text-gray-800 uppercase leading-tight">Foto Evidencia</p>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter">{{ form.foto_base64 ? 'Cargada con éxito' : 'Cargar Imagen' }}</p>
                                    </div>
                                    <input type="file" @change="handleFileUpload" class="hidden">
                                </label>
                                <span v-if="form.foto_base64" class="w-8 h-8 rounded-full bg-green-500 text-white flex items-center justify-center animate-in zoom-in duration-300 shadow-lg shadow-green-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" /></svg>
                                </span>
                            </div>

                            <div class="flex items-center gap-4">
                                <button v-if="isEditing" type="button" @click="cancelEdit" 
                                        class="px-8 py-4 text-gray-400 font-black uppercase tracking-widest hover:text-gray-600 transition-colors text-sm">
                                    Cancelar
                                </button>
                                <button type="submit" :disabled="form.processing"
                                        class="relative bg-indigo-600 text-white px-12 py-5 rounded-[1.5rem] font-black uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 active:scale-95 disabled:opacity-50 min-w-[200px]">
                                    <span :class="{ 'opacity-0': form.processing }">{{ isEditing ? 'Actualizar' : 'Guardar' }}</span>
                                    <div v-if="form.processing" class="absolute inset-0 flex items-center justify-center">
                                        <svg class="animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Status Summary -->
                <div class="flex gap-6 overflow-x-auto pb-2 scrollbar-none">
                    <div @click="toggleFilter('within')" 
                         :class="['bg-white p-6 rounded-[2rem] shadow-sm border flex items-center gap-4 min-w-[200px] flex-1 cursor-pointer transition-all duration-300', 
                                  activeFilter === 'within' ? 'border-blue-400 ring-2 ring-blue-50' : 'border-gray-50 hover:border-blue-200']">
                        <div class="w-12 h-12 bg-blue-50 text-blue-500 rounded-2xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase">Vehículos Dentro</p>
                            <h4 class="text-2xl font-bold text-gray-800">{{ vehiculosDentro }}</h4>
                        </div>
                    </div>
                    <div @click="toggleFilter('today')"
                         :class="['bg-white p-6 rounded-[2rem] shadow-sm border flex items-center gap-4 min-w-[200px] flex-1 cursor-pointer transition-all duration-300', 
                                  activeFilter === 'today' ? 'border-purple-400 ring-2 ring-purple-50' : 'border-gray-50 hover:border-purple-200']">
                        <div class="w-12 h-12 bg-purple-50 text-purple-500 rounded-2xl flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase">Movimientos Hoy</p>
                            <h4 class="text-2xl font-bold text-gray-800">{{ movimientosHoy }}</h4>
                        </div>
                    </div>
                    <div @click="toggleFilter('frequent')"
                         :class="['bg-white p-6 rounded-[2rem] shadow-sm border flex items-center gap-4 min-w-[200px] flex-1 cursor-pointer transition-all duration-300', 
                                  activeFilter === 'frequent' ? 'border-pink-400 ring-2 ring-pink-50' : 'border-gray-50 hover:border-pink-200']">
                        <div class="w-12 h-12 bg-pink-50 text-pink-500 rounded-2xl flex items-center justify-center">
                             <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" /></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-gray-400 uppercase">Más Frecuente</p>
                            <h4 class="text-lg font-bold text-gray-800 truncate max-w-[120px]">{{ movimientoFrecuente }}</h4>
                        </div>
                    </div>
                </div>

                <!-- Recent Movements Table -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center gap-3">
                            <h2 class="text-2xl font-extrabold text-gray-800">Registros Recientes</h2>
                            <span v-if="activeFilter !== 'all'" class="px-3 py-1 bg-indigo-50 text-indigo-500 text-[10px] font-bold rounded-full uppercase">Filtrado por: {{ activeFilter === 'within' ? 'Vehículos Dentro' : activeFilter === 'today' ? 'Hoy' : 'Frecuente' }}</span>
                        </div>
                        <button @click="activeFilter = 'all'" class="text-sm font-bold text-indigo-500 hover:text-indigo-600 transition-colors">
                            {{ activeFilter === 'all' ? 'Ver todo' : 'Limpiar Filtro' }}
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="text-left">
                                    <th class="pb-4 text-sm font-extrabold text-gray-400 uppercase tracking-widest px-2">Identificación</th>
                                    <th class="pb-4 text-sm font-extrabold text-gray-400 uppercase tracking-widest px-2">Bodega</th>
                                    <th class="pb-4 text-sm font-extrabold text-gray-400 uppercase tracking-widest px-2">Operación</th>
                                    <th class="pb-4 text-sm font-extrabold text-gray-400 uppercase tracking-widest px-2 text-center">Duración</th>
                                    <th class="pb-4 text-sm font-extrabold text-gray-400 uppercase tracking-widest px-2 text-right">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                <tr v-for="mov in filteredMovimientos" :key="mov.id" 
                                    @click="editMovement(mov)"
                                    class="group transition-all hover:bg-gray-50 cursor-pointer">
                                    <td class="py-5 px-2">
                                        <div class="flex items-center gap-3">
                                            <div @click.stop="openImage(mov.foto_base64)" 
                                                 :class="['w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400 overflow-hidden transition-all', 
                                                          mov.foto_base64 ? 'cursor-zoom-in hover:scale-110 active:scale-95 shadow-sm' : '']">
                                                <img v-if="mov.foto_base64" :src="mov.foto_base64" class="w-full h-full object-cover">
                                                <span v-else class="text-xs font-bold">{{ mov.vehiculo.placa.slice(0,2) }}</span>
                                            </div>
                                            <div>
                                                <p class="font-bold text-gray-700">{{ mov.vehiculo.placa }}</p>
                                                <p class="text-[10px] font-bold text-gray-400 mb-0 shadow-none">{{ new Date(mov.fecha_ingreso).toLocaleString() }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-5 px-2">
                                        <span class="px-3 py-1 rounded-lg text-[10px] font-black bg-gray-100 text-gray-500 uppercase">{{ mov.bodega || 'N/A' }}</span>
                                    </td>
                                    <td class="py-5 px-2">
                                        <span class="px-3 py-1 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-500 uppercase">{{ mov.tipo_movimiento }}</span>
                                    </td>
                                    <td class="py-5 px-2 text-center">
                                        <p :class="['text-xs font-bold transition-colors', isLongDuration(mov.fecha_ingreso, mov.fecha_salida) ? 'text-red-400 bg-red-50 px-2 py-1 rounded-lg' : 'text-gray-600']">
                                            {{ calculateDuration(mov.fecha_ingreso, mov.fecha_salida) }}
                                        </p>
                                    </td>
                                    <td class="py-5 px-2 text-right">
                                        <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <button @click.stop="editMovement(mov)" class="p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg></button>
                                            <button @click.stop="deleteMovement(mov.id)" class="p-2 text-red-400 hover:bg-red-50 rounded-lg"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right Side: Statistics & Status -->
            <div class="w-full lg:w-80 space-y-8">
                <!-- Statistic Section -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col justify-between min-h-[500px]">
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-xl font-bold text-gray-800">Productividad</h2>
                            <div class="flex gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-purple-400"></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-pink-400"></span>
                            </div>
                        </div>

                        <!-- Circular Process Mockup -->
                        <div class="flex justify-center mb-6 relative">
                            <div class="w-40 h-40 border-[12px] border-gray-50 rounded-full flex items-center justify-center p-4">
                                <div class="w-full h-full border-[12px] border-indigo-600 rounded-full border-t-transparent animate-spin-slow"></div>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <img class="h-16 w-16 rounded-full border-4 border-white shadow-lg" :src="`https://ui-avatars.com/api/?name=${$page.props.auth.user.name}&background=6366f1&color=fff`" />
                                    <span class="bg-indigo-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full mt-[-8px] border-2 border-white">82%</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-center mb-6">
                            <h3 class="font-bold text-gray-800 text-lg">¡Buen día, {{ ($page.props.auth.user.name || 'Usuario').split(' ')[0] }}! 👋</h3>
                            <p class="text-xs font-semibold text-gray-400 leading-relaxed px-4 mt-2">Revisa el acumulado de horas para medir el rendimiento mensual.</p>
                        </div>
                    </div>

                    <!-- Performance Chart Container -->
                    <div class="mt-auto">
                        <div class="flex items-end justify-between mb-4">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Horas Totales</p>
                                <p class="text-2xl font-black text-gray-800">{{ props.performanceData.reduce((acc, curr) => acc + curr.hours, 0).toFixed(1) }}h</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-green-500 uppercase tracking-wider">+12.5%</p>
                                <p class="text-[10px] font-bold text-gray-300">vs mes anterior</p>
                            </div>
                        </div>
                        <div class="h-32">
                             <canvas ref="miniChartRef"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Operations Pie Chart Section -->
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50">
                     <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-bold text-gray-800">Distribución</h2>
                        <div class="bg-indigo-50 text-indigo-600 text-[10px] font-bold px-2 py-1 rounded-lg uppercase">Operaciones</div>
                    </div>
                    
                    <div class="h-64 relative">
                         <canvas ref="opsChartRef"></canvas>
                         <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none pb-8">
                             <p class="text-xs font-bold text-gray-400 uppercase">Total</p>
                             <p class="text-2xl font-black text-gray-800">{{ props.operationsDistribution.reduce((acc, curr) => acc + curr.value, 0) }}</p>
                         </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        <div v-for="(item, index) in props.operationsDistribution.slice(0, 3)" :key="index" class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full" :style="{ backgroundColor: ['#6366F1', '#8B5CF6', '#EC4899'][index % 3] }"></span>
                                <p class="text-xs font-bold text-gray-600">{{ item.label }}</p>
                            </div>
                            <p class="text-xs font-black text-gray-800">{{ ((item.value / props.operationsDistribution.reduce((acc, curr) => acc + curr.value, 0)) * 100).toFixed(0) }}%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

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
                 alt="Vehículo ampliado">
        </div>
    </div>

    <!-- Admin Settings Modal -->
    <div v-if="settingsModalVisible" 
         @click="settingsModalVisible = false"
         class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-in fade-in duration-300">
        <div class="relative max-w-lg w-full bg-white rounded-[2.5rem] p-10 overflow-hidden shadow-2xl animate-in zoom-in-95 duration-300" @click.stop>
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-black text-gray-800">Operaciones</h2>
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mt-1">Configuración del Sistema</p>
                </div>
                <button @click="settingsModalVisible = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <form @submit.prevent="addTipoMovimiento" class="mb-8">
                <label class="text-xs font-bold text-gray-400 uppercase ml-1 block mb-2">Nuevo Tipo de Operación</label>
                <div class="flex gap-3">
                    <input v-model="newTypeForm.nombre" type="text" required placeholder="Ej: CARGA EXTRAPORTUARIA" 
                           class="flex-1 p-4 bg-gray-50 border-none rounded-2xl focus:ring-2 focus:ring-indigo-500 font-medium placeholder-gray-300">
                    <button type="submit" :disabled="newTypeForm.processing" class="bg-indigo-600 text-white px-6 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 disabled:opacity-50">
                        Añadir
                    </button>
                </div>
                <div v-if="newTypeForm.errors.nombre" class="text-xs text-red-500 mt-2 font-bold">{{ newTypeForm.errors.nombre }}</div>
            </form>

            <div class="space-y-3 max-h-[300px] overflow-y-auto pr-2 scrollbar-none">
                <div v-for="tipo in props.tiposMovimiento" :key="tipo.id" class="flex items-center justify-between p-4 bg-gray-50 rounded-2xl group transition-all hover:bg-indigo-50">
                    <span class="font-bold text-gray-700 text-sm">{{ tipo.nombre }}</span>
                    <button @click="deleteTipoMovimiento(tipo.id)" class="text-red-400 opacity-0 group-hover:opacity-100 transition-all p-2 hover:bg-red-50 rounded-xl">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin-slow {
    animation: spin-slow 8s linear infinite;
}

/* Custom scrollbar hiding */
.scrollbar-none::-webkit-scrollbar {
    display: none;
}
.scrollbar-none {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>
