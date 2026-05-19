<template>
  <div class="layout">
    <header class="topbar">
      <div class="brand">Recipe Finder</div>
      <nav class="nav">
        <RouterLink to="/">Home</RouterLink>
        <RouterLink to="/recipes">Recipes</RouterLink>
        <RouterLink to="/about">About</RouterLink>
      </nav>
    </header>

    <main class="page">
      <RouterView />
    </main>
  </div>
</template>
