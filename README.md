# Short URL Generator

A lightweight URL shortener with a PHP/MySQL backend and a React frontend.

```
.
├── backend/   # PHP API + redirect handler
└── frontend/  # React single-page app (Vite)
```

## Backend (PHP)

### Requirements
- PHP 7.4+ with PDO MySQL extension
- MySQL 5.7+ (or MariaDB equivalent)
- Apache (or any web server that honours `.htaccess`)

### Setup
1. **Install dependencies**  
   Ensure PHP and MySQL are running (WAMP/XAMPP/MAMP all work).

2. **Create the database**
   ```sql
   SOURCE backend/database/schema.sql;
   ```

3. **Configure the app**
   ```bash
   cd backend
   cp config.example.php config.php
   ```
   Update `backend/config.php` with your MySQL credentials, set `base_url`
   to where the backend is served (e.g. `http://localhost/testing/backend`),
   and list any frontend origins in `allowed_origins` (e.g. Vite dev server).

4. **Serve the backend**  
   Point your Apache virtual host (or WAMP site) at the `backend/` directory.  
   Ensure overrides are enabled so `.htaccess` can route `/abc123` codes to `index.php`.

## Frontend (React)

The frontend lives in `frontend/` and is scaffolded with Vite.

### Requirements
- Node.js 18+
- npm (or pnpm/yarn)

### Setup
```bash
cd frontend
npm install
```

To run the dev server (defaults to `http://localhost:5173`):
```bash
npm run dev
```

To produce a production build:
```bash
npm run build
npm run preview
```

Create a `.env` (or `.env.local`) to tell the frontend where the backend lives:
```
VITE_API_BASE_URL=http://localhost/testing/backend
# Optional: public short domain shown to users
VITE_SHORT_BASE_URL=https://short.me
```

## Usage
1. Visit the React app (dev server or deployed build).
2. Paste a long link and click **Shorten**.
3. The app returns a short URL (e.g. `http://localhost/testing/backend/Ab123C`).
4. Visiting that short URL redirects to the original destination immediately.

### API
- `POST /api/shorten.php`

  Request:
  ```json
  { "url": "https://example.com/some/long/path" }
  ```

  Response:
  ```json
  {
    "code": "Ab123C",
    "shortUrl": "http://localhost/testing/backend/Ab123C",
    "originalUrl": "https://example.com/some/long/path"
  }
```

## Notes
- Invalid or empty URLs return a 422 response with an error message.
- Short codes are collision-checked and regenerated if needed.
- For production, consider hardening with rate limiting, auth, and HTTPS.
