# AutoDiag Pro AI — WordPress Theme

> **Professional AI-Powered Automotive Diagnostic Website for India**
> Built for mechanics, workshops, technicians, and car owners.

---

## 🚀 Features

| Feature | Details |
|---|---|
| **AI Chatbot** | OpenAI-powered diagnostic assistant (GPT-4 / GPT-3.5) |
| **DTC Database** | Full CRUD database of OBD-II/OBD-I fault codes with severity, symptoms, fixes |
| **Vehicle Selector** | Multi-step form — Make → Model → Year → Fuel → Symptoms |
| **AI Diagnostic Page** | Full-page AI diagnosis with streaming output, follow-up chat |
| **User Dashboard** | Saved vehicles, diagnostic history, reports, AI chat log, favourites, profile |
| **Admin Panel** | DTC Manager, AI Logs, Session Viewer, Settings |
| **PDF Reports** | Auto-generated diagnostic PDF reports per session |
| **Multilingual** | English + Hindi (UI language preference per user) |
| **INR Pricing** | All repair cost estimates in Indian Rupees |
| **Dark Automotive UI** | Black + Dark Blue + Orange — scan tool dashboard aesthetic |

---

## 📋 Requirements

- WordPress **6.0+**
- PHP **8.0+**
- MySQL **5.7+** or MariaDB **10.3+**
- OpenAI API key (for AI features)
- SSL certificate recommended

---

## 📦 Installation

### Step 1 — Upload the Theme

1. Log in to your WordPress admin panel.
2. Go to **Appearance → Themes → Add New → Upload Theme**.
3. Upload `autodiag-pro.zip`.
4. Click **Install Now**, then **Activate**.

**OR** via FTP:
```
Upload the /autodiag-pro/ folder to /wp-content/themes/
Then activate from Appearance → Themes
```

---

### Step 2 — Database Setup

The theme automatically creates all required database tables on activation.

To verify: **AutoDiag Pro → Settings → Database Status**

Tables created:
- `{prefix}dtc_codes` — DTC fault code library
- `{prefix}vehicle_data` — Vehicle make/model/year reference
- `{prefix}diagnostic_sessions` — User diagnostic history
- `{prefix}customer_vehicles` — Saved user vehicles
- `{prefix}repair_guides` — Repair guides per DTC
- `{prefix}ai_chat_logs` — AI conversation history
- `{prefix}sensor_values` — Sensor test reference values
- `{prefix}mechanic_notes` — Technician notes per session

To seed sample data (10 DTC codes + 15 vehicles), run once from Settings:
```
AutoDiag Pro → Settings → Database → Seed Sample Data
```

---

### Step 3 — Configure AI Settings

1. Go to **AutoDiag Pro → Settings → AI Settings**.
2. Paste your **OpenAI API Key**.
3. Select model: `gpt-4o` (recommended) or `gpt-3.5-turbo` (faster/cheaper).
4. Set **Rate Limit** (default: 20 requests/hour per IP).
5. Save settings.

> **Note:** Without an API key, the DTC database and vehicle selector still work. Only real-time AI analysis is disabled.

---

### Step 4 — Create WordPress Pages

Create the following pages and assign the correct templates:

| Page Title | Slug | Template |
|---|---|---|
| Home | `/` | AutoDiag Home |
| DTC Code Search | `/dtc-search` | AutoDiag DTC Search |
| Vehicle Diagnosis | `/diagnose` | AutoDiag Vehicle Selection |
| AI Diagnostic | `/ai-diagnostic` | AutoDiag AI Diagnostic |
| My Dashboard | `/dashboard` | AutoDiag User Dashboard |

**Quick setup:**
```
Pages → Add New → Title → (right sidebar) Page Attributes → Template → Select template
```

---

### Step 5 — Menus & Widgets

1. **Appearance → Menus** — Add your pages to the primary navigation.
2. **Appearance → Customize** — Configure logo, site name, contact info.
3. **AutoDiag Pro → Settings → General** — Set site tagline, phone, address, social links.

---

## ⚙️ Admin Panels

### AutoDiag Pro → Settings
- **AI Settings** — OpenAI key, model, rate limits, chatbot enable/disable
- **General** — Site info, currency, contact details
- **Contact** — Address, map embed, WhatsApp
- **Advanced** — Cache clear, debug mode, data export

### AutoDiag Pro → DTC Manager
Full database of fault codes with:
- Add / Edit / Delete individual codes
- Bulk CSV import
- Filter by category, severity
- Inline search

### AutoDiag Pro → AI Logs
- View all AI conversations
- Filter by user, role, date range
- Usage stats and daily chart
- Top DTC codes searched
- CSV export / log purge

### AutoDiag Pro → Sessions
- All diagnostic sessions with status management
- Assign technician notes per session
- Status: Open → In Progress → Resolved
- CSV export

---

## 🔧 Shortcodes

```
[autodiag_dashboard]     — User dashboard (requires login)
[autodiag_dtc_search]    — DTC search widget
[autodiag_chatbot]       — AI chatbot button
```

---

## 🌐 AJAX Endpoints

All endpoints verify `autodiag_nonce`. Available to both logged-in and guest users unless noted.

| Action | Description |
|---|---|
| `autodiag_search_dtc` | Search DTC codes by code or symptom |
| `autodiag_get_vehicles` | Get makes/models/years |
| `autodiag_chat` | AI chat proxy (rate-limited) |
| `autodiag_save_session` | Save diagnostic session |
| `autodiag_generate_report` | Generate PDF report (logged-in) |
| `autodiag_toggle_favourite` | Save/remove DTC favourite (logged-in) |
| `autodiag_decode_vin` | VIN decode lookup |

---

## 🎨 Customisation

### Colours & Fonts

All design tokens are CSS variables in `style.css`:

```css
:root {
    --adp-orange:       #FF6B00;   /* Primary brand colour */
    --adp-blue:         #1E3A5F;   /* Dark blue accent     */
    --adp-dark-1:       #0A0F1E;   /* Page background      */
    --adp-dark-2:       #111827;   /* Card background      */
    --adp-dark-3:       #1F2937;   /* Input background     */
    --adp-border:       #2D3748;   /* Border colour        */
    --adp-text-primary: #F9FAFB;   /* Main text            */
    --adp-font-main:    'Rajdhani', 'Exo 2', sans-serif;
    --adp-font-mono:    'Share Tech Mono', monospace;
}
```

Override in **Appearance → Customize → Additional CSS** or a child theme.

### Child Theme

Create a child theme to safely override templates:
```
/wp-content/themes/autodiag-pro-child/
    style.css         (with Template: autodiag-pro header)
    functions.php     (enqueue parent styles)
```

---

## 🗄️ Database Schema

Full schema at `database/schema.sql`. Import manually if auto-creation fails:

```sql
-- In phpMyAdmin / MySQL CLI:
USE your_database;
SOURCE /path/to/autodiag-pro/database/schema.sql;
```

---

## 📁 File Structure

```
autodiag-pro/
├── style.css                    WordPress theme header + global styles
├── functions.php                Core: DB setup, AJAX, CPTs, shortcodes
├── header.php                   Fixed navigation + logo
├── footer.php                   Footer + AI chatbot launcher
├── index.php                    Default blog/posts template
├── single.php                   Single post with sidebar
├── page.php                     Default page template
├── archive.php                  Category/tag/date archives
│
├── page-home.php                Homepage template
├── page-dtc-search.php          DTC search page template
├── page-vehicle-selection.php   Multi-step vehicle diagnostic form
├── page-ai-diagnostic.php       AI diagnostic full page
├── page-dashboard.php           User dashboard page template
│
├── includes/
│   ├── ai-chatbot.php           OpenAI proxy, rate limiter, VIN decoder
│   ├── dtc-functions.php        DTC search, popular codes, save session
│   ├── vehicle-functions.php    Vehicle AJAX, saved vehicles helpers
│   └── user-dashboard.php       Dashboard tabs, profile, favourites
│
├── admin/
│   ├── settings.php             Admin settings panel (tabbed)
│   ├── dtc-manager.php          DTC CRUD interface + bulk import
│   ├── ai-logs.php              AI conversation log viewer + analytics
│   └── sessions.php             Diagnostic session viewer + management
│
├── assets/
│   └── js/
│       ├── main.js              Core UI, toasts, modals, tabs
│       ├── dtc-search.js        DTC search, render, PDF, wiring
│       ├── vehicle-selector.js  Multi-step form, AI submission
│       └── chatbot.js           Floating chatbot widget
│
└── database/
    └── schema.sql               Full MySQL schema + seed data
```

---

## 🔒 Security

- All AJAX handlers verify `wp_verify_nonce()`.
- All database inputs sanitized via `sanitize_text_field()`, `$wpdb->prepare()`.
- Admin pages check `current_user_can('manage_options')`.
- AI API key stored in `wp_options` (never exposed to front-end JS).
- Rate limiting via WordPress transients (per-IP, configurable).
- File upload handled via WordPress core media uploader.

---

## 🐛 Troubleshooting

| Problem | Solution |
|---|---|
| Database tables not created | Go to Settings → Database → click "Recreate Tables" |
| AI not responding | Check API key in Settings → AI Settings → Test API Key |
| 404 on pages | Settings → Permalinks → Save Changes (flushes rewrite rules) |
| No models loading in vehicle selector | Check browser console for AJAX errors; verify nonce |
| PDF reports not generating | Ensure `/tmp` is writable on your server; check `open_basedir` |
| Chatbot not showing | Ensure "Enable AI Chatbot" is ON in Settings → AI Settings |

---

## 📊 Performance Tips

1. **Enable object caching** (Redis / Memcached) — the theme uses `wp_cache_*` for DTC queries.
2. **Use CDN** for assets — `assets/js/` files are cacheable.
3. **Disable unused admin pages** if running a public-only site.
4. **Set rate limits** appropriately (default 20 req/hr) to control OpenAI costs.
5. **Purge AI logs** older than 90 days via Admin → AI Logs → Purge Old Logs.

---

## 💬 Support & Customisation

For bugs, feature requests, or custom development, contact the developer.

---

## 📄 License

GPL v2 or later — compatible with WordPress open-source licensing.
Fonts: Google Fonts (open licence). Icons: Dashicons (GPL).

---

*AutoDiag Pro AI — Built for Indian automotive professionals.*
