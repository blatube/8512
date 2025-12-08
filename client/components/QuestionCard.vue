<template>
  <div class="QuestionCard">
    <div class="QuestionCard__header">
      <slot name="header">
        <Transition name="fade" mode="out-in">
        <h2 v-if="title" class="QuestionCard__title" :key="title">{{ title }}</h2>
        </Transition>
      </slot>
    </div>

    <div class="QuestionCard__content">
      <slot name="content" />
    </div>

    <div class="QuestionCard__footer">
      <slot name="footer" />
    </div>
  </div>
</template>

<script setup lang="ts">
interface Props {
  title?: string
}

defineProps<Props>()
</script>

<style lang="scss" scoped>
@import "@/assets/scss/variables";

.QuestionCard {
  display: flex;
  flex-direction: column;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
  padding: 0;
  margin: 0 auto;
  max-width: 800px;
  width: 100%;
  box-sizing: border-box;
  overflow: hidden;

  @include mobile {
    height: 100%;
  }

  &__header {
    padding: 24px 24px 16px;
    border-bottom: 1px solid #eaeaea;

    @media (max-width: 768px) {
      padding: 20px 16px 12px;
    }

    @media (max-width: 480px) {
      padding: 16px 12px 8px;
    }
  }

  &__title {
    display: flex;
    align-items: flex-end;
    font-size: 1.25rem;
    font-weight: 600;
    line-height: 1.4;
    color: #333333;
    margin: 0;
    word-wrap: break-word;
    min-height: 112px;

    @media (max-width: 768px) {
      font-size: 1.125rem;
      line-height: 1.35;
      min-height: 0;
    }

    @include mobile {
      min-height: 0;
      font-size: 1rem;
      line-height: 1.3;
    }
  }

  &__content {
    min-height: 560px;
    padding: 20px 24px;

    @media (max-width: 768px) {
      padding: 16px 20px;
    }

    @include mobile {
      flex: 1;
      overflow: auto;
      min-height: 0;
      padding: 12px 16px;
    }
  }

  &__footer {
    padding: 16px 24px 24px;
    border-top: 1px solid #f0f0f0;


    @include mobile {
      padding: 8px 16px 48px;
    }

    @media (max-width: 768px) {
      padding: 12px 20px 20px;
    }

  }
}

// Стили для контента (ответов)
:slotted(.answer-option) {
  min-height: 40px;
  height: auto;
  display: flex;
  align-items: center;
  padding: 8px 12px;
  margin-bottom: 8px;
  border: 1px solid #e0e0e0;
  border-radius: 6px;
  background: #fafafa;
  transition: all 0.2s ease;
  box-sizing: border-box;

  &:last-child {
    margin-bottom: 0;
  }

  &:hover {
    background: #f5f5f5;
    border-color: #d0d0d0;
  }

  @media (max-width: 480px) {
    padding: 6px 10px;
    margin-bottom: 6px;
  }
}

:slotted(.answer-option--selected) {
  background: #e3f2fd;
  border-color: #2196f3;
}

:slotted(.answer-option--correct) {
  background: #e8f5e8;
  border-color: #4caf50;
}

:slotted(.answer-option--incorrect) {
  background: #ffebee;
  border-color: #f44336;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>