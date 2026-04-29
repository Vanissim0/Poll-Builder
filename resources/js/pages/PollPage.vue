<template>
    <div class="stack">
        <div class="section-head">
            <div>
                <p class="section-kicker">Голосование</p>
                <h2>{{ poll?.title || 'Загрузка опроса...' }}</h2>
            </div>
            <RouterLink class="ghost-link" :to="{ name: 'create-poll' }">Создать свой</RouterLink>
        </div>

        <div v-if="isLoading" class="empty-state">
            Загрузка опроса...
        </div>

        <div v-else-if="errorMessage && !poll" class="empty-state empty-state--error">
            {{ errorMessage }}
        </div>

        <template v-else-if="poll">
            <SharePollCard :poll-url="pollUrl" />

            <form v-if="!hasVoted" class="vote-form" @submit.prevent="submitVote">
                <label
                    v-for="option in poll.options"
                    :key="option.id"
                    class="option-card"
                    :class="{ 'option-card--selected': selectedOptionId === option.id }"
                >
                    <input v-model="selectedOptionId" type="radio" name="option" :value="option.id" />
                    <span>{{ option.text }}</span>
                </label>

                <p v-if="errorMessage" class="form-error">{{ errorMessage }}</p>

                <button class="primary-button" type="submit" :disabled="votingStatus === 'submitting'">
                    {{ votingStatus === 'submitting' ? 'Отправляем...' : 'Проголосовать' }}
                </button>
            </form>

            <ResultsList
                v-if="hasVoted"
                :results="results"
                :total-votes="totalVotes"
                :message="errorMessage || 'Результаты доступны сразу после голосования.'"
            />
        </template>
    </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { RouterLink } from 'vue-router';
import { useStore } from 'vuex';
import ResultsList from '../components/ResultsList.vue';
import SharePollCard from '../components/SharePollCard.vue';

const props = defineProps({
    code: {
        type: String,
        required: true,
    },
});

const store = useStore();
const selectedOptionId = ref(null);

const poll = computed(() => store.state.currentPoll);
const results = computed(() => store.state.results);
const hasVoted = computed(() => store.state.hasVoted);
const votingStatus = computed(() => store.state.votingStatus);
const isLoading = computed(() => store.state.isLoading);
const errorMessage = computed(() => store.state.errorMessage);
const totalVotes = computed(() => store.getters.totalVotes);
const pollUrl = computed(() => `${window.location.origin}/poll/${props.code}`);

const loadPoll = async () => {
    selectedOptionId.value = null;

    try {
        await store.dispatch('fetchPoll', props.code);
    } catch {
        //
    }
};

const submitVote = async () => {
    if (!selectedOptionId.value) {
        store.commit('setErrorMessage', 'Выберите вариант ответа.');
        return;
    }

    try {
        await store.dispatch('submitVote', {
            shortCode: props.code,
            optionId: selectedOptionId.value,
        });
    } catch (error) {
        if (error?.response?.status === 409) {
            await loadPoll();
        }
    }
};

onMounted(loadPoll);

watch(
    () => props.code,
    () => {
        loadPoll();
    },
);
</script>
