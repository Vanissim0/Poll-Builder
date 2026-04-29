import { createStore } from 'vuex';
import axios from 'axios';

const api = axios.create({
    headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
    },
});

export default createStore({
    state: () => ({
        currentPoll: null,
        results: [],
        votingStatus: 'idle',
        hasVoted: false,
        isLoading: false,
        errorMessage: '',
    }),
    mutations: {
        setCurrentPoll(state, poll) {
            state.currentPoll = poll;
        },
        setResults(state, results) {
            state.results = results;
        },
        setVotingStatus(state, status) {
            state.votingStatus = status;
        },
        setHasVoted(state, value) {
            state.hasVoted = value;
        },
        setLoading(state, value) {
            state.isLoading = value;
        },
        setErrorMessage(state, message) {
            state.errorMessage = message;
        },
        resetPollState(state) {
            state.currentPoll = null;
            state.results = [];
            state.votingStatus = 'idle';
            state.hasVoted = false;
            state.isLoading = false;
            state.errorMessage = '';
        },
    },
    actions: {
        async createPoll(_, payload) {
            const { data } = await api.post('/api/polls', payload);
            return data;
        },
        async fetchPoll({ commit }, shortCode) {
            commit('resetPollState');
            commit('setLoading', true);

            try {
                const { data } = await api.get(`/api/polls/${shortCode}`);

                commit('setCurrentPoll', data.poll);
                commit('setHasVoted', Boolean(data.has_voted));
                commit('setResults', data.results ?? []);
                commit('setVotingStatus', data.has_voted ? 'completed' : 'ready');
                commit('setErrorMessage', '');
            } catch (error) {
                commit('setVotingStatus', 'error');
                commit(
                    'setErrorMessage',
                    error?.response?.status === 404
                        ? 'Опрос не найден.'
                        : 'Не удалось загрузить опрос.',
                );
                throw error;
            } finally {
                commit('setLoading', false);
            }
        },
        async submitVote({ commit }, { shortCode, optionId }) {
            commit('setVotingStatus', 'submitting');
            commit('setErrorMessage', '');

            try {
                const { data } = await api.post(`/api/polls/${shortCode}/vote`, {
                    option_id: optionId,
                });

                commit('setHasVoted', Boolean(data.has_voted));
                commit('setResults', data.results ?? []);
                commit('setVotingStatus', 'completed');
                return data;
            } catch (error) {
                const status = error?.response?.status;

                commit('setVotingStatus', status === 409 ? 'completed' : 'ready');
                commit(
                    'setErrorMessage',
                    status === 409
                        ? 'С этого IP уже голосовали в этом опросе.'
                        : error?.response?.data?.message || 'Не удалось отправить голос.',
                );
                throw error;
            }
        },
    },
    getters: {
        totalVotes: (state) => state.results.reduce((sum, result) => sum + result.count, 0),
    },
});
