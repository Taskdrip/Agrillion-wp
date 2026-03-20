# Agrillion Global Platform

## Overview

Full-stack global agribusiness platform for Agrillion Global LLC — a commodity trading, procurement, import/export, and consultancy company. Buyers, suppliers, and admins interact through role-based dashboards.

## Stack

- **Monorepo tool**: pnpm workspaces
- **Node.js version**: 24
- **Package manager**: pnpm
- **TypeScript version**: 5.9
- **Frontend**: React + Vite + Tailwind CSS (artifacts/agrillion-global)
- **API framework**: Express 5 (artifacts/api-server)
- **Database**: PostgreSQL + Drizzle ORM
- **Auth**: JWT via jsonwebtoken, passwords hashed with Node.js crypto scrypt
- **Validation**: Zod (`zod/v4`), `drizzle-zod`
- **API codegen**: Orval (from OpenAPI spec)
- **Build**: esbuild (CJS bundle)

## Structure

```text
artifacts-monorepo/
├── artifacts/
│   ├── agrillion-global/    # React + Vite frontend (served at /)
│   │   ├── public/logo.jpeg # Company logo
│   │   ├── public/images/   # Generated hero/auth background images
│   │   └── src/
│   │       ├── contexts/auth-context.tsx  # JWT auth context
│   │       ├── components/ui/core.tsx     # Custom UI components (Button, Dialog, Table, etc.)
│   │       ├── pages/public/              # Landing, Marketplace
│   │       ├── pages/auth/               # Login, Register
│   │       └── pages/dashboard/          # Admin, Buyer, Supplier dashboards
│   └── api-server/           # Express API server (served at /api)
│       └── src/
│           ├── lib/auth.ts   # JWT sign/verify, password hash, auth middleware
│           └── routes/       # auth, users, commodities, rfqs, procurement, contacts
├── lib/
│   ├── api-spec/openapi.yaml  # Full OpenAPI 3.1 spec (single source of truth)
│   ├── api-client-react/      # Generated React Query hooks
│   ├── api-zod/               # Generated Zod schemas
│   └── db/src/schema/         # Drizzle ORM schema (users, commodities, rfqs, procurement, contacts)
└── scripts/
```

## Database Schema

- `users` — id, name, email, password_hash, role (admin/buyer/supplier), created_at
- `commodities` — id, name, description, price_per_ton, quantity, location, image_url, status, supplier_id, created_at
- `rfqs` — id, user_id, product, quantity, destination, budget, status, notes, created_at
- `procurement_requests` — id, user_id, product, specifications, budget, delivery_country, status, created_at
- `contacts` — id, name, email, company, subject, message, created_at

## Admin Access

Default admin user: admin@agrillion.com / admin123

## Features

1. **Public Landing Page** — Hero, About, Services, Global Reach, Contact form
2. **Commodity Marketplace** — Public listing of Cocoa, Cashew, Sesame, Ginger, Palm Oil
3. **Auth System** — JWT login/register with roles: admin, buyer, supplier
4. **Buyer Dashboard** — Browse commodities, submit RFQs, procurement requests, view statuses
5. **Supplier Dashboard** — Add commodity listings, track submission statuses
6. **Admin Dashboard** — Manage all users, listings, RFQs, procurement requests, contacts

## API Endpoints

- `POST /api/auth/register` — Create account (buyer/supplier)
- `POST /api/auth/login` — Get JWT token
- `GET /api/auth/me` — Current user (auth required)
- `GET/DELETE /api/users` — Manage users (admin only)
- `GET/POST/PUT/DELETE /api/commodities` — Commodity CRUD
- `GET/POST /api/rfqs` — RFQ management
- `PUT /api/rfqs/:id/status` — Update RFQ status (admin)
- `GET/POST /api/procurement` — Procurement requests
- `PUT /api/procurement/:id/status` — Update procurement status (admin)
- `GET/POST /api/contacts` — Contact form leads

## TypeScript & Composite Projects

Every package extends `tsconfig.base.json` which sets `composite: true`. The root `tsconfig.json` lists all lib packages as project references.

## Root Scripts

- `pnpm run build` — runs `typecheck` first, then recursively runs `build` in all packages
- `pnpm run typecheck` — runs `tsc --build --emitDeclarationOnly` using project references
- `pnpm --filter @workspace/api-spec run codegen` — regenerate API client from OpenAPI spec
- `pnpm --filter @workspace/db run push` — push schema changes to PostgreSQL
