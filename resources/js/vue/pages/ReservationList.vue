<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../services/http';

const reservations = ref([]);
const loading = ref(true);
const error = ref('');

function formatDate(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleString('fr-CA');
}

async function loadReservations() {
    loading.value = true;
    error.value = '';

    try {
        const response = await api.get('/reservations');
        reservations.value = response.data.data;
    } catch {
        error.value = 'Impossible de charger les réservations.';
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadReservations());
</script>

<template>
    <h1>Réservations</h1>

    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert" class="spa-error">{{ error }}</p>
    <p v-else-if="reservations.length === 0">Aucune réservation.</p>

    <ul v-else class="spa-list">
        <li v-for="reservation in reservations" :key="reservation.id" class="spa-card">
            <RouterLink :to="{ name: 'reservation', params: { id: reservation.id } }">
                {{ reservation.terrain?.nom_terrain ?? `Réservation #${reservation.id}` }}
            </RouterLink>
            <div class="spa-meta">
                Du {{ formatDate(reservation.date_heure_debut) }}
                au {{ formatDate(reservation.date_heure_fin) }}
                — Statut : {{ reservation.statut }}
            </div>
        </li>
    </ul>
</template>
