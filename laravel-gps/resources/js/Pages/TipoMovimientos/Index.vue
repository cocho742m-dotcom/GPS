<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';
import Modal from '@/Components/Modal.vue';

const props = defineProps({
    tipos: Array,
});

const showModal = ref(false);
const editingTipo = ref(null);

const form = useForm({
    nombre: '',
});

const openModal = (tipo = null) => {
    editingTipo.value = tipo;
    form.nombre = tipo ? tipo.nombre : '';
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editingTipo.value = null;
    form.reset();
    form.clearErrors();
};

const submit = () => {
    if (editingTipo.value) {
        form.put(route('tipos.update', editingTipo.value.id), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('tipos.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteTipo = (id) => {
    if (confirm('¿Estás seguro de eliminar este tipo de operación?')) {
        router.delete(route('tipos.destroy', id));
    }
};
</script>

<template>
    <Head title="Tipos de Operación" />

    <AuthenticatedLayout>
        <template #search>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Configuración / Tipos de Operación</h2>
        </template>

        <div class="space-y-6">
            <!-- Header -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl font-black text-gray-800">Tipos de Operación</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1">Gestiona las operaciones disponibles en el sistema.</p>
                </div>
                <button @click="openModal()" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nuevo Tipo
                </button>
            </div>

            <!-- List -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left bg-gray-50/50">
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest rounded-l-xl">Nombre</th>
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest rounded-r-xl text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="tipo in tipos" :key="tipo.id" class="group transition-all hover:bg-gray-50/50">
                                <td class="py-4 px-4">
                                    <span class="font-bold text-gray-800">{{ tipo.nombre }}</span>
                                </td>
                                <td class="py-4 px-4 text-right flex justify-end gap-2">
                                    <button @click="openModal(tipo)" class="text-indigo-400 hover:text-indigo-600 p-2 hover:bg-indigo-50 rounded-xl transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button @click="deleteTipo(tipo.id)" class="text-red-400 hover:text-red-600 p-2 hover:bg-red-50 rounded-xl transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="tipos.length === 0">
                                <td colspan="2" class="py-8 text-center text-gray-400 font-medium">
                                    No hay tipos de operación registrados.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Modal -->
        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    {{ editingTipo ? 'Editar Tipo de Operación' : 'Nuevo Tipo de Operación' }}
                </h2>

                <div class="mt-6">
                    <InputLabel for="nombre" value="Nombre" />
                    <TextInput
                        id="nombre"
                        type="text"
                        class="mt-1 block w-full"
                        v-model="form.nombre"
                        required
                        autofocus
                        @keyup.enter="submit"
                    />
                    <InputError class="mt-2" :message="form.errors.nombre" />
                </div>

                <div class="mt-6 flex justify-end">
                    <button @click="closeModal" class="px-4 py-2 text-gray-500 font-bold hover:text-gray-700 mr-2">
                        Cancelar
                    </button>
                    <PrimaryButton
                        class="ml-3"
                        :class="{ 'opacity-25': form.processing }"
                        :disabled="form.processing"
                        @click="submit"
                    >
                        {{ editingTipo ? 'Actualizar' : 'Guardar' }}
                    </PrimaryButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>
