<script setup>
import { onMounted, ref } from "vue";
import { api } from "../services/http";

const animaux = ref([]);
const loading = ref(true);
const error = ref("");

async function loadAnimaux() {
    loading.value = true;
    error.value = "";

    try {
        const response = await api.get("/animaux");
        animaux.value = response.data.data;
    } catch {
        error.value = "Impossible de charger les animaux.";
    } finally {
        loading.value = false;
    }
}

onMounted(() => loadAnimaux());
</script>

<template>
    <h1>Animaux</h1>

    <p v-if="loading">Chargement...</p>
    <p v-else-if="error" role="alert">{{ error }}</p>
    <p v-else-if="animaux.length === 0">Aucun animal.</p>

    <ul v-else>
        <li v-for="animal in animaux" :key="animal.id">
            <RouterLink :to="{ name: 'animal', params: { id: animal.id } }">
                {{ animal.nom }}
            </RouterLink>
            ({{ animal.espece }})
        </li>
    </ul>
</template>
