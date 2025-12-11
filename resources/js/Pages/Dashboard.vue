<script setup lang="ts">
import AppLayout from '@/Layouts/AppLayout.vue';
import { defineProps } from 'vue';

// Recibe los datos enviados por el controlador de Laravel
interface Props {
  userName: string;
  posts: Array<any>;
}
const props = defineProps<Props>();
</script>

<template>
  <AppLayout title="Dashboard">
    <div class="py-12">
      <h1>Bienvenido, {{ props.userName }}</h1>
      <p>Tienes {{ props.posts.length }} publicaciones.</p>
    </div>
  </AppLayout>
</template>
