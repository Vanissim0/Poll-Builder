<template>
    <div class="stack">
        <div class="section-head">
            <div>
                <p class="section-kicker">Создание</p>
                <h2>Новый опрос</h2>
            </div>
            <RouterLink class="ghost-link" :to="{ name: 'create-poll' }">Очистить форму</RouterLink>
        </div>

        <CreatePollForm />
    </div>
</template>

<script setup>
import { RouterLink } from 'vue-router';
import CreatePollForm from '../components/CreatePollForm.vue';
</script>
