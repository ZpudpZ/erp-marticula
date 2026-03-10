<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    cursos: Array,
    estudiante: String,
    plan: String
});

// Agrupamos por ciclo
const cursosPorCiclo = computed(() => {
    return props.cursos.reduce((acc, curso) => {
        const ciclo = curso.ciclo;
        if (!acc[ciclo]) {
            acc[ciclo] = [];
        }
        acc[ciclo].push(curso);
        return acc;
    }, {});
});

// Función para sumar créditos por ciclo (Agrega valor analítico a la tabla)
const totalCreditosCiclo = (cursos) => {
    return cursos.reduce((sum, curso) => sum + curso.creditos, 0);
};
</script>

<template>
    <Head title="Malla Curricular" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-center border-b pb-4 border-gray-200">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                        Plan de Estudios: {{ plan }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1 font-medium">Oficina de Tecnologías de Información - UNA Puno</p>
                </div>
                <div class="text-right">
                    <span class="text-[11px] block text-gray-400 font-bold uppercase tracking-widest">Estudiante</span>
                    <span class="text-base font-bold text-gray-700">{{ estudiante }}</span>
                </div>
            </div>
        </template>

        <div class="py-8 bg-white min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div v-if="cursos.length === 0" class="border border-gray-200 p-8 rounded bg-gray-50 text-center">
                    <p class="text-gray-500 font-medium">No se encontraron asignaturas registradas para este plan de estudios.</p>
                </div>

                <div v-else class="space-y-10">
                    <div v-for="(cursosCiclo, ciclo) in cursosPorCiclo" :key="ciclo" class="border border-gray-300 rounded-sm overflow-hidden shadow-sm">

                        <div class="bg-slate-800 px-4 py-3 border-b border-slate-900 flex justify-between items-center">
                            <h3 class="text-sm font-bold text-white uppercase tracking-widest">
                                Semestre Académico {{ ciclo }}
                            </h3>
                            <span class="text-xs font-medium text-slate-300">
                                Total Créditos: {{ totalCreditosCiclo(cursosCiclo) }}
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs w-24">Código</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs">Asignatura</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center w-24">Tipo</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center w-20">HT</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center w-20">HP</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center w-24">Créditos</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs w-48">Prerrequisitos</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="curso in cursosCiclo" :key="curso.id" class="hover:bg-slate-50 transition-colors">
                                        <td class="px-4 py-3 font-mono text-xs text-gray-600 whitespace-nowrap">
                                            {{ curso.codigo }}
                                        </td>

                                        <td class="px-4 py-3 font-medium text-gray-900">
                                            {{ curso.nombre }}
                                        </td>

                                        <td class="px-4 py-3 text-center">
                                            <span v-if="curso.es_electivo" class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] uppercase font-bold rounded border border-gray-300">
                                                Electivo
                                            </span>
                                            <span v-else class="text-gray-400 text-xs">
                                                Obligatorio
                                            </span>
                                        </td>

                                        <td class="px-4 py-3 text-center text-gray-600">{{ curso.horas_teoricas }}</td>
                                        <td class="px-4 py-3 text-center text-gray-600">{{ curso.horas_practicas }}</td>

                                        <td class="px-4 py-3 text-center font-bold text-gray-800">
                                            {{ curso.creditos }}
                                        </td>

                                        <td class="px-4 py-3 text-xs">
                                            <div v-if="!curso.prerrequisitos || curso.prerrequisitos.length === 0" class="text-gray-400 italic">
                                                Ninguno
                                            </div>
                                            <div v-else class="flex flex-wrap gap-1">
                                                <span v-for="pre in curso.prerrequisitos" :key="pre.id"
                                                      class="font-mono text-[10px] bg-blue-50 text-blue-700 px-1.5 py-0.5 rounded border border-blue-200">
                                                    {{ pre.codigo }}
                                                </span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
