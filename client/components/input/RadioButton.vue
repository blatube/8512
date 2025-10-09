<template>
  <div class="RadioButton">
    <label>
      <input type="radio" :name="name" :value="value" />
      <span class="RadioButton__button">{{ label }}</span>
    </label>
  </div>
</template>
<script lang="ts" setup>
defineProps({
  label: {
    type: String,
    default: '',
  },
  name: {
    type: String,
    default: '',
  },
  value: {
    type: String,
    required: true,
  },
})
</script>
<style lang="scss">
  .RadioButton {
    user-select: none;
    display: inline-block;

    & input[type="radio"] {
      display: none;
    }

    &__button {
      display: inline-block;
      padding: 8px 12px;
      border-radius: 4px;
      border: 1px solid $border-color;
      cursor: pointer;
      background-color: $background-secondary;
      @include transition;

      &:hover {
        background-color: $background-primary;
      }
    }

    input[type="radio"]:checked + &__button {
      background-color: $secondary-light;
      color: $text-light;
    }
  }
</style>