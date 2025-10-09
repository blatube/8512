<template>
  <div class="Informatics">
    <QuestionCard title="Выберите темы для теста:">
      <template #content>
        <CheckboxInput v-for="category in data"
                       v-model="selectedCheckboxValues[category.id]"
                       :label="`${category.title}  (${category.count})`"
                       :key="category.id"
        />
      </template>
      <template #footer>
        <div>
          <Button label="Тренировка" @click="toTest" :disabled="!selectedIds.length" />
        </div>
      </template>
    </QuestionCard>
  </div>
</template>
<script setup lang="ts">
  import {useApi} from "~/composables/useApi";
  import type { InformaticsCategory } from "~/types/Informatics";
  import CheckboxInput from "~/components/input/CheckboxInput.vue";
  import {computed, ref} from "vue";
  import {getTrueNumbers} from "~/lib/rest";

  const selectedCheckboxValues = ref<Record<string, boolean>>({});
  const { data } = await useApi<InformaticsCategory[]>('/informaticsTest/categories?withCounters');
  data.forEach((category: InformaticsCategory) => {
    selectedCheckboxValues.value[category.id] = false;
  });

  const selectedIds = computed(() => {
    return getTrueNumbers(selectedCheckboxValues.value);
  });

  function toTest() {
    navigateTo({
      path: '/informatics/test',
      query: {
        'id[]': selectedIds.value,
      }
    });
  }

</script>
<style scoped lang="scss">

</style>