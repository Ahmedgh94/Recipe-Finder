<script setup>
import { onMounted, ref } from 'vue'
import { fetchCategories, fetchRecipes } from '../api'
import RecipeCard from '../components/RecipeCard.vue'

const categories = ref([])
const recipes = ref([])
const query = ref('')
const category = ref('')
const loading = ref(false)
const error = ref('')

async function loadRecipes() {
  loading.value = true
  error.value = ''
  try {
    recipes.value = await fetchRecipes({ query: query.value, category: category.value })
  } catch {
    error.value = 'Could not load recipes. Check API server.'
  } finally {
    loading.value = false
  }
}

onMounted(async () => {
  try {
    categories.value = await fetchCategories()
  } catch {
    categories.value = []
  }
  await loadRecipes()
})
</script>

<template>
  <section>
    <h1>Recipe search</h1>
    <form class="filters" @submit.prevent="loadRecipes">
      <input v-model="query" type="search" placeholder="Search recipes..." aria-label="Search recipes" />
      <select v-model="category" aria-label="Filter by category">
        <option value="">All categories</option>
        <option v-for="item in categories" :key="item" :value="item">{{ item }}</option>
      </select>
      <button class="button" type="submit">Search</button>
    </form>

    <p v-if="error" class="error">{{ error }}</p>
    <p v-if="loading" class="muted">Loading recipes...</p>

    <div v-if="!loading" class="grid">
      <RecipeCard v-for="recipe in recipes" :key="recipe.id" :recipe="recipe" />
    </div>
  </section>
</template>
