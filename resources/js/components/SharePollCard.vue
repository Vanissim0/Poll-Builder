<template>
    <section class="share-card">
        <div class="share-card__content">
            <p class="section-kicker">Публичная ссылка</p>
            <h3>Опрос уже доступен по короткому URL</h3>
            <p class="share-card__text">
                Отправьте ссылку участникам. После перехода они сразу увидят форму голосования.
            </p>
        </div>

        <div class="share-card__actions">
            <div class="share-card__url">{{ pollUrl }}</div>
            <button class="secondary-button secondary-button--strong" type="button" @click="copyLink">
                {{ isCopied ? 'Ссылка скопирована' : 'Скопировать ссылку' }}
            </button>
        </div>
    </section>
</template>

<script setup>
import { ref } from 'vue';

const props = defineProps({
    pollUrl: {
        type: String,
        required: true,
    },
});

const isCopied = ref(false);

const copyLink = async () => {
    try {
        await navigator.clipboard.writeText(props.pollUrl);
        isCopied.value = true;
        window.setTimeout(() => {
            isCopied.value = false;
        }, 1800);
    } catch {
        isCopied.value = false;
    }
};
</script>
