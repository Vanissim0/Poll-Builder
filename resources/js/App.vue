<template>
    <main class="shell">
        <section class="hero">
            <div class="hero__copy">
                <p class="eyebrow">Vue 3 + Laravel</p>
                <h1>Быстрый опросник с короткими ссылками</h1>
                <p class="lede">
                    Создавайте публичные опросы, отправляйте ссылку и сразу показывайте результаты после
                    голосования.
                </p>
            </div>

            <div class="hero__rail">
                <article class="metric-card">
                    <span>Формат</span>
                    <strong>SPA</strong>
                    <p>Создание, голосование и просмотр результатов без лишних экранов.</p>
                </article>
                <article class="metric-card">
                    <span>Ограничение</span>
                    <strong>1 IP = 1 голос</strong>
                    <p>Повторное голосование на одном опросе блокируется на бэкенде.</p>
                </article>
            </div>
        </section>

        <section class="panel">
            <RouterView />
        </section>
    </main>
</template>

<script setup>
import { RouterView } from 'vue-router';
</script>
