<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    matricula: Object,
    periodo: String,
    estudiante: Object
});

const imprimirFicha = () => {
    window.print();
};
</script>

<template>
    <Head title="Ficha de Matrícula" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center print:hidden">
                <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                    Constancia de Matrícula
                </h2>
                <button @click="imprimirFicha" class="bg-blue-800 hover:bg-blue-700 text-white px-6 py-2 rounded text-sm font-bold uppercase tracking-widest flex items-center gap-2 transition-all shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Imprimir / Guardar PDF
                </button>
            </div>
        </template>

        <div class="py-8 min-h-screen print:min-h-0 bg-gray-100 print:bg-white print:py-0">
            <div class="max-w-4xl mx-auto bg-white p-10 shadow-lg border border-gray-200 print:shadow-none print:border-none print:p-0">

                <div class="text-center border-b-2 border-slate-800 pb-6 mb-8 print:pb-4 print:mb-4">
                    <h1 class="text-2xl print:text-xl font-black uppercase tracking-widest text-slate-900">Universidad Nacional del Altiplano - Puno</h1>
                    <p class="text-sm print:text-xs font-bold text-gray-600 mt-1 uppercase">Oficina de Tecnologías de Información (OTI)</p>
                    <div class="mt-6 print:mt-3 inline-block bg-slate-100 border border-slate-300 px-8 py-2 print:px-4 print:py-1 rounded">
                        <h2 class="text-lg print:text-base font-black text-slate-800 uppercase">Ficha Oficial de Matrícula - {{ periodo }}</h2>
                    </div>
                </div>

                <div class="mb-8 print:mb-4 grid grid-cols-2 gap-4 text-sm print:text-xs border border-gray-200 p-4 print:p-2 rounded bg-gray-50 print:bg-white print:border-slate-300">
                    <div>
                        <p class="text-gray-500 uppercase text-[10px] font-bold tracking-wider">Apellidos y Nombres</p>
                        <p class="font-bold text-gray-900 uppercase text-base print:text-sm">{{ estudiante.name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-[10px] font-bold tracking-wider">Correo Institucional</p>
                        <p class="font-bold text-gray-900">{{ estudiante.email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-[10px] font-bold tracking-wider">Cohorte / Año de Ingreso</p>
                        <p class="font-bold text-gray-900">{{ estudiante.cohorte }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-[10px] font-bold tracking-wider">Estado de la Matrícula</p>
                        <p class="font-bold text-emerald-600 uppercase">{{ matricula.estado }}</p>
                    </div>
                </div>

                <div class="mb-8 print:mb-2">
                    <h3 class="text-sm print:text-xs font-black text-slate-800 uppercase tracking-widest mb-4 print:mb-2 border-l-4 border-slate-800 pl-2">Asignaturas Inscritas</h3>
                    <table class="min-w-full divide-y divide-gray-300 border border-gray-300 text-sm print:text-xs text-left">
                        <thead class="bg-slate-800 text-white print:bg-gray-200 print:text-black">
                            <tr>
                                <th scope="col" class="px-4 py-2 font-bold uppercase text-xs w-24">Código</th>
                                <th scope="col" class="px-4 py-2 font-bold uppercase text-xs">Asignatura</th>
                                <th scope="col" class="px-4 py-2 font-bold uppercase text-xs text-center w-20">Grupo</th>
                                <th scope="col" class="px-4 py-2 font-bold uppercase text-xs text-center w-24">Créditos</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr v-for="detalle in matricula.detalles" :key="detalle.id">
                                <td class="px-4 py-3 print:py-1 font-mono text-xs text-gray-700">{{ detalle.grupo.curso.codigo }}</td>
                                <td class="px-4 py-3 print:py-1 font-bold text-gray-900 uppercase">{{ detalle.grupo.curso.nombre }}</td>
                                <td class="px-4 py-3 print:py-1 text-center">
                                    <span class="font-black">{{ detalle.grupo.letra }}</span>
                                </td>
                                <td class="px-4 py-3 print:py-1 text-center font-bold">{{ detalle.grupo.curso.creditos }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50 font-black print:bg-white">
                            <tr>
                                <td colspan="3" class="px-4 py-3 print:py-2 text-right uppercase text-xs text-gray-600">Total Créditos Matriculados:</td>
                                <td class="px-4 py-3 print:py-2 text-center text-lg print:text-base text-slate-900">{{ matricula.total_creditos }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-24 pt-8 print:mt-12 print:pt-4 grid grid-cols-2 gap-8 text-center text-sm font-bold text-gray-600 hidden print:grid break-inside-avoid">
                    <div>
                        <div class="w-48 mx-auto border-t border-gray-800 pt-2">Firma del Estudiante</div>
                    </div>
                    <div>
                        <div class="w-48 mx-auto border-t border-gray-800 pt-2">Sello y Firma OTI</div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style>
@media print {
    html, body {
        height: auto;
        min-height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    @page {
        margin: 1cm;
    }
}
</style>
