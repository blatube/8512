<template>
  <label class="radio-label">
    <input
        type="radio"
        :checked="modelValue === value"
        @change="$emit('update:modelValue', value)"
        class="radio-input"
        :name="name"
    />
    <span class="radio-custom" :class="{ 'radio-custom--corrected': isCorrected && checkCorrected }"></span>
    <span class="radio-text">{{ label }}</span>
  </label>
</template>

<script setup>
defineProps({
  modelValue: {
    type: [String, Number, Boolean],
    default: ''
  },
  value: {
    type: [String, Number, Boolean],
    required: true
  },
  label: {
    type: String,
    default: ''
  },
  name: {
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
.radio-label {
  display: flex;
  align-items: center;
  cursor: pointer;
  gap: 12px;
  margin-bottom: 16px;

  &:hover {
    .radio-custom {
      border-color: #9ca3af;
      transform: scale(1.05);

      &:has(.radio-input:checked) {
        border-color: #d97706;
        background-color: #fcd34d;
      }
    }
  }
}

.radio-input {
  display: none;

  &:focus {
    + .radio-custom {
      box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.3);
    }
  }

  &:checked {
    + .radio-custom {
      background-color: #fbbf24;
      border-color: #f59e0b;

      &::after {
        opacity: 1;
        transform: scale(1);
      }
    }
  }
}

.radio-custom {
  width: 24px;
  height: 24px;
  border: 3px solid #d1d5db;
  border-radius: 50%;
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
    left: 4px;
    top: 4px;
    width: 10px;
    height: 10px;
    background-color: #1f2937;
    border-radius: 50%;
    transform: translate(-50%, -50%) scale(0);
    opacity: 0;
    transition: all 0.2s ease 0.1s;
  }
}

.radio-text {
  font-size: 16px;
  color: #374151;
  font-weight: 500;
  line-height: 1.4;
}
</style>