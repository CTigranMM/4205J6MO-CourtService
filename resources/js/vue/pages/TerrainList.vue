<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../services/http';

const terrains = ref([]);
const isAdmin = ref(false);
const loading = ref(true);
const error = ref('');
const togglingId = ref(null);

async function loadData() {
    loading.value = true;
    error.value = '';

    try {
        const [terrainsRes, meRes] = await Promise.all([
            api.get('/terrains'),
            api.get('/me').catch(() => null),
        ]);

        terrains.value = terrainsRes.data.data ?? [];
        isAdmin.value = Boolean(meRes?.data?.user?.is_admin);
    } catch {
        error.value = 'Impossible de charger les terrains.';
    } finally {
        loading.value = false;
    }
}

async function toggleMaintenance(terrain) {
    togglingId.value = terrain.id;
    error.value = '';

    try {
        const response = await api.patch(`/terrains/${terrain.id}/maintenance`);
        const updated = response.data.data;
        const idx = terrains.value.findIndex((t) => t.id === terrain.id);
        if (idx !== -1) {
            terrains.value[idx] = updated;
        }
    } catch {
        error.value = 'Impossible de modifier le statut de maintenance.';
    } finally {
        togglingId.value = null;
    }
}

onMounted(() => loadData());
</script>

<template>
    <h1>Terrains</h1>

    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert" class="spa-error">{{ error }}</p>
    <p v-else-if="terrains.length === 0">Aucun terrain.</p>

    <ul v-else class="spa-list">
        <li v-for="terrain in terrains" :key="terrain.id" class="spa-card" style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
            <div>
                <strong>{{ terrain.nom_terrain }}</strong>
                <div class="spa-meta">
                    {{ terrain.surface }} — {{ terrain.emplacement }}
                </div>
                <div class="spa-meta">
                    Statut :
                    <span :style="{ color: terrain.en_maintenance ? '#b91c1c' : '#15803d', fontWeight: 600 }">
                        {{ terrain.en_maintenance ? 'En maintenance' : 'Disponible' }}
                    </span>
                </div>
            </div>

            <button
                v-if="isAdmin"
                type="button"
                :disabled="togglingId === terrain.id"
                @click="toggleMaintenance(terrain)"
                style="padding: 0.45rem 0.9rem; border-radius: 9999px; border: 1px solid #cbd5e1; background: #ffffff; cursor: pointer; font-weight: 500;"
            >
                {{ terrain.en_maintenance ? 'Débloquer' : 'Bloquer pour maintenance' }}
            </button>
        </li>
    </ul>
</template>
