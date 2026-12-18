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

---

### A. View Data (`GET`)
- **All portfolio data:**
  `GET https://onlineportfolio-ivory.vercel.app/api/user_api`
- **One category only (e.g., `skills` or `projects`):**
  `GET https://onlineportfolio-ivory.vercel.app/api/user_api?category=skills`

---

### B. Add an Item (`POST`)
1. Set method to **POST** and URL to:  
   `https://onlineportfolio-ivory.vercel.app/api/user_api?category=skills`
2. Go to **Body → raw → JSON** and send:
   ```json
   {
     "skill_name": "Docker",
     "proficiency": "beginner"
   }
   ```

**Other examples:**
- **Add a project (`?category=projects`):**
  ```json
  {
    "project_name": "Inventory App",
    "year_started": 2026,
    "year_ended": 2026,
    "description": "Tracks stock levels and sales.",
    "achievement": "Deployed for local store"
  }
  ```
- **Add a tool (`?category=tools`):**
  ```json
  {
    "tools_name": "Postman"
  }
  ```

---

### C. Edit an Item (`PATCH`)
Only fields that actually changed are saved.

- **Edit a section item (include its ID, e.g., `skill_id=1` or `item_id=1`):**
  - Method: **PATCH**
  - URL: `https://onlineportfolio-ivory.vercel.app/api/user_api?category=skills&item_id=1`
  - Body → **raw → JSON**:
    ```json
    {
      "proficiency": "experienced"
    }
    ```
- **Edit Personal Information (`?category=personal`) or Objective (`?category=objective`):**
  - Method: **PATCH**
  - URL: `https://onlineportfolio-ivory.vercel.app/api/user_api?category=personal`
  - Body → **raw → JSON**:
    ```json
    {
      "year": 4,
      "contact_number": "+63-994-753-6828"
    }
    ```

---

### D. Delete an Item (`DELETE`)
- Method: **DELETE**
- URL: `https://onlineportfolio-ivory.vercel.app/api/user_api?category=skills&item_id=6`

---

### E. Change the Profile Picture (`POST` with `form-data`)
1. Method: **POST**
2. URL: `https://onlineportfolio-ivory.vercel.app/api/user_api?category=profile_picture`
3. Go to **Body → form-data**
4. Key: `profile_photo` → change type from **Text** to **File** → choose an image (JPG, PNG, GIF, or WebP, max 5 MB)
5. Click **Send**. *(If the same image is uploaded again, no unnecessary change is saved.)*

---

## 3. Project Structure
- `public/index.html` — Portfolio webpage
- `api/user_api.js` — Vercel serverless API connected to Supabase
- `supabase/schema.sql` — PostgreSQL tables, RLS policies, and Storage bucket setup
- `supabase/seed.sql` — Initial portfolio data
- `vercel.json` — Vercel configuration
