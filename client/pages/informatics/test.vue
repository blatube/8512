<template>
  <div class="InformaticsTest">
    <QuestionCard :title="currentQuestion.title">
      <template #content>
        <div class="InformaticsTest_options">
          <TransitionGroup name="flip" tag="div" class="flip-list">
          <div v-for="option in shuffleOptions" :key="option.label">
            <template v-if="currentQuestion.type === 'single'">
              <RadioInput v-model="selectedRadioValues"
                          :label="option.label"
                          :value="option.value"
                          :is-corrected="currentQuestion.answers.includes(option.value)"
                          :check-corrected="showCorrected"
                          name="kek"
              />
            </template>
            <template v-else>
              <CheckboxInput v-model="selectedCheckboxValues[option.value]"
                             :label="option.label"
                             :is-corrected="currentQuestion.answers.includes(option.value)"
                             :check-corrected="showCorrected"
              />
            </template>
          </div>
          </TransitionGroup>
        </div>
      </template>
      <template #footer>
        <div class="InformaticsTest__footer">
          <Button label="Показать ✓" variant="secondary" @click="checkAnswers" />
          <div class="InformaticsTest__counter">{{ counter }}</div>
          <Button label="Дальше" @click="nextQuestion" />
        </div>
      </template>
    </QuestionCard>
  </div>
</template>
<script setup lang="ts">
  import { shuffleArray, areArraysEqualUnordered } from '@/lib/arrayHelper';
  import { getTrueNumbers } from "~/lib/rest";
  import { useApi } from "~/composables/useApi";
  import type { InformaticsQuestion } from "~/types/Informatics";
  import { computed, ref, watch } from "vue";
  import CheckboxInput from "~/components/input/CheckboxInput.vue";
  import { useToast } from "~/composables/useToast";
  import RadioInput from "~/components/input/RadioInput.vue";

  const route = useRoute();
  const testIds = route.query['id[]'];

  const { error } = useToast();
  const showCorrected = ref(false);

  const { data } = await useApi<InformaticsQuestion[]>('/informaticsTest', {
    params: {
      'id[]': testIds,
    }
  });

  const selectedCheckboxValues = ref<Record<string, boolean>>({});
  const selectedRadioValues = ref<number>(0);

  const currentQuestionNumber = ref(0);
  const shuffleQuestions = shuffleArray<InformaticsQuestion>(data);

  const timerIsCorrected = ref<ReturnType<typeof setTimeout> | null>(null);

  const currentQuestion = computed(() => {
    return shuffleQuestions[currentQuestionNumber.value];
  });

  const shuffleOptions = computed(() => {
    return shuffleArray(currentQuestion.value.options);
  });

  const counter = computed(() => {
    const current = currentQuestionNumber.value + 1;
    const total = shuffleQuestions.length;

    return formatWithZeros(current.toString(), total.toString());
  });

  currentQuestion.value.options.forEach(option => {
    selectedCheckboxValues.value[option.value] = false;
  });

  function checkAnswers() {
    showCorrected.value = true;

    timerIsCorrected.value = setTimeout(() => {
      showCorrected.value = false;
    }, 3000);
  }

  function nextQuestion() {
    let check;

    if (currentQuestion.value.type === 'single') {
      check = selectedRadioValues.value === currentQuestion.value.answers[0];
    } else {
      check = areArraysEqualUnordered(currentQuestion.value.answers, getTrueNumbers(selectedCheckboxValues.value));
    }

    if (check) {
      currentQuestionNumber.value += 1;
    } else {
      error('Error!');
    }
  }

  function formatWithZeros(left: string, right: string) {
    const rightLength = right.length;

    const paddedLeft = left.padStart(rightLength, '0');

    return `${paddedLeft}/${right}`;
  }

  watch(currentQuestion, () => {
    selectedCheckboxValues.value = {};
    selectedRadioValues.value = 0;
    timerIsCorrected.value = null;
    showCorrected.value = false;

    currentQuestion.value.options.forEach(option => {
      selectedCheckboxValues.value[option.value] = false;
    });
  });
</script>

<style scoped lang="scss">
  @import "@/assets/scss/variables";

  .InformaticsTest {
    // ...

    @include mobile {
      height: 100dvh;
    }

    &__footer {
      display: flex;
      align-items: center;
      justify-content: space-between;

      @include mobile {

      }
    }
  }

  .flip-list {
    position: relative;
  }

  .flip-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 16px;
    margin-bottom: 8px;
    background: #f8f9fa;
    border-radius: 8px;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
  }

  .flip-move {
    transition: transform 0.5s;
  }

  .flip-enter-active,
  .flip-leave-active {
    transition: all 0.5s ease;
  }

  .flip-enter-from {
    opacity: 0;
    transform: scale(0.8) translateY(-20px);
  }

  .flip-leave-to {
    opacity: 0;
    transform: scale(1.2) translateY(20px);
  }

  .flip-leave-active {
    position: absolute;
    width: 100%;
  }
</style>