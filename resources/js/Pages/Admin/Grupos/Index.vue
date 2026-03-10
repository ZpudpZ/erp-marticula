<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    grupos: Array,
    cursos: Array,
    periodos: Array,
    errors: Object
});

const showModal = ref(false);
const isEditing = ref(false);
const grupoId = ref(null);

// Formulario con valores por defecto (Cupos en 30)
const form = useForm({
    curso_id: '',
    periodo_id: '',
    letra: 'A',
    turno: 'mañana',
    cupos_maximos: 30
});

const openModalCreate = () => {
    isEditing.value = false;
    form.reset();
    form.clearErrors();

    // Autoseleccionamos el periodo activo o el último creado para ahorrarle tiempo al Admin
    if (props.periodos.length > 0) {
        const activo = props.periodos.find(p => p.estado === 'activo');
        form.periodo_id = activo ? activo.id : props.periodos[0].id;
    }

    showModal.value = true;
};

const openModalEdit = (grupo) => {
    isEditing.value = true;
    grupoId.value = grupo.id;
    form.curso_id = grupo.curso_id;
    form.periodo_id = grupo.periodo_id;
    form.letra = grupo.letra;
    form.turno = grupo.turno;
    form.cupos_maximos = grupo.cupos_maximos;
    form.clearErrors();
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.reset();
};

const submitForm = () => {
    if (isEditing.value) {
        form.put(route('admin.grupos.update', grupoId.value), {
            onSuccess: () => closeModal(),
        });
    } else {
        form.post(route('admin.grupos.store'), {
            onSuccess: () => closeModal(),
        });
    }
};

const deleteGrupo = (id) => {
    if (confirm('¿Estás seguro de eliminar este grupo? Se perderá el horario ofertado.')) {
        router.delete(route('admin.grupos.destroy', id), {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <Head title="Gestión de Oferta Académica" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                    Módulo Administrativo: Oferta de Grupos
                </h2>
                <button @click="openModalCreate" class="bg-blue-800 hover:bg-blue-700 text-white px-4 py-2 rounded font-bold uppercase text-xs tracking-widest transition-colors shadow-sm">
                    + Abrir Nuevo Grupo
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
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs">Periodo</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs">Asignatura</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center">Grupo / Turno</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center">Vacantes</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center w-32">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr v-if="grupos.length === 0">
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 font-medium">No hay grupos aperturados en el sistema.</td>
                                </tr>
                                <tr v-for="grupo in grupos" :key="grupo.id" class="hover:bg-slate-50 transition-colors">

                                    <td class="px-4 py-3 font-bold text-slate-700">{{ grupo.periodo.nombre }}</td>

                                    <td class="px-4 py-3">
                                        <span class="font-mono text-xs text-gray-500 block">{{ grupo.curso.codigo }}</span>
                                        <span class="font-bold text-gray-900">{{ grupo.curso.nombre }}</span>
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 text-sm uppercase font-black rounded border border-gray-300">
                                            {{ grupo.letra }}
                                        </span>
                                        <span class="block text-[10px] text-gray-500 uppercase tracking-widest mt-1">{{ grupo.turno }}</span>
                                    </td>

                                    <td class="px-4 py-3 text-center">
                                        <div class="inline-flex flex-col">
                                            <span class="font-bold text-gray-800 text-base">{{ grupo.cupos_maximos - grupo.matriculados_actuales }} / {{ grupo.cupos_maximos }}</span>
                                            <span class="text-[9px] text-gray-400 uppercase tracking-wider">Disponibles</span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3 text-center space-x-2">
                                        <button @click="openModalEdit(grupo)" class="text-blue-600 hover:text-blue-900 font-bold uppercase text-[10px]">Editar</button>
                                        <button @click="deleteGrupo(grupo.id)" class="text-red-600 hover:text-red-900 font-bold uppercase text-[10px]">Eliminar</button>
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
                            <h3 class="text-lg font-bold text-white uppercase tracking-wider" id="modal-title">
                                {{ isEditing ? 'Editar Grupo Ofertado' : 'Aperturar Nuevo Grupo' }}
                            </h3>
                        </div>

                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 space-y-4">

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase">Periodo Académico</label>
                                <select v-model="form.periodo_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                    <option disabled value="">Seleccione un periodo</option>
                                    <option v-for="periodo in periodos" :key="periodo.id" :value="periodo.id">
                                        {{ periodo.nombre }} ({{ periodo.estado }})
                                    </option>
                                </select>
                                <div v-if="form.errors.periodo_id" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.periodo_id }}</div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase">Asignatura (Malla)</label>
                                <select v-model="form.curso_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                    <option disabled value="">Seleccione una asignatura</option>
                                    <option v-for="curso in cursos" :key="curso.id" :value="curso.id">
                                        [Sem {{ curso.ciclo }}] {{ curso.codigo }} - {{ curso.nombre }}
                                    </option>
                                </select>
                                <div v-if="form.errors.curso_id" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.curso_id }}</div>
                            </div>

                            <div class="grid grid-cols-3 gap-4 border-t border-gray-200 pt-4 mt-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Letra (A, B)</label>
                                    <input v-model="form.letra" type="text" maxlength="2" placeholder="Ej: A" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm uppercase" required>
                                    <div v-if="form.errors.letra" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.letra }}</div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Turno</label>
                                    <select v-model="form.turno" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                        <option value="mañana">Mañana</option>
                                        <option value="tarde">Tarde</option>
                                    </select>
                                    <div v-if="form.errors.turno" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.turno }}</div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase">Vacantes</label>
                                    <input v-model="form.cupos_maximos" type="number" min="1" max="100" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-slate-500 focus:border-slate-500 sm:text-sm" required>
                                    <div v-if="form.errors.cupos_maximos" class="text-red-500 text-xs mt-1 font-bold">{{ form.errors.cupos_maximos }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-200">
                            <button type="submit" :disabled="form.processing" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-800 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50">
                                {{ isEditing ? 'Guardar Cambios' : 'Abrir Grupo' }}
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
