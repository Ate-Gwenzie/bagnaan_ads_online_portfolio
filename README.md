# Online Portfolio (`bagnaan_ads_activity`)

A personal online portfolio hosted on **Vercel** and powered by **Supabase** (PostgreSQL + Storage).  
The website is clean and read-only for visitors, while all content and the profile photo can be added, updated, or deleted through **Postman**.

---

## 1. View the Portfolio (Vercel)

Open the live site in any browser:

**https://onlineportfolio-ivory.vercel.app**

---

## 2. Edit the Database Using Postman

**Base API URL:**  
`https://onlineportfolio-ivory.vercel.app/api/user_api`

### Available Categories
- **Profile:** `personal`, `objective`, `profile_picture`
- **Portfolio Sections:** `competencies`, `education`, `coursework`, `certifications`, `projects`, `skills`, `databases`, `tools`, `methods`, `technologies`, `spoken_languages`, `activities`, `portfolio_references`

## 3. Project Structure
- `public/index.html` — Portfolio webpage
- `api/user_api.js` — Vercel serverless API connected to Supabase
- `database/personal_info.sql` — Complete database file (tables + current data)
- `supabase/schema.sql` — PostgreSQL tables, RLS policies, and Storage bucket setup
- `supabase/seed.sql` — Initial portfolio data
- `vercel.json` — Vercel configuration
