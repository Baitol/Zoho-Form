<script setup>
const props = defineProps(["text"]);
</script>
<template>
  <span class="error mb-2">
    {{ text }}
  </span>
</template>
<style scoped>
.error {
  color: red;
  font-size: 0.9rem;
}
</style>