<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
// ... (Componentes y props)

// Puedes definir la interfaz de las props que vienen de Laravel aquí
interface Product {
    id: number;
    name: string;
    price: number;
}
interface Props {
  productos: {
    data: Product[];
    // ... datos de paginación
  };
}
defineProps<Props>();

</script>

<template>
  <AppLayout title="Lista de Productos">

    <template #header>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Gestión de Productos</h2>
    </template>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p>Tabla de productos va aquí...</p>
            </div>
        </div>
    </div>
  </AppLayout>
</template>
