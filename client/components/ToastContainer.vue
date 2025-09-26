<template>
  <div>
    <!-- Контейнеры для разных позиций -->
    <div v-for="position in positions" :key="position" :class="['toast-container', `toast-container--${position}`]">
      <TransitionGroup name="toast" tag="div">
        <div
            v-for="toast in getToastsByPosition(position)"
            :key="toast.id"
            :class="['toast', `toast--${toast.type}`]"
            @click="toast.dismissible && dismiss(toast.id)"
        >
          <div class="toast__content">
            <span class="toast__message">{{ toast.message }}</span>
            <button
                v-if="toast.dismissible"
                class="toast__close"
                @click.stop="dismiss(toast.id)"
            >
              ×
            </button>
          </div>
        </div>
      </TransitionGroup>
    </div>
  </div>
</template>

<script setup lang="ts">
import type { Toast, ToastPosition } from '~/types/Toast'

const toast = useToast()
const toasts = toast.toasts
const dismiss = toast.dismiss

const positions: ToastPosition[] = [
  'top-right', 'top-left', 'top-center',
  'bottom-right', 'bottom-left', 'bottom-center'
]

const getToastsByPosition = (position: ToastPosition) => {
  return toasts.value.filter((toast: Toast) => toast.position === position)
}
</script>

<style lang="scss" scoped>
@import "@/assets/scss/variables";

// Базовые стили для контейнеров
.toast-container {
  position: fixed;
  z-index: 1000;
  display: flex;
  gap: 10px;
  max-width: 400px;
  pointer-events: none;

  // Отключаем pointer-events для контейнера, но включаем для тостов
  .toast {
    pointer-events: auto;
  }
}

// Позиционирование
.toast-container--top-right {
  top: 20px;
  right: 20px;
  flex-direction: column;
  align-items: flex-end;
}

.toast-container--top-left {
  top: 20px;
  left: 20px;
  flex-direction: column;
  align-items: flex-start;
}

.toast-container--top-center {
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  flex-direction: column;
  align-items: center;
}

.toast-container--bottom-right {
  bottom: 20px;
  right: 20px;
  flex-direction: column;
  align-items: flex-end;
}

.toast-container--bottom-left {
  bottom: 20px;
  left: 20px;
  flex-direction: column;
  align-items: flex-start;
}

.toast-container--bottom-center {
  bottom: 20px;
  left: 50%;
  transform: translateX(-50%);
  flex-direction: column;
  align-items: center;
}

// Стили для тостов
.toast {
  padding: 12px 16px;
  border-radius: 8px;
  box-shadow: var(--shadow-medium);
  cursor: pointer;
  transition: all 0.3s ease;
  border-left: 4px solid transparent;
  min-width: 300px;
  max-width: 500px;

  &--default {
    background-color: var(--background-primary);
    color: var(--text-primary);
    border-left-color: var(--primary-color);
  }

  &--success {
    background-color: $success-color;
    color: $text-light;
  }

  &--error {
    background-color: $error-color;
    color: $text-light;
  }

  &--warning {
    background-color: var(--warning-color);
    color: var(--text-primary);
  }

  &--info {
    background-color: var(--info-color);
    color: var(--text-light);
  }

  &:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-heavy);
  }
}

.toast__content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}

.toast__message {
  flex: 1;
  font-size: 14px;
  line-height: 1.4;
}

.toast__close {
  background: none;
  border: none;
  font-size: 20px;
  cursor: pointer;
  padding: 0;
  width: 24px;
  height: 24px;
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0.7;
  transition: opacity 0.2s ease;

  &:hover {
    opacity: 1;
  }
}

// Анимации для разных позиций
.toast-enter-active,
.toast-leave-active {
  transition: all 0.3s ease;
}

// Анимации для верхних позиций
.toast-container--top-right .toast-enter-from,
.toast-container--top-right .toast-leave-to {
  opacity: 0;
  transform: translateX(100%);
}

.toast-container--top-left .toast-enter-from,
.toast-container--top-left .toast-leave-to {
  opacity: 0;
  transform: translateX(-100%);
}

.toast-container--top-center .toast-enter-from,
.toast-container--top-center .toast-leave-to {
  opacity: 0;
  transform: translateY(-100%);
}

// Анимации для нижних позиций
.toast-container--bottom-right .toast-enter-from,
.toast-container--bottom-right .toast-leave-to {
  opacity: 0;
  transform: translateX(100%);
}

.toast-container--bottom-left .toast-enter-from,
.toast-container--bottom-left .toast-leave-to {
  opacity: 0;
  transform: translateX(-100%);
}

.toast-container--bottom-center .toast-enter-from,
.toast-container--bottom-center .toast-leave-to {
  opacity: 0;
  transform: translateY(100%);
}

.toast-move {
  transition: transform 0.3s ease;
}

// Адаптивность
@media (max-width: 768px) {
  .toast-container {
    max-width: 90%;

    &.toast-container--top-right,
    &.toast-container--top-left,
    &.toast-container--bottom-right,
    &.toast-container--bottom-left {
      left: 5%;
      right: 5%;
      transform: none;
      align-items: center;
    }
  }

  .toast {
    min-width: auto;
    max-width: none;
    width: 100%;
    padding: 10px 12px;
  }
}
</style>