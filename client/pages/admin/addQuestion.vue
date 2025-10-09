<template>
  <div class="AddQuestion">
    <h2 class="AddQuestion__subtitle">Выберите категорию:</h2>
    <form @submit.prevent="onSubmit">
      <div class="AddQuestion__categories">
        <RadioButton v-for="category in categories"
                     :key="category.id"
                     :label="category.title"
                     name="Category"
                     :value="category.id"
                     class="AddQuestion__category"
        />
      </div>
      <textarea v-model="formData.text" name="Questions" class="AddQuestion__content" />

      <Button label="Отправить" type="submit" />
      <div class="AddQuestion__hint">
        Для ИИ:<br/><br/>
          Преврати в массив json<br/>
          [{<br/>
            title: string //название вопроса,<br/>
            options: {1: option, 2, option} // начиная с единицы и далее<br/>
            answers: [1, 2] // варианты из options<br/>
            type: single | multiple<br/>
          }]
      </div>
    </form>
  </div>
</template>

<script lang="ts" setup>
import { useApi } from "~/composables/useApi";
import type {InformaticsCategory} from "~/types/Informatics";
import RadioButton from "~/components/input/RadioButton.vue";
import { useToast } from "~/composables/useToast";

interface FormData {
  text: string;
}

const { success } = useToast();

const formData = ref<FormData>({
  text: ''
});

const { data } = await useApi<InformaticsCategory[]>('/informaticsTest/categories');
const categories = data;

async function onSubmit(event: Event) {
  event.preventDefault();
  const formElement = event.target as HTMLFormElement;
  const fd = new FormData(formElement);

  try {
    await useApi('/informaticsTest/question', {
      method: 'POST',
      body: fd,
    });
    formData.value.text = '';
    success('Успешно');
  } catch (error) {
    console.error('Ошибка отправки:', error);
  }
}
</script>
<style lang="scss" scoped>
.AddQuestion {

  &__subtitle {
    margin-bottom: 24px;
  }

  &__categories {
    display: flex;
    margin-bottom: 24px;
    flex-wrap: wrap;

    &::after {
      content: "";
      flex: auto;
    }
  }

  &__category {
    margin-bottom: 12px;
    margin-right: 12px;
  }

  &__content {
    width: 100%;
    min-height: 80px;
    border: 1px solid $border-color;
    border-radius: 4px;
  }

  &__hint {
    margin-top: 12px;
    color: $info-color;
  }
}
</style>