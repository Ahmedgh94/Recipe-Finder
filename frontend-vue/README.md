# Recipe Finder Frontend

Vue 3 frontend for the Recipe Finder project.

## Overview

This app shows recipe cards, recipe details, and reviews from the Laravel API. It is built with Vue 3, Vue Router, and Vite.

## Requirements

- Node.js 20.19+ or 22.12+
- npm
- Backend API running locally

## Setup

Install dependencies:

```bash
npm install
```

If you need a custom API URL, create a `.env` file and set:

```env
VITE_API_BASE_URL=http://127.0.0.1:8000/api
```

## Run

Start the development server:

```bash
npm run dev
```

The frontend will be available at `http://localhost:5173`.

## Build

Create a production build with:

```bash
npm run build
```

## API

The frontend expects the backend API at `http://127.0.0.1:8000/api` by default.

## Testing

There are no automated frontend tests included in this project yet. Use `npm run build` to verify the app compiles correctly.

## Notes

- Open the frontend after starting the backend API.
- The app is designed to be responsive on mobile, tablet, and desktop.
- Vue Devtools can help when checking component state during development.
