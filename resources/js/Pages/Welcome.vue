<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
    laravelVersion: {
        type: String,
        required: true,
    },
    phpVersion: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <Head title="Inicio - ERP UNA" />

    <div class="min-h-screen bg-slate-50 flex flex-col font-sans text-slate-900">

        <header class="bg-white border-b border-slate-200 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-slate-800 tracking-tight leading-none">ERP UNA-PUNO</span>
                        <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-widest mt-1">
                            Oficina de Tecnologías de Información
                        </span>
                    </div>
                </div>

                <nav v-if="canLogin" class="flex gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard')"
                        class="text-sm font-medium text-slate-600 hover:text-slate-900 transition-colors"
                    >
                        Ir al Panel (Dashboard)
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="inline-flex items-center justify-center px-4 py-2 bg-slate-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-slate-700 focus:bg-slate-700 active:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 transition ease-in-out duration-150"
                        >
                            Iniciar Sesión
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="inline-flex items-center justify-center px-4 py-2 bg-white border border-slate-300 rounded-md font-semibold text-xs text-slate-700 uppercase tracking-widest shadow-sm hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 disabled:opacity-25 transition ease-in-out duration-150"
                        >
                            Registrarse
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="flex-grow flex items-center justify-center p-6">
            <div class="bg-white border border-slate-200 rounded-lg shadow-sm max-w-2xl w-full p-8 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 mb-6">
                    <svg class="h-8 w-8 text-slate-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347m-15.482 0a50.57 50.57 0 00-2.658-.813A59.905 59.905 0 0112 3.493a59.902 59.902 0 0110.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342M6.75 15a.75.75 0 100-1.5.75.75 0 000 1.5zm0 0v-3.675A55.378 55.378 0 0112 8.443m-7.007 11.55A5.981 5.981 0 006.75 15.75v-1.5" />
                    </svg>
                </div>

                <h1 class="text-2xl font-bold text-slate-800 mb-2">Módulo de Matrículas</h1>
                <p class="text-sm text-slate-500 leading-relaxed mb-6">
                    Plataforma transaccional para la gestión académica. Por favor, inicie sesión con sus credenciales institucionales para acceder a los servicios de inscripción de cursos, visualización de planes de estudio y control administrativo.
                </p>
            </div>
        </main>

        <footer class="bg-white border-t border-slate-200 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">

                <div class="flex flex-col md:flex-row justify-between items-center gap-4">

                    <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-xs font-medium text-slate-400">
                        <span class="text-slate-300 cursor-default select-none hidden md:inline">Recursos Dev:</span>
                        <a href="https://laravel.com/docs" target="_blank" class="hover:text-slate-600 transition-colors">Documentación</a>
                        <a href="https://laracasts.com" target="_blank" class="hover:text-slate-600 transition-colors">Laracasts</a>
                        <a href="https://laravel-news.com" target="_blank" class="hover:text-slate-600 transition-colors">Laravel News</a>
                        <a href="https://forge.laravel.com" target="_blank" class="hover:text-slate-600 transition-colors">Ecosistema</a>
                    </div>

                    <div class="text-xs text-slate-400 font-mono">
                        Laravel v{{ laravelVersion }} &bull; PHP v{{ phpVersion }}
                    </div>
                </div>

            </div>
        </footer>

    </div>
</template>
