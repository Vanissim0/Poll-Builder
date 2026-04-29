<template>
    <div class="results-card">
        <div class="results-card__head">
            <div>
                <p class="section-kicker">Результаты</p>
                <h3>Итоги голосования</h3>
            </div>
            <span class="results-total">Всего голосов: {{ totalVotes }}</span>
        </div>

        <p class="results-note">{{ message }}</p>

        <ul class="results-list">
            <li v-for="result in results" :key="result.option_id" class="results-item">
                <span>{{ result.option }}</span>
                <strong>{{ result.count }}</strong>
            </li>
        </ul>
    </div>
</template>

<script setup>
defineProps({
    results: {
        type: Array,
        required: true,
    },
    totalVotes: {
        type: Number,
        required: true,
    },
    message: {
        type: String,
        default: '',
    },
});
</script>
