import { createRouter, createWebHistory } from 'vue-router'
import AboutView from '../views/AboutView.vue'
import HomeView from '../views/HomeView.vue'
import RecipeDetailView from '../views/RecipeDetailView.vue'
import RecipesView from '../views/RecipesView.vue'

const routes = [
  {
    path: '/',
    component: HomeView,
    meta: {
      title: 'Recipe Finder | Home',
      description: 'Find easy meal recipes with category filters and user reviews.',
    },
  },
  {
    path: '/recipes',
    component: RecipesView,
    meta: {
      title: 'Recipe Finder | Search Recipes',
      description: 'Search recipes by keyword and category.',
    },
  },
  {
    path: '/recipes/:id',
    component: RecipeDetailView,
    meta: {
      title: 'Recipe Finder | Recipe Details',
      description: 'Read ingredients, instructions and reviews for selected recipe.',
    },
  },
  {
    path: '/about',
    component: AboutView,
    meta: {
      title: 'Recipe Finder | About',
      description: 'About this responsive Vue and Laravel recipe project.',
    },
  },
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.afterEach((to) => {
  document.title = to.meta.title ?? 'Recipe Finder'

  const description = to.meta.description ?? 'Recipe Finder web application'
  let metaTag = document.querySelector('meta[name="description"]')
  if (!metaTag) {
    metaTag = document.createElement('meta')
    metaTag.setAttribute('name', 'description')
    document.head.appendChild(metaTag)
  }
  metaTag.setAttribute('content', description)
})

export default router
