import { createRouter, createWebHistory } from 'vue-router';
import TerrainList from './pages/TerrainList.vue';
import ReservationList from './pages/ReservationList.vue';
import ReservationDetail from './pages/ReservationDetail.vue';
import NotFound from './pages/NotFound.vue';

export default createRouter({
    history: createWebHistory('/app/'),
    routes: [
        { path: '/', name: 'terrains', component: TerrainList },
        { path: '/reservations', name: 'reservations', component: ReservationList },
        { path: '/reservations/:id', name: 'reservation', component: ReservationDetail },
        { path: '/:pathMatch(.*)*', component: NotFound },
    ],
});
