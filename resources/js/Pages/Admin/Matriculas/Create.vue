<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps ({
    gruposPorCiclo: Object,
    periodo: String,
    estudiante: Object,
    limiteCreditos: Number,
    errors: Object
});

const mensajeExito = ref('');

const form = useForm({
    grupos_ids: []
});

const cursosPorCiclo = computed(() => {
    const resultado = {};
    if (!props.gruposPorCiclo) return resultado;

    for(const [ciclo, grupos] of Object.entries(props.gruposPorCiclo)) {
        const cursosMap = {};

        grupos.forEach(grupo => {
            if (!cursosMap[grupo.curso_id]) {
                cursosMap[grupo.curso_id] = {
                    ...grupo.curso,
                    grupos_ofertados: []
                };
            }
            cursosMap[grupo.curso_id].grupos_ofertados.push(grupo);
        });
        resultado[ciclo] = Object.values(cursosMap);
    }
    return resultado;
});

const seleccionarGrupo = (grupoId, gruposDelCurso) => {
    const idsDelCurso = gruposDelCurso.map(g => g.id);
    const grupoSeleccionadoPreviamente = form.grupos_ids.find(id => idsDelCurso.includes(id));
    if(grupoSeleccionadoPreviamente === grupoId) {
        form.grupos_ids = form.grupos_ids.filter(id => id !== grupoId);
    } else {
        form.grupos_ids = form.grupos_ids.filter(id => !idsDelCurso.includes(id));
        form.grupos_ids.push(grupoId);
    }
};

const totalCreditos = computed( () => {
    let creditos = 0;
    form.grupos_ids.forEach(idSeleccionado => {
        for (const grupos of Object.values(props.gruposPorCiclo || {})) {
            const grupoEncontrado = grupos.find(g => g.id === idSeleccionado);
            if (grupoEncontrado) {
                creditos += grupoEncontrado.curso.creditos;
                break;
            }
        }
    });
    return creditos;
});

const excedeCreditos = computed(() => totalCreditos.value > props.limiteCreditos);

const submitMatriculaManual = () => {
    if (form.grupos_ids.length === 0)
        return alert(`Debe seleccionar al menos un horario para el estudiante.`);
    if (excedeCreditos.value)
        return alert(`Limite excedido. El sistema permite un maximo de ${props.limiteCreditos} creditos.`);

    if (confirm(`confirmacion: Esta seguro de registrar la matricula de ${props.estudiante.name} con un total de ${totalCreditos.value} creditos?`)) {
        form.post(route('admin.matriculas.store', props.estudiante.id), {
            preserveScroll: true,
            onSuccess: () => {
                mensajeExito.value = 'Matricula registrada.';
                form.reset('grupos_ids');
            },
            onError: () => {
                mensajeExito.value = '';
            }
        });
    }
};
</script>

<template>
    <Head title="Matricula Manual"/>
    <AuthenticatedLayout>
        <template #header>
            <div class="bg-red-800 -mx-4 -my-6 px-8 py-6 flex flex-col md:flex-row justify-between items-center shadow-inner">
                <div>
                    <span class="bg-red-100 text-red-900 text-xs font-black px-2 py-1 rounded uppercase tracking-widest border border-red-300">
                        Modo Operador
                    </span>
                    <h2 class="font-bold text-2xl text-white tracking-tight uppercase mt-2">
                        Matricula Manual: {{ periodo }}
                    </h2>
                </div>
                <div class="text-right mt-4 md:mt-0 bg-red-900 px-6 py-3 rounded border border-red-700">
                    <span class="text-[11px] block text-red-300 font-bold uppercase tracking-widest">Operando en nombre de:</span>
                    <span class="text-lg font-bold text-white uppercase">{{ estudiante.name }}</span>
                    <span class="block text-xs font-mono text-red-200 mt-1">{{ estudiante.email }}</span>
                </div>
            </div>
        </template>
        <div class="py-8 bg-gray-50 min-h-screen pb-32">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div v-if="props.errors?.error" class="bg-red-50 border-l-4 border-red-600 p-4 mb-6 shadow-sm">
                    <p class="text-red-800 font-bold">Error de Sistema: {{ props.errors.error }}</p>
                </div>
                <div v-if="mensajeExito" class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 shadow-sm">
                    <p class="text-emerald-800 font-bold">{{ mensajeExito }}</p>
                </div>
                <div v-else-if="Object.keys(cursosPorCiclo || {}).length === 0 && !mensajeExito" class="border border-gray-200 p-8 rounded bg-white text-center shadow-sm">
                    <p class="text-gray-500 font-medium">El sistema no encuentra cursos habilitados para este estudiante</p>
                </div>
                <div v-else class="space-y-8">
                    <div v-for="(cursos, ciclo) in cursosPorCiclo" :key="ciclo" class="border border-gray-300 rounded-sm overflow-hidden shadow-sm bg-white">
                        <div class="bg-slate-800 px-4 py-3 border-b border-slate-900">
                            <h3 class="text-sm font-bold text-white uppercase tracking-widest">
                                Semestre Academico {{ ciclo }}
                            </h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs w-24">Codigo</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs">Asignatura</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center">Creditos</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs w-auto">Horarios Disponibles</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    <tr v-for="curso in cursos" :key="curso.id" class="hover:bg-slate-50 transition-colors">
                                        <td class="px-4 py-4 font-mono text-xs text-gray-600 whitespace-nowrap">{{ curso.codigo }}</td>
                                        <td class="px-4 py-4 font-medium text-gray-900">{{ curso.nombre }}</td>
                                        <td class="px-4 py-4 text-center font-bold text-gray-800">{{ curso.creditos }}</td>
                                        <td class="px-4 py-4">
                                            <div class="flex flex-wrap gap-2">
                                                <button
                                                    v-for="grupo in curso.grupos_ofertados"
                                                    :key="grupo.id"
                                                    @click="seleccionarGrupo(grupo.id, curso.grupos_ofertados)"
                                                    :disabled="grupo.cupos_maximos - grupo.matriculados_actuales <=0"
                                                    :class="[
                                                        form.grupos_ids.includes(grupo.id)
                                                            ? 'bg-blue-600 text-white border-blue-700 shadow-inner'
                                                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-50 hover:border-blue-400',
                                                        grupo.cupos_maximos - grupo.matriculados_actuales <= 0 ? 'opacity-50 cursor-not-allowed bg-red-50 text-red-800 border-red-200' : ''
                                                    ]"
                                                    class="flex items-center gap-2 border px-3 py-1.5 rounded-md text-xs font-bold transition-all"
                                                >
                                                    <span class="text-sm">{{ grupo.letra }}</span>
                                                    <div class="flex flex-col text-left border-l pl-2" :class="form.grupos_ids.includes(grupo.id) ? 'border-blue-400' : 'border-gray-200'">
                                                        <span class="text-[9px] uppercase tracking-wider font-semibold opacity-80">{{ grupo.turno }}</span>
                                                        <span class="text-[9px] font-normal">
                                                            {{ grupo.cupos_maximos - grupo.matriculados_actuales <= 0 ? 'LLENO' : (grupo.cupos_maximos - grupo.matriculados_actuales) + ' vac.' }}
                                                        </span>
                                                    </div>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div v-if="!props.errors?.error && Object.keys(cursosPorCiclo || {}).length > 0"
                 class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-300 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                    <div>
                        <span class="text-sm font-bold text-gray-600 uppercase tracking-wider">Totalizacion</span>
                        <div class="flex items-center gap-4 mt-1">
                            <p class="text-xl font-black" :class="excedeCreditos ? 'text-red-600' : 'text-slate-800'">
                                {{ totalCreditos }} <span class="text-sm font-medium text-gray-500"> / {{ limiteCreditos }} Creditos permitidos</span>
                            </p>
                            <p v-if="excedeCreditos" class="text-xs text-red-600 font-bold bg-red-100 px-2 py-1 rounded border border-red-200">
                                Inconsistencia: Limite Excedido
                            </p>
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <a :href="route('admin.matriculas.index')" class="bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-6 py-3 rounded text-sm font-bold uppercase tracking-widest transition-all">
                            Cancelar
                        </a>
                        <button
                            @click="submitMatriculaManual"
                            :disabled="form.grupos_ids.length === 0 || excedeCreditos || form.processing"
                            class="bg-red-800 hover:bg-red-700 disabled:bg-gray-300 disabled:text-gray-500 text-white px-8 py-3 rounded text-sm font-bold uppercase tracking-widest transition-all shadow-sm"
                        >
                            {{ form.processing ? 'Ejecutando... ' : 'Forzar Matricula' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
