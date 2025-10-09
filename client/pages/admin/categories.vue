<template>
  <div class="Categories">
    <div v-for="category in categories" :key="category.id" class="Categories__item">
      <div class="Categories__item_title">{{ category.title }}</div>
      <div class="Categories__item_delete" @click="deleteCategory(Number(category.id))">
        <Button variant="warning">Удалить</Button>
      </div>
    </div>
    <div class="Categories__item">
      <div class="Categories__item_title">

      </div>
      <div class="Categories__item_delete" @click="createCategory">
        <Button>Добавить</Button>
      </div>
    </div>
  </div>
</template>
<script lang="ts" setup>
  import {useApi} from "~/composables/useApi";
  import type {InformaticsCategory} from "~/types/Informatics";

  const { data } = await useApi<InformaticsCategory[]>('/informaticsTest/categories');
  const categories = data;

  function deleteCategory(id: number) {

  }

  function createCategory() {

  }
</script>
<style lang="scss" scoped>
  .Categories {


    &__item {
      display: flex;
      margin-bottom: 24px;
      align-items: center;
    }

    &__item_title {
      width: 400px;
    }
  }

</style>