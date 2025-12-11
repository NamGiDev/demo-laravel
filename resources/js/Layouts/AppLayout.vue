<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';

// Definimos la interfaz para las props (usamos el título de la página)
interface Props {
  title: string;
}
defineProps<Props>();

// Estado para controlar la visibilidad del menú móvil
const showingNavigationDropdown = ref(false);

// Un ejemplo de datos de navegación
const navLinks = [
    { name: 'Dashboard', route: 'dashboard' },
    { name: 'Productos', route: 'productos.index' }, // Usamos el nombre de la ruta de Laravel
    { name: 'Usuarios', route: 'users.index' },
];

</script>

<template>
    <Head :title="title" />

    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white border-b border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <Link :href="route('dashboard')">
                                <span class="text-xl font-semibold text-indigo-600">APP LOGO</span>
                            </Link>
                        </div>

                        <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                            <template v-for="link in navLinks" :key="link.name">
                                <Link :href="route(link.route)" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                      :class="{ 'border-indigo-400 text-gray-900': route().current(link.route), 'border-transparent text-gray-500 hover:text-gray-700': !route().current(link.route) }">
                                    {{ link.name }}
                                </Link>
                            </template>
                        </div>
                    </div>

                    </div>
            </div>
        </nav>

        <header v-if="$slots.header" class="bg-white shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>
