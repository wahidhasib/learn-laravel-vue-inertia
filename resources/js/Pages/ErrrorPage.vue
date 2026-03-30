<script setup>
import { computed } from 'vue';
const props = defineProps({ status: Number })

const title = computed(() => ({
    404: '404: Page Not Found',
    500: '500: Server Error',
    403: '403: Forbidden',
})[props.status] || 'Error')

const description = computed(() => ({
    404: 'Sorry, the page you are looking for does not exist.',
    500: 'Something went wrong on our servers.',
    403: 'You are forbidden from accessing this page.',
})[props.status] || 'An error occurred.')
</script>

<template>
  <div class="text-center mt-20">
    <h1 class="text-6xl font-bold">{{ title }}</h1>
    <p class="mt-4 text-xl">{{ description }}</p>
  </div>
</template>