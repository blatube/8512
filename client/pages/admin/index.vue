<template>
  <div class="AdminIndex">
    <div class="AdminIndex__blocks">
      <div class="AdminIndex__block">
        <h4 class="AdminIndex__subtitle">Информатика</h4>
<!--        <div class="AdminIndex__item">-->
<!--          <nuxt-link to="admin/categories" class="AdminIndex__item">-->
<!--            Категории тестов-->
<!--          </nuxt-link>-->
<!--        </div>-->
<!--        <div class="AdminIndex__item">-->
<!--          Вопросы-->
<!--        </div>-->
        <nuxt-link to="admin/addQuestion" class="AdminIndex__item">
          Добавить вопрос(ы)
        </nuxt-link>
      </div>
    </div>
  </div>
</template>
<script lang="ts" setup>

</script>
<style lang="scss" scoped>
  .AdminIndex {

    &__blocks {
      display: flex;
    }

    &__block {
      padding: 6px 12px;
      border-radius: 4px;
      border: 1px solid $border-color;
    }

    &__subtitle {
      margin-bottom: 12px;
    }

    &__item {
      margin-bottom: 6px;
    }
  }
</style>