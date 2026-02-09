<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    vehiculos: Array
});

const searchQuery = ref('');
const viewMode = ref('grid');

const filteredVehiculos = computed(() => {
    if (!searchQuery.value) return props.vehiculos;
    const query = searchQuery.value.toLowerCase();
    return props.vehiculos.filter(v => v.placa.toLowerCase().includes(query));
    return props.vehiculos.filter(v => v.placa.toLowerCase().includes(query));
});

const editingVehiculo = ref(null);
const form = useForm({
    placa: '',
    estado: '',
});

const editVehiculo = (vehiculo) => {
    editingVehiculo.value = vehiculo;
    form.placa = vehiculo.placa;
    form.estado = vehiculo.estado;
};

const closeModal = () => {
    editingVehiculo.value = null;
    form.reset();
    form.clearErrors();
};

const updateVehiculo = () => {
    form.put(route('vehiculos.update', editingVehiculo.value.id), {
        onSuccess: () => closeModal(),
    });
};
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
                    <div v-if="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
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
                                
                                <div class="mt-4 flex justify-end">
                                    <button @click.prevent="editVehiculo(vehiculo)" class="text-xs text-indigo-600 font-bold hover:text-indigo-800 transition-colors z-20 relative">
                                        Editar
                                    </button>
                                </div>
                            </div>
                        </Link>
                    </div>

                    <!-- LIST VIEW -->
                    <div v-else class="bg-gray-50 rounded-[2rem] overflow-hidden border border-gray-100">
                        <table class="w-full">
                            <thead class="bg-white border-b border-gray-100">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Vehículo</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Movimientos</th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-400 uppercase tracking-wider">Estado</th>
                                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-400 uppercase tracking-wider">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="vehiculo in filteredVehiculos" :key="vehiculo.id" class="group hover:bg-white transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center text-indigo-600">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                                </svg>
                                            </div>
                                            <span class="text-lg font-black text-gray-800 uppercase">{{ vehiculo.placa }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="px-3 py-1 bg-white border border-gray-100 rounded-full text-xs font-bold text-indigo-600 shadow-sm">
                                            {{ vehiculo.movimientos_count }} Registros
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                            <span class="text-xs font-bold text-gray-600">Activo</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <button @click="editVehiculo(vehiculo)" class="p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <Link :href="route('vehiculos.show', vehiculo.id)" class="inline-flex items-center justify-center p-2 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </Link>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="filteredVehiculos.length === 0" class="text-center py-20">
                        <p class="text-gray-400 font-bold uppercase tracking-widest">No se encontraron vehículos.</p>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="editingVehiculo !== null" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Editar Vehículo
                </h2>

                <div class="mt-6">
                    <InputLabel for="placa" value="Placa" />
                    <TextInput
                        id="placa"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form.placa"
                        required
                        autofocus
                    />
                    <InputError class="mt-2" :message="form.errors.placa" />
                </div>

                <div class="mt-6">
                    <InputLabel for="estado" value="Estado" />
                    <select
                        id="estado"
                        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        v-model="form.estado"
                        required
                    >
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                        <option value="mantenimiento">Mantenimiento</option>
                    </select>
                    <InputError class="mt-2" :message="form.errors.estado" />
                </div>

                <div class="mt-6 flex justify-end">
                    <SecondaryButton @click="closeModal"> Cancelar </SecondaryButton>

                    <PrimaryButton
                        class="ml-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="updateVehiculo"
                    >
                        Guardar
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
