# Agrillion Global — WordPress Installation Guide

## Files Included
| File | Description |
|------|-------------|
| `agrillion-global-theme.zip` | WordPress Theme — dark corporate frontend |
| `agrillion-core-plugin.zip` | WordPress Plugin — all dynamic features |

---

## Step 1: Install the Theme

1. Log into your WordPress admin: `https://yoursite.com/wp-admin`
2. Go to **Appearance → Themes → Add New → Upload Theme**
3. Upload `agrillion-global-theme.zip`
4. Click **Install Now**, then **Activate**

**After activating**, go to **Appearance → Customize** to:
- Upload your logo
- Set your hero headline and subtext
- Update contact details (phone, email, address)

---

## Step 2: Install the Plugin

1. Go to **Plugins → Add New → Upload Plugin**
2. Upload `agrillion-core-plugin.zip`
3. Click **Install Now**, then **Activate Plugin**

On activation, the plugin will automatically:
- Create 4 database tables (`agrillion_products`, `agrillion_rfqs`, `agrillion_procurement`, `agrillion_contacts`)
- Create 3 user roles: **Buyer**, **Supplier**, **Admin**
- Create pages: Dashboard, Marketplace, RFQ, Procurement

---

## Step 3: Set Up Navigation Menu

1. Go to **Appearance → Menus**
2. Create a new menu named "Primary Navigation"
3. Add pages: Home, About, Services, Marketplace, Blog, Contact
4. Set the menu location to **Primary Navigation**
5. Save

---

## Step 4: Configure User Registration

1. Go to **Settings → General**
2. Check **"Anyone can register"**
3. Set **New User Default Role** to `Subscriber` (the plugin overrides this with Buyer/Supplier choice)

---

## Step 5: Use Shortcodes

Place these shortcodes on any page:

| Shortcode | What it displays |
|-----------|-----------------|
| `[agrillion_marketplace]` | Full product marketplace with filters & search |
| `[agrillion_rfq_form]` | Request for Quotation form |
| `[agrillion_procurement_form]` | Procurement request form |
| `[agrillion_dashboard]` | User dashboard (buyer or supplier) |
| `[agrillion_contact_form]` | Contact/enquiry form |

**Example page setup:**
- Create page "Marketplace" → insert `[agrillion_marketplace]`
- Create page "Request a Quote" → insert `[agrillion_rfq_form]`
- Create page "Procurement" → insert `[agrillion_procurement_form]`
- Create page "Contact" → insert `[agrillion_contact_form]`

---

## Step 6: Admin Panel

All submissions are managed under the **Agrillion** menu in WordPress admin:

- **Agrillion → Dashboard** — overview stats
- **Agrillion → Marketplace** — approve/reject product listings
- **Agrillion → RFQs** — view & update RFQ status
- **Agrillion → Procurement** — view procurement requests
- **Agrillion → Contacts** — read contact messages

---

## Supplier & Buyer Roles

When users register, they choose their account type:

| Role | Can Do |
|------|--------|
| **Buyer** | Submit RFQs, submit procurement requests, browse marketplace |
| **Supplier** | Add product listings, manage own listings, view dashboard |
| **Admin** | Full access to all features + WP admin panel |

---

## Page Structure (Auto-Created)

| Slug | Content |
|------|---------|
| `/marketplace` | `[agrillion_marketplace]` |
| `/rfq` | `[agrillion_rfq_form]` |
| `/procurement` | `[agrillion_procurement_form]` |
| `/dashboard` | `[agrillion_dashboard]` |
| `/supplier-dashboard` | `[agrillion_dashboard role="supplier"]` |
| `/buyer-dashboard` | `[agrillion_dashboard role="buyer"]` |

---

## Email Notifications

The plugin sends automatic emails when:
- A new RFQ is submitted → Admin notified + Submitter gets confirmation
- A new Procurement request arrives → Admin notified
- A contact form is submitted → Admin notified

Make sure your WordPress site has a working mail configuration (use the WP Mail SMTP plugin if needed).

---

## Troubleshooting

**Tables not created?** Deactivate and reactivate the plugin.

**Pages not appearing?** Go to Settings → Permalinks and click Save (flushes rewrites).

**Styles not loading?** Check that the theme is active and the plugin is active simultaneously.

**Forms not submitting?** Ensure jQuery is loading. Check the browser console for errors.

---

## Contact Information
**Agrillion Global LLC**  
312 W 2nd St, Casper, Wyoming 82601, USA  
+1 (307) 243-4047  
info@agrillionglobal.com
