<script setup>
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import { createReview, fetchRecipe } from '../api'

const route = useRoute()
const recipe = ref(null)
const loading = ref(false)
const error = ref('')
const formMessage = ref('')

const form = ref({
  author_name: '',
  rating: 5,
  comment: '',
})

async function loadRecipe() {
  loading.value = true
  error.value = ''
  try {
    recipe.value = await fetchRecipe(route.params.id)
  } catch {
    error.value = 'Recipe could not be loaded.'
  } finally {
    loading.value = false
  }
}

async function submitReview() {
  if (!recipe.value) return
  formMessage.value = ''

  try {
    await createReview({
      recipe_id: recipe.value.id,
      author_name: form.value.author_name,
      rating: Number(form.value.rating),
      comment: form.value.comment,
    })

    form.value.author_name = ''
    form.value.rating = 5
    form.value.comment = ''
    formMessage.value = 'Review submitted.'
    await loadRecipe()
  } catch {
    formMessage.value = 'Failed to submit review.'
  }
}

onMounted(loadRecipe)
</script>

<template>
  <section>
    <p v-if="loading" class="muted">Loading recipe...</p>
    <p v-if="error" class="error">{{ error }}</p>

    <article v-if="recipe" class="detail">
      <img :src="recipe.image_url" :alt="recipe.title" class="detail-image" />
      <div>
        <p class="badge">{{ recipe.category }}</p>
        <h1>{{ recipe.title }}</h1>
        <p>{{ recipe.description }}</p>
        <p class="muted">Cook time: {{ recipe.cook_time_minutes }} minutes · Servings: {{ recipe.servings }}</p>

        <h2>Ingredients</h2>
        <ul>
          <li v-for="item in recipe.ingredients" :key="item">{{ item }}</li>
        </ul>

        <h2>Instructions</h2>
        <ol>
          <li v-for="step in recipe.instructions" :key="step">{{ step }}</li>
        </ol>
      </div>
    </article>

    <section v-if="recipe" class="review-block">
      <h2>Reviews</h2>
      <p v-if="!recipe.reviews?.length" class="muted">No reviews yet.</p>
      <article v-for="review in recipe.reviews" :key="review.id" class="review-item">
        <strong>{{ review.author_name }}</strong>
        <span> · {{ review.rating }}/5</span>
        <p>{{ review.comment }}</p>
      </article>

      <h3>Add your review</h3>
      <form class="review-form" @submit.prevent="submitReview">
        <input v-model="form.author_name" type="text" placeholder="Your name" required />
        <select v-model="form.rating" required>
          <option v-for="star in [5, 4, 3, 2, 1]" :key="star" :value="star">{{ star }} stars</option>
        </select>
        <textarea v-model="form.comment" placeholder="Your feedback" rows="4" required />
        <button class="button" type="submit">Submit review</button>
      </form>
      <p class="muted">{{ formMessage }}</p>
    </section>
  </section>
</template>
