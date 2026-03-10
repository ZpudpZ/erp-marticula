<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    gruposPorCiclo: Object,
    periodo: String,
    estudiante: String,
    limiteCreditos: Number,
    error: String
});

const mensajeExito = ref('');

const form = useForm({
    grupos_ids: []
});

// 1. TRANSFORMACIÓN DE DATOS (El truco de Ingeniería Frontend)
// Convertimos la lista de grupos en una lista de CURSOS, cada uno con sus grupos dentro.
const cursosPorCiclo = computed(() => {
    const resultado = {};
    if (!props.gruposPorCiclo) return resultado;

    // Recorremos cada ciclo (ej. 1, 2, 3...)
    for (const [ciclo, grupos] of Object.entries(props.gruposPorCiclo)) {
        const cursosMap = {};

        // Agrupamos los grupos bajo su curso correspondiente
        grupos.forEach(grupo => {
            if (!cursosMap[grupo.curso_id]) {
                // Si el curso no existe en el mapa, lo creamos y le añadimos un array vacío
                cursosMap[grupo.curso_id] = {
                    ...grupo.curso,
                    grupos_ofertados: []
                };
            }
            // Metemos el grupo (A, B) dentro de su curso
            cursosMap[grupo.curso_id].grupos_ofertados.push(grupo);
        });

        // Convertimos el mapa de vuelta a un array para que Vue lo lea fácil
        resultado[ciclo] = Object.values(cursosMap);
    }
    return resultado;
});

// 2. Lógica de Selección Mejorada
const seleccionarGrupo = (grupoId, gruposDelCurso) => {
    // Obtenemos los IDs de todos los grupos de ESTE curso (ej. ID del Grupo A y B)
    const idsDelCurso = gruposDelCurso.map(g => g.id);

    // Vemos si ya había seleccionado uno de estos grupos antes
    const grupoSeleccionadoPreviamente = form.grupos_ids.find(id => idsDelCurso.includes(id));

    if (grupoSeleccionadoPreviamente === grupoId) {
        // Si le vuelve a dar clic al mismo grupo (ej. Grupo A), lo deseleccionamos
        form.grupos_ids = form.grupos_ids.filter(id => id !== grupoId);
    } else {
        // Si elige uno nuevo (ej. Grupo B), borramos el A y metemos el B
        form.grupos_ids = form.grupos_ids.filter(id => !idsDelCurso.includes(id));
        form.grupos_ids.push(grupoId);
    }
};

// 3. Calculamos los créditos buscando los IDs en la data original
const totalCreditos = computed(() => {
    let creditos = 0;
    // Buscamos a qué curso pertenece cada ID seleccionado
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

const submitMatricula = () => {
    if (form.grupos_ids.length === 0) return alert('Debe seleccionar al menos un horario.');
    if (excedeCreditos.value) return alert(`Límite excedido. Máximo ${props.limiteCreditos} créditos.`);

    if (confirm(`¿Está seguro de registrar su matrícula con ${totalCreditos.value} créditos?`)) {
        form.post(route('matricula.store'), {
            preserveScroll: true,
            onSuccess: () => {
                mensajeExito.value = '¡Su matrícula ha sido procesada y registrada oficialmente en la OTI!';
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
    <Head title="Inscripción de Matrícula" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-center border-b pb-4 border-gray-200">
                <div>
                    <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                        Proceso de Matrícula: {{ periodo }}
                    </h2>
                    <p class="text-sm text-gray-500 mt-1 font-medium">Oficina de Tecnologías de Información - UNA Puno</p>
                </div>
                <div class="text-right">
                    <span class="text-[11px] block text-gray-400 font-bold uppercase tracking-widest">Estudiante</span>
                    <span class="text-base font-bold text-gray-700">{{ estudiante }}</span>
                </div>
            </div>
        </template>

        <div class="py-8 bg-white min-h-screen pb-32">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div v-if="mensajeExito" class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 shadow-sm flex justify-between items-center rounded-r">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-emerald-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-emerald-800 font-bold">{{ mensajeExito }}</p>
                    </div>
                    <button @click="mensajeExito = ''" class="text-emerald-600 hover:text-emerald-800 font-black">✕</button>
                </div>

                <div v-if="form.errors.error" class="bg-red-50 border-l-4 border-red-600 p-4 mb-6 shadow-sm flex justify-between items-center rounded-r">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-red-800 font-bold">Error: {{ form.errors.error }}</p>
                    </div>
                    <button @click="form.clearErrors()" class="text-red-600 hover:text-red-800 font-black">✕</button>
                </div>

                <div v-if="error" class="bg-amber-50 border-l-4 border-amber-500 p-4 mb-6 shadow-sm">
                    <p class="text-amber-800 font-bold">Aviso: {{ error }}</p>
                </div>

                <div v-else-if="Object.keys(cursosPorCiclo || {}).length === 0 && !mensajeExito" class="border border-gray-200 p-8 rounded bg-gray-50 text-center">
                    <p class="text-gray-500 font-medium">No tiene cursos habilitados para matrícula en este periodo.</p>
                </div>

                <div v-else class="space-y-10">
                    <div v-for="(cursos, ciclo) in cursosPorCiclo" :key="ciclo" class="border border-gray-300 rounded-sm overflow-hidden shadow-sm">

                        <div class="bg-slate-800 px-4 py-3 border-b border-slate-900">
                            <h3 class="text-sm font-bold text-white uppercase tracking-widest">
                                Semestre Académico {{ ciclo }}
                            </h3>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs w-24">Código</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs">Asignatura</th>
                                        <th scope="col" class="px-4 py-3 font-semibold text-gray-600 uppercase text-xs text-center w-24">Créditos</th>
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
                                                    :disabled="grupo.cupos_maximos - grupo.matriculados_actuales <= 0"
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
        </div>

        <div v-if="!error && Object.keys(cursosPorCiclo || {}).length > 0"
             class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-300 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <div>
                    <span class="text-sm font-bold text-gray-600 uppercase tracking-wider">Resumen de Selección</span>
                    <div class="flex items-center gap-4 mt-1">
                        <p class="text-xl font-black" :class="excedeCreditos ? 'text-red-600' : 'text-blue-900'">
                            {{ totalCreditos }} <span class="text-sm font-medium text-gray-500">/ {{ limiteCreditos }} Créditos</span>
                        </p>
                        <p v-if="excedeCreditos" class="text-xs text-red-600 font-bold bg-red-100 px-2 py-1 rounded">
                            Límite Excedido
                        </p>
                    </div>
                </div>

                <button
                    @click="submitMatricula"
                    :disabled="form.grupos_ids.length === 0 || excedeCreditos || form.processing"
                    class="bg-slate-800 hover:bg-slate-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white px-8 py-3 rounded text-sm font-bold uppercase tracking-widest transition-all shadow-sm"
                >
                    {{ form.processing ? 'Procesando...' : 'Procesar Matrícula' }}
                </button>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
