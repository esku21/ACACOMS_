<template>
  <div class="public-layout">
    <header>Public Header</header>
    <main><slot /></main>
    <footer>Public Footer</footer>
  </div>
</template>

<script setup>
// Minimal PublicLayout
</script>

<style scoped>
.public-layout { padding: 16px; }
</style>
