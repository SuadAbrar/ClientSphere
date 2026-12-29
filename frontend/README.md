# ClientSphere Frontend

Vue 3, TypeScript and Vite foundation for the staff workspace and client portal.

## Prerequisites

Node.js 20.19+ or 22.12+ and npm.

## Setup

From the frontend directory, install dependencies.

```sh
npm install
```

Copy `.env.example` to `.env` and set `VITE_API_BASE_URL` to the API base URL for your environment. The client defaults to `/api` when unset. The foundation does not require a running backend.

## Development

```sh
npm run dev
```

Open the URL printed by Vite. The default route opens the staff dashboard. The sidebar links to the client portal at `/portal`.

## Production

```sh
npm run build
npm run preview
```

The build runs TypeScript checks and writes the production bundle to `dist/`. Configure the hosting server to serve `index.html` for application routes.

## Structure

- `src/assets/styles/` contains global styles and design conventions.
- `src/components/` contains shared UI and branding.
- `src/layouts/` contains independent staff and portal shells.
- `src/navigation.ts` defines navigation and route destinations.
- `src/router/` contains nested routes and redirects.
- `src/stores/` contains application-level Pinia state.
- `src/services/` contains the centralized Axios client.
- `src/views/` contains dashboard, portal and placeholder views.

The module pages are navigation placeholders. Authentication, business workflows and backend integrations are outside this foundation.
