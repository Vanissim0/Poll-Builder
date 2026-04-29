<template>
    <div class="option-field">
        <input
            :value="modelValue"
            type="text"
            maxlength="50"
            :placeholder="`Вариант ${index + 1}`"
            @input="$emit('update:modelValue', $event.target.value)"
        />
        <button v-if="canRemove" class="icon-button" type="button" @click="$emit('remove')">Удалить</button>
    </div>
</template>

<script setup>
defineProps({
    modelValue: {
        type: String,
        required: true,
    },
    index: {
        type: Number,
        required: true,
    },
    canRemove: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['remove', 'update:modelValue']);
</script>
