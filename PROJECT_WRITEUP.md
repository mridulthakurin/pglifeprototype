# PGLife — Student Accommodation Website

## Project Approach

PGLife is a PHP + MySQL web application that lets students browse, filter, and
shortlist PG (Paying Guest) accommodation listings by city.

### Tech Stack
- **Frontend:** HTML, CSS, Bootstrap, JavaScript
- **Backend:** PHP (mysqli)
- **Database:** MySQL / MariaDB
- **AJAX:** Native `fetch()` API for filtering and the interested/shortlist toggle
- **React:** Property listing page rendered as a React component (via CDN,
  no build step), fetching data from a JSON API endpoint

### Database Schema
- `users(id, name, email, password, phone)`
- `properties(id, name, city_id, address, rent, gender, rating_clean, ...)`
- `cities(id, name)`
- `amenities(id, name)`
- `property_amenities(property_id, amenity_id)`
- `interested_users_properties(id, user_id, property_id)`

### Key Features
1. **Property Listing** — responsive card grid, filterable by city, gender,
   and budget, sortable by rent, all without page reload.
2. **Property Detail Page** — full property info, images, rating.
3. **Authentication** — signup/login with `password_hash()`/`password_verify()`.
4. **Interested / Shortlist** — logged-in users can mark/unmark a property as
   interested; state is stored in `interested_users_properties` and updated
   live via AJAX (`toggle_interested.php`).
5. **React Component** — the property listing (`property-app.js`) is a
   self-contained React component that calls `get_properties.php` (a JSON
   API) and re-renders on every filter/sort change without a full page
   reload.

### Architecture Decisions
- Used CDN-loaded React instead of a full React build pipeline (Vite/CRA) to
  keep the app deployable directly from a PHP-based shared host, without a
  separate Node build/deploy step.
- Filtering and sorting happen client-side against data already fetched;
  city/gender/budget filtering happens server-side in `get_properties.php`
  to avoid over-fetching.
- Session-based auth (`$_SESSION['user_id']`) protects the "interested"
  endpoint; anonymous users are prompted to log in.

## Known Limitations
- No image upload UI — property images are matched by folder naming
  convention (`img/properties/{property_id}/`).
- No pagination — city listings assumed to be small enough to load at once.