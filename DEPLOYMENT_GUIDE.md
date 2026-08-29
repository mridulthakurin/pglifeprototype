# Remaining Deliverables — Quick Steps

## 1. Export the database (.sql file) — 2 min
1. Open `http://localhost/adminer.php`
2. Log in, select the `pglife` database
3. Click **Export** in the top menu
4. Leave defaults, click **Export** — saves `pglife.sql`
5. This file is your deliverable #3 (Database schema file)

## 2. Push to GitHub — 5-10 min
```bash
cd "C:\Users\mridu\Desktop\full stack\a\htdocs"
git init
git add .
git commit -m "PGLife student accommodation website"
```
Then on github.com: create a new repository (no README), then:
```bash
git remote add origin https://github.com/<your-username>/pglife.git
git branch -M main
git push -u origin main
```
Don't commit real passwords — before pushing, either:
- Add a `.gitignore` excluding `includes/database_connect.php`, OR
- Replace the real DB password in that file with a placeholder before committing,
  and keep a local-only copy with the real one.

## 3. Deploy to a live host — 15-20 min
Easiest free options for PHP + MySQL (pick one):
- **InfinityFree** (free, PHP+MySQL, no card needed)
- **000webhost**
- **Render** (needs a bit more setup, more robust)

General steps (InfinityFree example):
1. Sign up, create a new hosting account
2. Use their File Manager or FTP to upload everything in `htdocs`
3. Create a MySQL database in their control panel
4. Import your `pglife.sql` (from step 1) via their phpMyAdmin
5. Update `includes/database_connect.php` with the new host's DB
   credentials (they'll differ from `127.0.0.1` / `root`)
6. Visit your new live URL, test signup/login/listing/interested again

## 4. Screenshots — 5 min
Take screenshots of:
- Property Listing page (with a few property cards visible)
- Property Detail page
- The Interested/heart button toggled (before and after, or dev console
  showing the AJAX request/response)

## 5. Submit
- Live project URL (from step 3)
- GitHub repo link (from step 2)
- `pglife.sql` (from step 1)
- Screenshots (from step 4)
- `PROJECT_WRITEUP.md` 