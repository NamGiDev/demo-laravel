<script setup lang="ts">
import { ref, type Ref } from 'vue';

// Usando tipado explícito (Ref<string>) para mayor claridad
const message: Ref<string> = ref('¡Hola desde Vue 3 y TypeScript en Laravel!');

// Función con parámetros y valor de retorno tipados
const calculateAge = (birthYear: number): number => {
  return new Date().getFullYear() - birthYear;
}
</script>

<template>
  <div class="p-6 bg-green-100 border border-green-400 rounded-lg">
    <h2 class="text-xl font-bold text-green-800">{{ message }}</h2>
    <p class="text-green-700">Mi edad calculada es: {{ calculateAge(1990) }} años.</p>
  </div>
</template>
