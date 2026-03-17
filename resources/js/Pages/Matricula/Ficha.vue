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
            <div class="flex justify-between items-center ocultar-impresion">
                <h2 class="font-bold text-2xl text-gray-800 tracking-tight uppercase">
                    Constancia de Matrícula
                </h2>
                <button @click="imprimirFicha" class="bg-blue-800 hover:bg-blue-700 text-white px-6 py-2 rounded text-sm font-bold uppercase tracking-widest flex items-center gap-2 transition-all shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                    Imprimir / Guardar PDF
                </button>
            </div>
        </template>

        <div class="py-8 bg-gray-100 cont-principal">
            <div id="zona-impresion" class="max-w-4xl mx-auto bg-white p-10 shadow-lg border border-gray-200">

                <div class="text-center border-b-2 border-slate-800 pb-6 mb-8 encabezado-ficha">
                    <h1 class="text-2xl font-black uppercase tracking-widest text-slate-900">Universidad Nacional del Altiplano - Puno</h1>
                    <p class="text-sm font-bold text-gray-600 mt-1 uppercase">Oficina de Tecnologías de Información (OTI)</p>
                    <div class="mt-6 inline-block bg-slate-100 border border-slate-300 px-8 py-2 rounded titulo-periodo">
                        <h2 class="text-lg font-black text-slate-800 uppercase">Ficha Oficial de Matrícula - {{ periodo }}</h2>
                    </div>
                </div>

                <div class="mb-8 grid grid-cols-2 gap-6 text-sm border border-gray-200 p-6 rounded bg-gray-50 datos-estudiante">
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-wider">Apellidos y Nombres</p>
                        <p class="font-bold text-gray-900 uppercase text-base">{{ estudiante.name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-wider">Correo Institucional</p>
                        <p class="font-bold text-gray-900">{{ estudiante.email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-wider">Cohorte / Año de Ingreso</p>
                        <p class="font-bold text-gray-900">{{ estudiante.cohorte }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 uppercase text-xs font-bold tracking-wider">Estado de la Matrícula</p>
                        <p class="font-bold text-emerald-600 uppercase">{{ matricula.estado }}</p>
                    </div>
                </div>

                <div class="mb-10 seccion-tabla">
                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-widest mb-4 border-l-4 border-slate-800 pl-2 titulo-tabla">Asignaturas Inscritas</h3>
                    <table class="min-w-full divide-y divide-gray-300 border border-gray-300 text-sm text-left tabla-cursos">
                        <thead class="bg-slate-800 text-white cabecera-tabla">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-bold uppercase text-xs w-24">Código</th>
                                <th scope="col" class="px-4 py-3 font-bold uppercase text-xs">Asignatura</th>
                                <th scope="col" class="px-4 py-3 font-bold uppercase text-xs text-center w-20">Grupo</th>
                                <th scope="col" class="px-4 py-3 font-bold uppercase text-xs text-center w-24">Créditos</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 cuerpo-tabla">
                            <tr v-for="detalle in matricula.detalles" :key="detalle.id">
                                <td class="px-4 py-3 font-mono text-xs text-gray-700 color-texto">{{ detalle.grupo.curso.codigo }}</td>
                                <td class="px-4 py-3 font-bold text-gray-900 uppercase color-texto">{{ detalle.grupo.curso.nombre }}</td>
                                <td class="px-4 py-3 text-center">
                                    <span class="font-black color-texto">{{ detalle.grupo.letra }}</span>
                                </td>
                                <td class="px-4 py-3 text-center font-bold color-texto">{{ detalle.grupo.curso.creditos }}</td>
                            </tr>
                        </tbody>
                        <tfoot class="bg-gray-50 font-black pie-tabla">
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-right uppercase text-xs text-gray-600 color-texto">Total Créditos Matriculados:</td>
                                <td class="px-4 py-4 text-center text-lg text-slate-900 color-texto">{{ matricula.total_creditos }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="seccion-firmas">
                    <div>
                        <div class="linea-firma">Firma del Estudiante</div>
                    </div>
                    <div>
                        <div class="linea-firma">Sello y Firma OTI</div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
.seccion-firmas {
    margin-top: 6rem;
    padding-top: 2rem;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 2rem;
    text-align: center;
    font-size: 0.875rem;
    font-weight: 700;
    color: #4b5563;
}

.linea-firma {
    width: 14rem;
    margin-left: auto;
    margin-right: auto;
    border-top: 2px solid #1e293b;
    padding-top: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

@media print {
    nav, header, footer, .ocultar-impresion {
        display: none !important;
    }

    body, html, #app, main, .cont-principal {
        background-color: white !important;
        min-height: 0 !important;
        height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    #zona-impresion {
        width: 100% !important;
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border: none !important;
    }

    * {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .color-texto { color: black !important; }

    .encabezado-ficha h1 { font-size: 1.2rem !important; }
    .titulo-periodo { border: 1px solid #000 !important; background: white !important; }
    .datos-estudiante { background: white !important; border: 1px solid #000 !important; padding: 1rem !important; margin-bottom: 1.5rem !important; }

    .titulo-tabla { color: black !important; border-left-color: black !important; }
    .cabecera-tabla { background-color: #f1f5f9 !important; color: black !important; }
    .cabecera-tabla th { color: black !important; border-bottom: 2px solid black !important; }
    .tabla-cursos { border: 1px solid black !important; }
    .pie-tabla { background: white !important; border-top: 2px solid black !important; }

    .seccion-firmas {
        margin-top: 4rem !important;
        padding-top: 0 !important;
        page-break-inside: avoid !important;
        color: black !important;
    }
    .linea-firma { border-top-color: black !important; }

    @page {
        size: A4 portrait;
        margin: 1.5cm;
    }
}
</style>
