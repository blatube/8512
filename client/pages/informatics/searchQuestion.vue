<template>
  <div class="SearchQuestion">

    <QuestionCard>
      <template #header>
        <div class="SearchQuestion__top">
          <input type="text" v-model="query" @input="search" placeholder="Миним 4 символа" />
        </div>
      </template>
      <template #content>
        <div class="SearchQuestion__answers">
          <div v-for="question in questions" class="SearchQuestion__variant">
            <h3>{{ question.title }}</h3>
            <div>
              <ol>
                <li v-for="option in question.options"
                    class="SearchQuestion__answer"
                    :class="{'SearchQuestion__answer--correct':  question.answers.includes(option.value)}"
                >{{ option.label }}</li>
              </ol>
            </div>
          </div>
        </div>
      </template>
    </QuestionCard>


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
    if (query.value.trim().length < 4) {
      return true;
    }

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
  .SearchQuestion {


    &__top input {
      padding: 6px 12px;
      border-radius: 4px;
      border: 1px solid gray;
      font-size: 14px;
      width: 100%;
    }

    h3 {
      margin-bottom: 6px;
    }

    ol {
      margin-left: 16px;
    }

    &__variant {
      padding: 6px;
      border: 1px solid gray;
      margin-bottom: 24px;
      border-radius: 4px;
    }

    &__answer {
      margin-bottom: 6px;
    }

    &__answer--correct {
      font-weight: bold;
      color: green;
    }
  }
</style>