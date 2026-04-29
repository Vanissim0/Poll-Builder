import { createRouter, createWebHistory } from 'vue-router';
import CreatePollPage from '../pages/CreatePollPage.vue';
import PollPage from '../pages/PollPage.vue';

const router = createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: '/',
            redirect: '/create',
        },
        {
            path: '/create',
            name: 'create-poll',
            component: CreatePollPage,
        },
        {
            path: '/poll/:code',
            name: 'poll',
            component: PollPage,
            props: true,
        },
    ],
});

export default router;
