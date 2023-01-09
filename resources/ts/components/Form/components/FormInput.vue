<script setup lang="ts">
    const props = defineProps<{
        modelValue: string
        type?: string
        placeholder?: string
        hasError?: boolean
    }>()

    const emit = defineEmits(['update:modelValue'])

    const updateValue = (event: InputEvent) => {
        console.log(event)
        emit('update:modelValue', event.target.value)
    }
</script>

<template>
    <input
        :type="props.type"
        :placeholder="props.placeholder"
        class="daisy-input daisy-input-bordered w-full"
        :class="{ 'daisy-input-error': !!props.hasError }"
        :value="modelValue"
        @input="updateValue"
    />
</template>
