<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, usePage, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const user = computed(() => usePage().props.auth.user);

const esEstudiante = computed(() => user.value.rol === 'estudiante');
const esAdministrativo = computed(() => user.value.rol === 'admin' || user.value.rol === 'asistente');
const esAdministradorEstricto = computed(() => user.value.rol === 'admin');
</script>

<template>
    <Head title="Panel de Control"/>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                    Panel de Control Principal
                </h2>
                <div class="text-right">
                    <span class="text-[11px] block text-gray-500 font-bold uppercase tracking-widest">Usuario Activo</span>
                    <span class="text-base font-black text-blue-800 uppercase">{{ user.name }}</span>
                </div>
            </div>
        </template>

        <div class="py-8 bg-gray-50 min-h-screen">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

                <div v-if="esEstudiante" class="bg-white border border-gray-300 rounded-sm shadow-sm overflow-hidden">
                    <div class="bg-slate-800 px-6 py-4 border-b border-slate-900">
                        <h3 class="text-lg font-bold text-white uppercase tracking-widest">
                            Servicios Academicos
                        </h3>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="border border-gray-200 rounded p-6 hover:shadow-md transition-shadow bg-gray-50">
                            <h4 class="font-black text-gray-900 uppercase text-lg mb-2">Malla Curricular</h4>
                            <p class="text-sm text-gray-600 mb-6">Consulte el plan de estudios, asignaturas requeridas, horas academicas y estructura de prerrequisitos.</p>
                            <Link :href="route('malla.index')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                Ingresar al Modulo
                            </Link>
                        </div>

                        <div class="border border-blue-200 rounded p-6 hover:shadow-md transition-shadow bg-slate-50/30">
                            <h4 class="font-black text-blue-900 uppercase text-lg mb-2">Proceso de Matricula</h4>
                            <p class="text-sm text-gray-600 mb-6">Acceda al sistema para registrar sus horarios o visualizar su constancia oficial de matricula.</p>
                            <Link :href="route('matricula.index')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-800 hover:bg-blue-700 text-white text-sm font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                Ingresar al Modulo
                            </Link>
                        </div>
                    </div>
                </div>

                <div v-if="esAdministrativo" class="bg-white border border-gray-300 rounded-sm shadow-sm overflow-hidden">
                    <div class="bg-red-900 px-6 py-4 border-b border-red-950 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-white uppercase tracking-widest">
                            Modulos Administrativos
                        </h3>
                        <span class="bg-red-100 text-red-900 text-[10px] font-black px-2 py-1 rounded uppercase tracking-widest border border-red-300">
                            Acceso Restringido
                        </span>
                    </div>
                    <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div class="border border-gray-200 rounded p-6 hover:shadow-md transition-shadow bg-gray-50">
                            <h4 class="font-black text-gray-900 uppercase text-base mb-2">Gestion de Periodos</h4>
                            <p class="text-sm text-gray-600 mb-6">Apertura, cierre y configuracion de fechas para los semestres academicos.</p>
                            <Link :href="route('admin.periodos.index')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                Administrar Periodos
                            </Link>
                        </div>

                        <div class="border border-gray-200 rounded p-6 hover:shadow-md transition-shadow bg-gray-50">
                            <h4 class="font-black text-gray-900 uppercase text-base mb-2">Gestion de Grupos</h4>
                            <p class="text-sm text-gray-600 mb-6">Configuracion de grupos, horarios y vacantes disponibles por asignatura.</p>
                            <Link :href="route('admin.grupos.index')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                Administrar Oferta
                            </Link>
                        </div>

                        <div class="border border-red-200 rounded p-6 hover:shadow-md transition-shadow bg-red-50/30">
                            <h4 class="font-black text-red-900 uppercase text-base mb-2">Control de Matriculas</h4>
                            <p class="text-sm text-gray-600 mb-6">Busqueda de estudiantes, anulacion de registros y ejecucion de matriculas manuales.</p>
                            <Link :href="route('admin.matriculas.index')" class="inline-flex items-center justify-center w-full px-4 py-2 bg-red-800 hover:bg-red-700 text-white text-xs font-bold uppercase tracking-widest rounded transition-colors shadow-sm">
                                Gestionar Estudiantes
                            </Link>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
