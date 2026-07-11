<template>
  <div class="admin1-layout">
    <aside>Admin1 Sidebar</aside>
    <main><slot /></main>
  </div>
</template>

<script setup>
// Minimal Admin1Layout
</script>

<style scoped>
.admin1-layout { display: flex; }
aside { width: 200px; }
main { flex: 1; padding: 16px; }
</style>
