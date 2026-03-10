<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    periodos: Array,
    errors: Object
});

//Estado del Modal
const showModal = ref(false);
const isEditing = ref(false);
const periodoId = ref(null);

//Formulario de Inertia
const form = useForm({
    nombre: '',
    fecha_inicio: '',
    fecha_fin: '',
    fecha_inicio_matricula: '',
    fecha_fin_matricula: '',
    tipo: 'regular',
    estado: 'cerrado'
});

//Funciones para abrir/cerrar modal
const openModalCreate = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();
    showModal.value = true;
};

const openModalEdit = (periodo) => {
    isEditing.value = true;
    periodoId.value = periodo.id;
    form.nombre = periodo.nombre;
    form.fecha_inicio = formatoParaInput(periodo.fecha_inicio);
    form.fecha_fin = formatoParaInput(periodo.fecha_fin);
    form.fecha_inicio_matricula = formatoParaInput(periodo.fecha_inicio_matricula);
    form.fecha_fin_matricula = formatoParaInput(periodo.fecha_fin_matricula);
    form.tipo = periodo.tipo;
    form.estado = periodo.estado;
    form.clearErrors();
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

//Enviar datos
const submitForm = () => {
    if (isEditing.value) {
        form.put(route('admin.periodos.update', periodoId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.periodos.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

// Eliminar Periodo
const deletePeriodo = (id) => {
    if (confirm('¿Estás seguro de eliminar este periodo? Esta acción no se puede deshacer.')) {
        router.delete(route('admin.periodos.destroy', id), {
            preserveScroll: true
        });
    }
};

//fechas entendibles
const formatearFecha = (fechaISO) => {
    if (!fechaISO) return 'No definida';
    const fechaCorta = fechaISO.split('T')[0];
    const [year, month, day] = fechaCorta.split('-');
    return `${day}/${month}/${year}`;
};

const formatoParaInput = (fechaISO) => {
    if (!fechaISO) return '';
    return fechaISO.split('T')[0];
};
</script>

<template>
    <Head title="Gestión de Periodos Académicos" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                    Módulo Administrativo: Periodos Académicos
                </h2>
                <button @click="openModalCreate" class="bg-slate-800 hover:bg-slate-700 text-white px-4 py-2 rounded font-bold uppercase text-xs tracking-widest transition-colors shadow-sm">
                    + Nuevo Periodo
                </button>
            </div>
        </template>

        <div class="py-8 min-h-screen bg-gray-50">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div v-if="props.errors.error" class="bg-red-50 border-l-4 border-red-600 p-4 mb-6 shadow-sm">
                    <p class="text-red-800 font-bold">{{ props.errors.error }}</p>
                </div>

                <div class="bg-white border border-gray-300 rounded-sm shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                            <thead class="bg-slate-800 text-white">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs w-32">Nombre</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs w-24 text-center">Tipo</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs w-24 text-center">Estado</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center">Clases (Inicio - Fin)</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center">Matrícula (Inicio - Fin)</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center w-32">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="periodos.length === 0">
                                    <td colspan="6" class="px-4 py-8 text-center text-gray-500 font-medium">No hay periodos registrados en el sistema.</td>
                                </tr>
                                <tr v-for="periodo in periodos" :key="periodo.id" class="hover:bg-slate-50 transition-colors">
                                    <td class="px-4 py-3 font-bold text-gray-900">{{ periodo.nombre }}</td>

                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 bg-gray-100 text-gray-700 text-[10px] uppercase font-bold rounded border border-gray-300">
                                            {{ periodo.tipo }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <span :class="periodo.estado === 'activo' ? 'bg-emerald-100 text-emerald-800 border-emerald-300' : 'bg-gray-100 text-gray-500 border-gray-300'" class="px-2 py-1 text-[10px] uppercase font-black rounded border">
                                            {{ periodo.estado }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-3 text-center font-mono text-xs text-gray-600">
                                        {{ formatearFecha(periodo.fecha_inicio) }} <br>
                                        <span class="text-[10px] text-gray-400">hasta</span> <br>
                                        {{ formatearFecha(periodo.fecha_fin) }}
                                    </td>

                                    <td class="px-4 py-3 text-center font-mono text-xs text-gray-600">
                                        {{ formatearFecha(periodo.fecha_inicio_matricula) }} <br>
                                        <span class="text-[10px] text-gray-400">hasta</span> <br>
                                        {{ formatearFecha(periodo.fecha_fin_matricula) }}
                                    </td>

                                    <td class="px-4 py-3 text-center space-x-2">
                                        <button @click="openModalEdit(periodo)" class="text-blue-600 hover:text-blue-900 font-bold uppercase text-[10px]">Editar</button>
                                        <button @click="deletePeriodo(periodo.id)" class="text-red-600 hover:text-red-900 font-bold uppercase text-[10px]">Eliminar</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <div v-if="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal" aria-hidden="true"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-300">
                    <form @submit.prevent="submitForm">
                        <div class="bg-slate-800 px-4 py-3">
                            <h3 class="text-lg leading-6 font-bold text-white uppercase tracking-wider" id="modal-title">
                                {{ isEditing ? 'Editar Periodo Académico' : 'Nuevo Periodo Académico' }}
                            </h3>
                        </div>

                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 space-y-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase">Nombre (Ej: 2026-I)</label>
                                <input v-model="form.nombre" type="text" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                <div v-if="form.errors.nombre" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.nombre }}</div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Tipo</label>
                                    <select v-model="form.tipo" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm">
                                        <option value="regular">Regular</option>
                                        <option value="vacacional">Vacacional</option>
                                    </select>
                                    <div v-if="form.errors.tipo" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.tipo }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Estado</label>
                                    <select v-model="form.estado" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm">
                                        <option value="activo">Activo</option>
                                        <option value="cerrado">Cerrado</option>
                                    </select>
                                    <div v-if="form.errors.estado" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.estado }}</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 border-t border-gray-200 pt-4 mt-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Inicio de Clases</label>
                                    <input v-model="form.fecha_inicio" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                    <div v-if="form.errors.fecha_inicio" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.fecha_inicio }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Fin de Clases</label>
                                    <input v-model="form.fecha_fin" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                    <div v-if="form.errors.fecha_fin" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.fecha_fin }}</div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 border-t border-gray-200 pt-4 mt-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Inicio de Matrícula</label>
                                    <input v-model="form.fecha_inicio_matricula" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm">
                                    <div v-if="form.errors.fecha_inicio_matricula" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.fecha_inicio_matricula }}</div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Fin de Matrícula</label>
                                    <input v-model="form.fecha_fin_matricula" type="date" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm">
                                    <div v-if="form.errors.fecha_fin_matricula" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.fecha_fin_matricula }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                            <button type="submit" :disabled="form.processing" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-slate-800 text-base font-medium text-white hover:bg-slate-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                                {{ isEditing ? 'Guardar Cambios' : 'Crear Periodo' }}
                            </button>
                            <button type="button" @click="closeModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                Cancelar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </AuthenticatedLayout>
</template>
