<template>
  <div class="LayoutDefault">
    <main>
      <slot/>
    </main>
  </div>
</template>

<script setup lang="ts">
</script>
<style lang="scss" scoped>
.LayoutDefault {
  display: block;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  padding: 8px 12px;
  margin: 0 auto;
  max-width: 1200px;
  min-height: 50dvh;
  width: 100%;
  box-sizing: border-box;
  overflow: hidden;

  @include mobile {
    max-width: 480px;
    height: 100%;
    padding: 0;
  }
}
</style>