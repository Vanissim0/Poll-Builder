<template>
    <form class="stack" @submit.prevent="submitForm">
        <div class="helper-card">
            <div class="helper-card__pill">1 минута на запуск</div>
            <p>
                Создайте вопрос, добавьте от двух до четырёх вариантов, и приложение сразу откроет
                публичную страницу опроса с короткой ссылкой.
            </p>
        </div>

        <div class="field">
            <label for="title">Название опроса</label>
            <input
                id="title"
                v-model.trim="form.title"
                type="text"
                maxlength="100"
                placeholder="Например: Какой стек выбрать для pet-проекта?"
            />
            <p v-if="errors.title" class="form-error">{{ errors.title }}</p>
        </div>

        <div class="field">
            <div class="field__header">
                <label>Варианты ответа</label>
                <button class="secondary-button" type="button" :disabled="form.options.length >= 4" @click="addOption">
                    Добавить вариант
                </button>
            </div>

            <div class="options-grid">
                <OptionField
                    v-for="(option, index) in form.options"
                    :key="index"
                    v-model="form.options[index]"
                    :index="index"
                    :can-remove="form.options.length > 2"
                    @remove="removeOption(index)"
                />
            </div>

            <p v-if="errors.options" class="form-error">{{ errors.options }}</p>
        </div>

        <p v-if="serverError" class="form-error">{{ serverError }}</p>

        <button class="primary-button" type="submit" :disabled="isSubmitting">
            {{ isSubmitting ? 'Создаём...' : 'Создать' }}
        </button>
    </form>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { useRouter } from 'vue-router';
import { useStore } from 'vuex';
import OptionField from './OptionField.vue';

const router = useRouter();
const store = useStore();

const form = reactive({
    title: '',
    options: ['', ''],
});

const errors = reactive({
    title: '',
    options: '',
});

const isSubmitting = ref(false);
const serverError = ref('');

const addOption = () => {
    if (form.options.length < 4) {
        form.options.push('');
    }
};

const removeOption = (index) => {
    if (form.options.length > 2) {
        form.options.splice(index, 1);
    }
};

const validate = () => {
    errors.title = '';
    errors.options = '';

    const trimmedOptions = form.options.map((option) => option.trim()).filter(Boolean);

    if (form.title.trim().length < 5 || form.title.trim().length > 100) {
        errors.title = 'Название должно быть от 5 до 100 символов.';
    }

    if (trimmedOptions.length < 2 || trimmedOptions.length > 4) {
        errors.options = 'Нужно указать от 2 до 4 непустых вариантов.';
    } else if (trimmedOptions.some((option) => option.length > 50)) {
        errors.options = 'Каждый вариант должен быть не длиннее 50 символов.';
    }

    return !errors.title && !errors.options;
};

const submitForm = async () => {
    serverError.value = '';

    if (!validate()) {
        return;
    }

    isSubmitting.value = true;

    try {
        const payload = {
            title: form.title.trim(),
            options: form.options.map((option) => option.trim()).filter(Boolean),
        };

        const response = await store.dispatch('createPoll', payload);

        await router.push({
            name: 'poll',
            params: { code: response.short_code },
        });
    } catch (error) {
        if (error?.response?.status === 422) {
            const validationErrors = error.response.data.errors || {};
            errors.title = validationErrors.title?.[0] || errors.title;
            errors.options = validationErrors.options?.[0] || validationErrors['options.0']?.[0] || errors.options;
        } else {
            serverError.value = 'Не удалось создать опрос.';
        }
    } finally {
        isSubmitting.value = false;
    }
};
</script>
