<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { api } from '../services/http';

const route = useRoute();
const reservation = ref(null);
const loading = ref(true);
const notFound = ref(false);
const errorMessage = ref('');

function formatDate(iso) {
    if (!iso) return '';
    return new Date(iso).toLocaleString('fr-CA');
}

watch(() => route.params.id, async (id) => {
    loading.value = true;
    reservation.value = null;
    notFound.value = false;
    errorMessage.value = '';

    try {
        const response = await api.get(`/reservations/${id}`);
        if (id !== route.params.id) return;
        reservation.value = response.data.data;
    } catch (error) {
        if (id !== route.params.id) return;
        notFound.value = error.response?.status === 404;
        if (!notFound.value) {
            errorMessage.value = 'Impossible de charger cette réservation.';
        }
    } finally {
        if (id === route.params.id) loading.value = false;
    }
}, { immediate: true });
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="notFound">Ressource introuvable.</p>
    <p v-else-if="errorMessage" role="alert" class="spa-error">{{ errorMessage }}</p>
    <article v-else-if="reservation" class="spa-card">
        <h1>{{ reservation.terrain?.nom_terrain ?? `Réservation #${reservation.id}` }}</h1>
        <p v-if="reservation.terrain">
            Surface : {{ reservation.terrain.surface }} — Emplacement : {{ reservation.terrain.emplacement }}
        </p>
        <p>Début : {{ formatDate(reservation.date_heure_debut) }}</p>
        <p>Fin : {{ formatDate(reservation.date_heure_fin) }}</p>
        <p>Statut : {{ reservation.statut }}</p>
        <p v-if="reservation.user">Membre : {{ reservation.user.name }}</p>
        <p>
            <RouterLink :to="{ name: 'reservations' }">← Retour aux réservations</RouterLink>
        </p>
    </article>
</template>
