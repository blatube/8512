<template>
  <label class="checkbox-label">
    <input
        type="checkbox"
        :checked="modelValue"
        @change="$emit('update:modelValue', $event.target.checked)"
        class="checkbox-input"
    />
    <span class="checkbox-custom" :class="{ 'checkbox-custom--corrected': isCorrected && checkCorrected }"></span>
    <span class="checkbox-text">{{ label }}</span>
  </label>
</template>

<script setup>
defineProps({
  modelValue: {
    type: Boolean,
    default: false
  },
  label: {
    type: String,
    default: ''
  },
  isCorrected: {
    type: Boolean,
    default: false,
  },
  checkCorrected: {
    type: Boolean,
    default: false,
  },
})

defineEmits(['update:modelValue'])
</script>

<style lang="scss" scoped>
.checkbox-label {
  display: flex;
  align-items: center;
  cursor: pointer;
  gap: 12px;
  margin-bottom: 16px;


  @include mobile {
    margin-bottom: 8px;
  }

  &:hover {
    .checkbox-custom {
      border-color: #9ca3af;
      transform: scale(1.05);

      &:has(.checkbox-input:checked) {
        border-color: #d97706;
        background-color: #fcd34d;
      }
    }
  }
}

.checkbox-input {
  display: none;

  &:focus {
    + .checkbox-custom {
      box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.3);
    }
  }

  &:checked {
    + .checkbox-custom {
      background-color: #fbbf24;
      border-color: #f59e0b;

      &::after {
        opacity: 1;
        transform: rotate(45deg) scale(1);
      }
    }
  }
}

.checkbox-custom {
  width: 24px;
  height: 24px;
  border: 3px solid #d1d5db;
  border-radius: 6px;
  position: relative;
  transition: all 0.3s ease;
  background-color: #f9fafb;
  flex-shrink: 0;

  &--corrected {
    border-color: green !important;
  }

  &::after {
    content: '';
    position: absolute;
    left: 5px;
    top: 1px;
    width: 5px;
    height: 10px;
    border: solid #1f2937;
    border-width: 0 3px 3px 0;
    transform: rotate(45deg) scale(0);
    opacity: 0;
    transition: all 0.2s ease 0.1s;
  }
}

.checkbox-text {
  font-size: 16px;
  color: #374151;
  font-weight: 500;
  line-height: 1.4;
}
</style>