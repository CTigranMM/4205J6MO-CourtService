<script setup>
import SessionStatus from './components/SessionStatus.vue';
</script>

<template>
    <nav class="spa-nav">
        <div class="spa-nav-links">
            <a href="/">ServiceCourt (Blade)</a>
            <RouterLink :to="{ name: 'terrains' }">Terrains</RouterLink>
            <RouterLink :to="{ name: 'reservations' }">Réservations</RouterLink>
        </div>
        <SessionStatus />
    </nav>

    <main class="spa-main">
        <RouterView />
    </main>
</template>
