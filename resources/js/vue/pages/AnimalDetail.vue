<script setup>
import { ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { api } from '../services/http';

const route = useRoute();
const animal = ref(null);
const loading = ref(true);
const notFound = ref(false);
const errorMessage = ref('');

watch(() => route.params.id, async (id) => {
    loading.value = true;
    animal.value = null;
    notFound.value = false;
    errorMessage.value = '';

    try {
        const response = await api.get(`/animaux/${id}`);
        if (id !== route.params.id) return;
        animal.value = response.data.data;
    } catch (error) {
        if (id !== route.params.id) return;
        notFound.value = error.response?.status === 404;
        if (!notFound.value) {
            errorMessage.value = 'Impossible de charger cet animal.';
        }
    } finally {
        if (id === route.params.id) loading.value = false;
    }
}, { immediate: true });
</script>

<template>
    <p v-if="loading">Chargement...</p>
    <p v-else-if="notFound">Animal introuvable.</p>
    <p v-else-if="errorMessage" role="alert">{{ errorMessage }}</p>

    <article v-else-if="animal">
        <h1>{{ animal.nom }}</h1>
        <p>{{ animal.espece }}</p>
        <p v-if="animal.author">Propriétaire : {{ animal.author.name }}</p>
        <img v-if="animal.image_url" :src="animal.image_url" :alt="animal.nom">
    </article>

    <RouterLink :to="{ name: 'animaux' }">← Retour aux animaux</RouterLink>
</template>