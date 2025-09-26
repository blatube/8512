<template>
  <button
      :class="[
      'base-button',
      `base-button--${variant}`,
      `base-button--${size}`,
      {
        'base-button--disabled': disabled,
        'base-button--loading': loading,
        'base-button--full-width': fullWidth,
        'base-button--icon-only': iconOnly && ($slots.icon || icon)
      }
    ]"
      :disabled="disabled || loading"
      :type="type"
      @click="handleClick"
  >
    <!-- Индикатор загрузки -->
    <span v-if="loading" class="base-button__loading">
      <slot name="loading">
        <span class="base-button__spinner"></span>
      </slot>
    </span>

    <!-- Иконка слева -->
    <span v-if="!loading && (icon || $slots.icon)" class="base-button__icon base-button__icon--left">
      <slot name="icon">
        <span v-html="icon"></span>
      </slot>
    </span>

    <!-- Основной контент -->
    <span v-if="!iconOnly" class="base-button__content">
      <slot>
        {{ label }}
      </slot>
    </span>

    <!-- Иконка справа -->
    <span v-if="!loading && ($slots['icon-right'] || iconRight)" class="base-button__icon base-button__icon--right">
      <slot name="icon-right">
        <span v-html="iconRight"></span>
      </slot>
    </span>
  </button>
</template>

<script setup>
// Props
const props = defineProps({
  // Основные свойства
  label: {
    type: String,
    default: ''
  },
  variant: {
    type: String,
    default: 'primary',
    validator: (value) => ['primary', 'secondary', 'success', 'warning', 'error', 'info', 'text', 'outline'].includes(value)
  },
  size: {
    type: String,
    default: 'medium',
    validator: (value) => ['small', 'medium', 'large'].includes(value)
  },
  type: {
    type: String,
    default: 'button'
  },

  // Состояния
  disabled: {
    type: Boolean,
    default: false
  },
  loading: {
    type: Boolean,
    default: false
  },
  fullWidth: {
    type: Boolean,
    default: false
  },

  // Иконки
  icon: {
    type: String,
    default: ''
  },
  iconRight: {
    type: String,
    default: ''
  },
  iconOnly: {
    type: Boolean,
    default: false
  }
})

// Emits
const emit = defineEmits(['click'])

// Обработчик клика
const handleClick = (event) => {
  if (!props.disabled && !props.loading) {
    emit('click', event)
  }
}
</script>

<style lang="scss" scoped>
@import '~/assets/scss/variables.scss';

.base-button {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
  border: none;
  border-radius: 8px;
  font-family: inherit;
  font-weight: 500;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.3s ease;
  position: relative;
  outline: none;
  line-height: 1;

  // Размеры
  &--small {
    padding: 0.5rem 1rem;
    font-size: 0.875rem;
    min-height: 2rem;

    &.base-button--icon-only {
      padding: 0.5rem;
      width: 2rem;
      height: 2rem;
    }
  }

  &--medium {
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    min-height: 2.5rem;

    &.base-button--icon-only {
      padding: 0.75rem;
      width: 2.5rem;
      height: 2.5rem;
    }
  }

  &--large {
    padding: 1rem 2rem;
    font-size: 1.125rem;
    min-height: 3rem;

    &.base-button--icon-only {
      padding: 1rem;
      width: 3rem;
      height: 3rem;
    }
  }

  // Варианты
  &--primary {
    background: $primary-color;
    color: $text-light;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: $primary-dark;
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }

    &:active:not(.base-button--disabled) {
      transform: translateY(0);
      box-shadow: $shadow-light;
    }
  }

  &--secondary {
    background: $secondary-color;
    color: $text-light;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: $secondary-dark;
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }

    &:active:not(.base-button--disabled) {
      transform: translateY(0);
      box-shadow: $shadow-light;
    }
  }

  &--success {
    background: $success-color;
    color: $text-light;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: darken($success-color, 10%);
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }
  }

  &--warning {
    background: $warning-color;
    color: $text-primary;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: darken($warning-color, 10%);
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }
  }

  &--error {
    background: $error-color;
    color: $text-light;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: darken($error-color, 10%);
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }
  }

  &--info {
    background: $info-color;
    color: $text-light;
    box-shadow: $shadow-light;

    &:hover:not(.base-button--disabled) {
      background: darken($info-color, 10%);
      box-shadow: $shadow-medium;
      transform: translateY(-1px);
    }
  }

  &--text {
    background: transparent;
    color: $primary-color;
    box-shadow: none;

    &:hover:not(.base-button--disabled) {
      background: rgba($primary-color, 0.1);
      transform: none;
    }
  }

  &--outline {
    background: transparent;
    color: $primary-color;
    border: 2px solid $primary-color;
    box-shadow: none;

    &:hover:not(.base-button--disabled) {
      background: $primary-color;
      color: $text-light;
      transform: translateY(-1px);
      box-shadow: $shadow-light;
    }
  }

  // Состояния
  &--disabled {
    background: $background-secondary;
    color: $text-secondary;
    cursor: not-allowed;
    box-shadow: none;
    transform: none !important;

    &.base-button--outline {
      background: transparent;
      border-color: $border-color;
      color: $text-secondary;
    }

    &.base-button--text {
      background: transparent;
      color: $text-secondary;
    }
  }

  &--loading {
    cursor: wait;
    color: transparent;

    .base-button__content,
    .base-button__icon {
      opacity: 0;
    }
  }

  &--full-width {
    width: 100%;
  }

  // Элементы кнопки
  &__loading {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
  }

  &__spinner {
    display: inline-block;
    width: 1rem;
    height: 1rem;
    border: 2px solid transparent;
    border-top: 2px solid currentColor;
    border-radius: 50%;
    animation: spin 1s linear infinite;

    .base-button--small & {
      width: 0.875rem;
      height: 0.875rem;
    }

    .base-button--large & {
      width: 1.125rem;
      height: 1.125rem;
    }
  }

  &__icon {
    display: flex;
    align-items: center;
    justify-content: center;
    transition: opacity 0.3s ease;

    &--left {
      order: -1;
    }

    &--right {
      order: 1;
    }
  }

  &__content {
    transition: opacity 0.3s ease;
  }

  // Адаптация для мобильных
  @media (max-width: $mobile) {
    &--medium {
      padding: 0.875rem 1.25rem;
      font-size: 0.95rem;
    }

    &--large {
      padding: 1rem 1.5rem;
      font-size: 1.05rem;
    }
  }
}

// Анимация спиннера
@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}
</style>