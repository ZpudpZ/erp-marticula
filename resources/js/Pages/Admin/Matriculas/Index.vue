<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    matriculas: Array,
    estudiantesBusqueda: Array,
    filtros: Object,
    periodoActivo: String,
    errors: Object
});

const search = ref(props.filtros.search || '');

let searchTimeout;
watch(search, (value) => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        router.get(route('admin.matriculas.index'), { search: value }, {
            preserveState: true,
            replace: true
        });
    }, 300);
});

const anularMatricula = (id, nombreAlumno) => {
    if (confirm(`ADVERTENCIA DE SISTEMA: ¿Está seguro de proceder con la anulación de la matrícula correspondiente a ${nombreAlumno}? Esta acción revertirá la transacción y liberará las vacantes.`)) {
        router.delete(route('admin.matriculas.destroy', id), {
            preserveScroll: true
        });
    }
};
</script>

<template>
    <Head title="Gestión de Matrículas" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                        Gestión de Matrículas
                    </h2>
                    <p class="text-sm text-gray-500 mt-1 font-medium">Periodo Activo: <span class="text-blue-600 font-bold">{{ periodoActivo }}</span></p>
                </div>
            </div>
        </template>

        <div class="py-8 min-h-screen bg-gray-50">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div v-if="props.errors?.error" class="bg-red-50 border-l-4 border-red-600 p-4 mb-6 shadow-sm">
                    <p class="text-red-800 font-bold">{{ props.errors.error }}</p>
                </div>

                <div class="mb-6 bg-white p-4 rounded-sm shadow-sm border border-gray-300 flex items-center relative z-10">
                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Buscar estudiante por nombre o correo electrónico institucional..."
                        class="w-full border-none focus:ring-0 text-gray-700 placeholder-gray-400 font-medium"
                    >
                    <button v-if="search" @click="search = ''" class="text-gray-400 hover:text-gray-600 font-bold ml-2">✕</button>
                </div>

                <div v-if="search && estudiantesBusqueda.length > 0" class="mb-8 border border-blue-200 bg-blue-50/50 rounded-sm overflow-hidden shadow-sm">
                    <div class="bg-blue-800 px-4 py-2 border-b border-blue-900">
                        <h3 class="text-xs font-bold text-white uppercase tracking-widest">
                            Resultados de Estudiantes
                        </h3>
                    </div>
                    <div class="divide-y divide-blue-100">
                        <div v-for="estudiante in estudiantesBusqueda" :key="estudiante.id" class="p-4 flex items-center justify-between bg-white hover:bg-blue-50 transition-colors">
                            <div>
                                <p class="font-bold text-gray-900 uppercase text-sm">{{ estudiante.name }}</p>
                                <p class="font-mono text-xs text-gray-500">{{ estudiante.email }} | Cohorte: {{ estudiante.cohorte }}</p>
                            </div>
                            <div>
                                <span v-if="estudiante.esta_matriculado" class="inline-flex items-center px-3 py-1 rounded text-xs font-bold bg-gray-100 text-gray-500 border border-gray-300 uppercase">
                                    Transacción Completada
                                </span>
                                <a v-else :href="route('admin.matriculas.create', estudiante.id)" class="inline-flex items-center px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white text-xs font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                    Generar Matrícula
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-gray-300 rounded-sm shadow-sm overflow-hidden">
                    <div class="bg-slate-800 px-4 py-3 border-b border-slate-900">
                        <h3 class="text-sm font-bold text-white uppercase tracking-widest">
                            Registro Histórico de Transacciones
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-gray-600">Estudiante</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center text-gray-600">Créditos</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center text-gray-600">Estado</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs w-96 text-gray-600">Cursos Inscritos</th>
                                    <th scope="col" class="px-4 py-3 font-semibold uppercase text-xs text-center w-32 text-gray-600">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-if="matriculas.length === 0">
                                    <td colspan="5" class="px-4 py-8 text-center text-gray-500 font-medium">No existen registros de matrícula bajo los parámetros indicados.</td>
                                </tr>
                                <tr v-for="matricula in matriculas" :key="matricula.id" class="hover:bg-slate-50 transition-colors">

                                    <td class="px-4 py-4">
                                        <p class="font-bold text-gray-900 uppercase">{{ matricula.estudiante.name }}</p>
                                        <p class="font-mono text-xs text-blue-800 mt-1">{{ matricula.estudiante.email }}</p>
                                    </td>

                                    <td class="px-4 py-4 text-center font-black text-slate-700 text-lg">
                                        {{ matricula.total_creditos }}
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <span class="px-2 py-1 bg-emerald-100 text-emerald-800 text-[10px] uppercase font-black rounded border border-emerald-300">
                                            {{ matricula.estado }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        <div class="flex flex-wrap gap-1">
                                            <span v-for="detalle in matricula.detalles" :key="detalle.id" class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-medium bg-gray-100 text-gray-800 border border-gray-300">
                                                {{ detalle.grupo.curso.codigo }} (G-{{ detalle.grupo.letra }})
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4 text-center">
                                        <button
                                            @click="anularMatricula(matricula.id, matricula.estudiante.name)"
                                            class="bg-white hover:bg-red-50 text-red-700 border border-red-300 px-3 py-1.5 rounded font-bold uppercase text-[10px] transition-colors shadow-sm"
                                        >
                                            Anular Registro
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
