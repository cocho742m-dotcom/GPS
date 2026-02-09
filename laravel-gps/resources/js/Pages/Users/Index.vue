<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import InputError from '@/Components/InputError.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import InputLabel from '@/Components/InputLabel.vue';

const props = defineProps({
    users: Array,
});

const showModal = ref(false);
const form = useForm({
    name: '',
    cedula: '',
    email: '',
    password: '',
    password_confirmation: '',
    role: 'visualiza', // Default role
});

const submit = () => {
    form.post(route('users.store'), {
        onSuccess: () => {
            showModal.value = false;
            form.reset();
        },
    });
};

const deleteUser = (id) => {
    if (confirm('¿Estás seguro de eliminar este usuario?')) {
        router.delete(route('users.destroy', id), {
            preserveScroll: true,
        });
    }
};

const roleColors = {
    admin: 'bg-purple-100 text-purple-700',
    inspector: 'bg-blue-100 text-blue-700',
    visualiza: 'bg-green-100 text-green-700',
};

const roleLabels = {
    admin: 'Administrador',
    inspector: 'Inspector',
    visualiza: 'Visualizador',
};
</script>

<template>
    <Head title="Gestión de Usuarios" />

    <AuthenticatedLayout>
        <template #search>
            <h2 class="font-bold text-xl text-gray-800 leading-tight">Gestión de Usuarios</h2>
        </template>

        <div class="space-y-6">
            <!-- Header Section -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-2xl font-black text-gray-800">Usuarios del Sistema</h1>
                    <p class="text-sm font-medium text-gray-400 mt-1">Administra el acceso y roles de los usuarios.</p>
                </div>
                <button @click="showModal = true" class="bg-indigo-600 text-white px-6 py-3 rounded-2xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Nuevo Usuario
                </button>
            </div>

            <!-- Users List -->
            <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-gray-50 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left bg-gray-50/50">
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest rounded-l-xl">Usuario</th>
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest">Cédula</th>
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest">Rol</th>
                                <th class="pb-4 pt-4 px-4 text-xs font-extrabold text-gray-400 uppercase tracking-widest rounded-r-xl text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            <tr v-for="user in users" :key="user.id" class="group transition-all hover:bg-gray-50/50">
                                <td class="py-4 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="h-10 w-10 rounded-full border border-gray-100" :src="`https://ui-avatars.com/api/?name=${user.name}&background=random&color=fff`" :alt="user.name">
                                        <div>
                                            <p class="font-bold text-gray-800 text-sm">{{ user.name }}</p>
                                            <p class="text-xs text-gray-400 font-medium">{{ user.email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="text-sm font-bold text-gray-600">{{ user.cedula || 'N/A' }}</span>
                                </td>
                                <td class="py-4 px-4">
                                    <span :class="['px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider', roleColors[user.role] || 'bg-gray-100 text-gray-600']">
                                        {{ roleLabels[user.role] || user.role }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <button v-if="$page.props.auth.user.id !== user.id" @click="deleteUser(user.id)" class="text-red-400 hover:text-red-600 p-2 hover:bg-red-50 rounded-xl transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Create User Modal -->
        <div v-if="showModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm animate-in fade-in duration-300" @click="showModal = false">
            <div class="bg-white rounded-[2rem] p-8 w-full max-w-md shadow-2xl animate-in zoom-in-95 duration-300" @click.stop>
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-black text-gray-800">Nuevo Usuario</h2>
                    <button @click="showModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <InputLabel for="name" value="Nombre Completo" />
                        <TextInput id="name" type="text" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3" v-model="form.name" required autofocus />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>

                    <div>
                        <InputLabel for="cedula" value="Cédula" />
                        <TextInput id="cedula" type="text" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3" v-model="form.cedula" required />
                        <InputError class="mt-2" :message="form.errors.cedula" />
                    </div>

                    <div>
                        <InputLabel for="email" value="Correo Electrónico" />
                        <TextInput id="email" type="email" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3" v-model="form.email" required />
                        <InputError class="mt-2" :message="form.errors.email" />
                    </div>

                    <div>
                        <InputLabel for="role" value="Rol" />
                        <select id="role" v-model="form.role" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm font-bold text-gray-700">
                            <option value="visualiza">Visualizador (Solo Ver)</option>
                            <option value="inspector">Inspector (Operario)</option>
                            <option value="admin">Administrador (Control Total)</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.role" />
                    </div>

                    <div>
                        <InputLabel for="password" value="Contraseña" />
                        <TextInput id="password" type="password" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3" v-model="form.password" required />
                        <InputError class="mt-2" :message="form.errors.password" />
                    </div>

                    <div>
                        <InputLabel for="password_confirmation" value="Confirmar Contraseña" />
                        <TextInput id="password_confirmation" type="password" class="mt-1 block w-full bg-gray-50 border-none rounded-xl py-3" v-model="form.password_confirmation" required />
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" @click="showModal = false" class="px-4 py-2 text-gray-500 font-bold hover:text-gray-700">Cancelar</button>
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="bg-indigo-600 hover:bg-indigo-700 py-3 rounded-xl">
                            Crear Usuario
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
