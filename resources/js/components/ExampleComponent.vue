<template>
  <h2>مرحبًا من Vue 3 🎉</h2>
  <button @click="count++">العدّاد: {{ count }}</button>
</template>

<script setup>
import { ref } from 'vue';
const count = ref(0);
</script>
