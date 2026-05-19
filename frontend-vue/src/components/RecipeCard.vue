<script setup>
defineProps({
  recipe: {
    type: Object,
    required: true,
  },
})
</script>

<template>
  <article class="card">
    <img :src="recipe.image_url" :alt="recipe.title" class="card-image" />
    <div class="card-content">
      <p class="badge">{{ recipe.category }}</p>
      <h3>{{ recipe.title }}</h3>
      <p class="muted">{{ recipe.description }}</p>
      <div class="meta">
        <span>{{ recipe.cook_time_minutes }} min</span>
        <span>⭐ {{ Number(recipe.reviews_avg_rating ?? 0).toFixed(1) }}</span>
      </div>
      <RouterLink :to="`/recipes/${recipe.id}`" class="button">View recipe</RouterLink>
    </div>
  </article>
</template>
