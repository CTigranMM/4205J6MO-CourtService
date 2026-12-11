import { createRouter, createWebHistory } from 'vue-router';
import ReservationList from './pages/ReservationList.vue';
import ReservationDetail from './pages/ReservationDetail.vue';
import NotFound from './pages/NotFound.vue';

export default createRouter({
    history: createWebHistory('/app/'),
    routes: [
        { path: '/', name: 'reservations', component: ReservationList },
        { path: '/reservations/:id', name: 'reservation', component: ReservationDetail },
        { path: '/:pathMatch(.*)*', component: NotFound },
    ],
});
