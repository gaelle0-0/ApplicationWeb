<script setup>
import SessionStatus from "./components/SessionStatus.vue";
</script>

<template>
    <nav>
        <RouterLink :to="{ name: 'animaux' }">Animaux</RouterLink>
        <a href="/">Retour au site</a>
        <SessionStatus />
    </nav>

    <main>
        <RouterView />
    </main>
</template>
