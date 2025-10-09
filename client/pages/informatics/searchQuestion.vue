<template>
  <div class="SearchQuestion">
    <div class="SearchQuestion__top">
      <input type="text" v-model="query" @input="search" />
    </div>
    <div class="SearchQuestion__answers">
      <div v-for="question in questions">
        {{ question.title }}
      </div>
    </div>
  </div>
</template>
<script lang="ts" setup>
  import { ref } from "vue";
  import {useApi} from "~/composables/useApi";
  import type {InformaticsQuestion} from "~/types/Informatics";

  const timeoutId = ref<ReturnType<typeof setTimeout> | null>(null);
  const query = ref<string>('');
  const questions = ref<InformaticsQuestion[]>([]);

  function search() {
    if (timeoutId.value) {
      clearTimeout(timeoutId.value);
    }

    timeoutId.value = setTimeout(async () => {
      const { data } = await useApi<InformaticsQuestion[]>(`/informaticsTest/questions?title=${query.value.trim()}`);
      questions.value = data;
    }, 800);
  }
</script>
<style lang="scss" scoped>
</style>