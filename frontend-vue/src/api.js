const API_BASE_URL = import.meta.env.VITE_API_BASE_URL ?? 'http://127.0.0.1:8000/api'

async function request(path, options = {}) {
  const response = await fetch(`${API_BASE_URL}${path}`, {
    headers: {
      'Content-Type': 'application/json',
      ...options.headers,
    },
    ...options,
  })

  if (!response.ok) {
    const message = await response.text()
    throw new Error(message || 'Request failed')
  }

  return response.json()
}

export async function fetchRecipes({ query = '', category = '' } = {}) {
  const params = new URLSearchParams()
  if (query) params.set('q', query)
  if (category) params.set('category', category)

  const result = await request(`/recipes?${params.toString()}`)
  return result.data ?? []
}

export function fetchRecipe(id) {
  return request(`/recipes/${id}`)
}

export function fetchCategories() {
  return request('/categories')
}

export function createReview(payload) {
  return request('/reviews', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}
