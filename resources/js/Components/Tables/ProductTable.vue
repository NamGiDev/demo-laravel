<script setup lang="ts">
import { Link } from "@inertiajs/vue3";

// 1. Definición de Tipos de Productos (Coincide con tu migración)
interface Product {
    id: number;
    nombre: string; // Ajustado a 'nombre'
    precio: number; // Decimales son manejados como 'number' en TS
    descripcion: string; // Ajustado a 'descripcion'
    created_at: string;
    updated_at: string;
}

// 2. Definición de Tipos de Paginación (para Inertia/Laravel)
interface PaginationLinks {
    url: string | null;
    label: string;
    active: boolean;
}

// 3. Definición de las Props del Componente
interface Props {
    productos: {
        data: Product[]; // La lista actual de productos
        links: PaginationLinks[]; // Links de paginación
        current_page: number;
        last_page: number;
        total: number; // Número total de registros
    };
}
const props = defineProps<Props>();

// 4. Lógica para Eliminar un Producto
const deleteProduct = (product: Product) => {
    if (
        confirm(
            `¿Estás seguro de que deseas eliminar el producto: ${product.nombre} (ID: ${product.id})? Esta acción no se puede deshacer.`
        )
    ) {
        // Usa Link.delete de Inertia para enviar la petición DELETE a Laravel
        // Se espera que la ruta 'productos.destroy' exista y maneje la eliminación.
        Link.delete(route("productos.destroy", product.id), {
            preserveScroll: true, // Mantiene la posición del scroll después de la recarga
            onSuccess: () => {
                // Opcional: Mostrar un mensaje de éxito (si tienes lógica de Flash Messages)
            },
        });
    }
};
</script>

<template>
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                        ID
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                        Nombre
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                        Precio
                    </th>
                    <th
                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                        Descripción
                    </th>
                    <th class="relative px-6 py-3">
                        <span class="sr-only">Acciones</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr v-for="product in props.productos.data" :key="product.id">
                    <td
                        class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
                    >
                        {{ product.id }}
                    </td>
                    <td
                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                    >
                        {{ product.nombre }}
                    </td>
                    <td
                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                    >
                        ${{ product.precio.toFixed(2) }}
                    </td>
                    <td
                        class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"
                    >
                        {{ product.descripcion }}
                    </td>

                    <td
                        class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
                    >
                        <Link
                            :href="route('productos.edit', product.id)"
                            class="text-indigo-600 hover:text-indigo-900 mr-4"
                        >
                            Editar
                        </Link>

                        <button
                            @click="deleteProduct(product)"
                            class="text-red-600 hover:text-red-900"
                        >
                            Eliminar
                        </button>
                    </td>
                </tr>

                <tr v-if="props.productos.data.length === 0">
                    <td
                        colspan="5"
                        class="px-6 py-4 text-center text-gray-500 italic"
                    >
                        No se encontraron productos registrados.
                    </td>
                </tr>
            </tbody>
        </table>

        <div
            v-if="props.productos.links.length > 3"
            class="px-4 py-3 border-t bg-gray-50 flex justify-center"
        >
            <template v-for="(link, key) in props.productos.links" :key="key">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    v-html="link.label"
                    class="px-3 py-1 mx-1 text-sm rounded-md"
                    :class="{
                        'bg-indigo-600 text-white font-bold': link.active,
                        'text-gray-700 hover:bg-gray-200': !link.active,
                    }"
                >
                </Link>
                <span
                    v-else
                    v-html="link.label"
                    class="px-3 py-1 mx-1 text-sm rounded-md text-gray-400"
                ></span>
            </template>
        </div>
    </div>
</template>
