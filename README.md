# Stonebarn

In Riyadh, Stonebarn runs User Roles Auto as the daily book of the garage, from the first quote to the paid invoice.

![Dashboard of Stonebarn](docs/screenshots/dashboard.svg)

User Roles Auto is the automotive desk Stonebarn runs in Riyadh, Saudi Arabia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in SAR. Tax is seeded as VAT at 15%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Stonebarn
- Admin at `/admin` with a dashboard that counts every book in SAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `STON-0762`
- Three roles: owner, lead, and floor
- Sample rows that name Stonebarn and are not the rows of another app
- Chat on the public site
- Saudi Arabia profile: SAR, VAT 15%, timezone Asia/Riyadh, locale ar_SA, address 862 King Fahd Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Stonebarn uses User Roles Auto to keep the day's work in Riyadh: the main record, the people who pay, the money in SAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `STON-0762`

This copy is seeded for Saudi Arabia (SAR, VAT 15%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Stonebarn only.

## Books

### User Roles Auto

Table `b0762_record`.

- **Job card** (`job_card`, string)
- **Plate** (`plate_no`, string)
- **Due** (`due_on`, date)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- User Roles Auto record 1 · Omar Farouk Stonebarn · Stonebarn · 118.00
- User Roles Auto record 2 · Layla Rahal Stonebarn · Stonebarn · 142.00
- User Roles Auto record 3 · Hassan Farouk Stonebarn · Stonebarn · 166.00
- User Roles Auto record 4 · Yara Rahal Stonebarn · Stonebarn · 190.00

### Accounts · User Roles Auto

Table `b0762_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Due** (`due_on`, date)
- **Window end** (`window_end`, datetime)
- **Condition** (`condition_note`, text)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- User Roles Auto party 1 · Karim Farouk Stonebarn · Stonebarn · 129.00
- User Roles Auto party 2 · Hiba Rahal Stonebarn · Stonebarn · 153.00
- User Roles Auto party 3 · Samir Farouk Stonebarn · Stonebarn · 177.00
- User Roles Auto party 4 · Dina Rahal Stonebarn · Stonebarn · 201.00

### Money · Stonebarn

Table `b0762_cash`.

- **Reference** (`reference_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- User Roles Auto cash 1 · Rashid Farouk Stonebarn · Stonebarn · 140.00
- User Roles Auto cash 2 · Salma Rahal Stonebarn · Stonebarn · 164.00
- User Roles Auto cash 3 · Farid Farouk Stonebarn · Stonebarn · 188.00
- User Roles Auto cash 4 · Amira Rahal Stonebarn · Stonebarn · 212.00

### Crew · Riyadh

Table `b0762_crew`.

- **Station** (`station_name`, string)
- **Skill** (`skill_name`, string)
- **Emergency contact** (`emergency_name`, string)
- **Shift** (`shift_name`, select)
- **Hourly rate** (`hourly_rate`, decimal)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- User Roles Auto crew 1 · Omar Farouk Stonebarn · Stonebarn · 151.00
- User Roles Auto crew 2 · Layla Rahal Stonebarn · Stonebarn · 175.00
- User Roles Auto crew 3 · Hassan Farouk Stonebarn · Stonebarn · 199.00
- User Roles Auto crew 4 · Yara Rahal Stonebarn · Stonebarn · 223.00

### Suppliers · User Roles Auto

Table `b0762_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- User Roles Auto supply 1 · Karim Farouk Stonebarn · Stonebarn · 162.00
- User Roles Auto supply 2 · Hiba Rahal Stonebarn · Stonebarn · 186.00
- User Roles Auto supply 3 · Samir Farouk Stonebarn · Stonebarn · 210.00
- User Roles Auto supply 4 · Dina Rahal Stonebarn · Stonebarn · 234.00

### Diary · Stonebarn

Table `b0762_diary`.

- **Location** (`location_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- User Roles Auto diary 1 · Rashid Farouk Stonebarn · Stonebarn · 173.00
- User Roles Auto diary 2 · Salma Rahal Stonebarn · Stonebarn · 197.00
- User Roles Auto diary 3 · Farid Farouk Stonebarn · Stonebarn · 221.00
- User Roles Auto diary 4 · Amira Rahal Stonebarn · Stonebarn · 245.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Stonebarn Owner | admin@example.com | password | Every book, settings, and users |
| Omar Farouk Stonebarn | manager@user-roles-auto.test | password | Money, crew, and suppliers |
| Layla Rahal Stonebarn | staff@user-roles-auto.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **User Roles Auto**. The first sample already there is “User Roles Auto record 1 · Omar Farouk Stonebarn · Stonebarn”.
3. The lead checks **Money · Stonebarn** and marks what was paid.
4. Crew changes go on **Crew · Riyadh**. Supplier changes go on **Suppliers · User Roles Auto**.
5. The day closes with a line on **Diary · Stonebarn**.
6. Settings is where the owner changes the logo, the Saudi Arabia tax, or the SAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Stonebarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Stonebarn uses it for the desk assistant: draft a reply, summarize **Diary · Stonebarn**, or turn a automotive note into a customer message in the language of Saudi Arabia.

- One hub for OpenAI, Gemini, Claude, Grok, DeepSeek, Mistral, Groq, Ollama, OpenRouter, Azure OpenAI, Together, Fireworks, and Perplexity
- Studio at `/ai-hub`: playground, model choice, light and dark mode, saved keys, budgets, and templates
- Failover across providers, retries on rate limits, JSON repair, and cost tracking in USD
- Spend caps per month, per provider, and per job
- Filament sidebar link and an optional dashboard widget
- Keys can be typed in Studio and stored encrypted, or set in `.env` as `AI_HUB_PROVIDER`, `GEMINI_API_KEY`, `OPENAI_API_KEY`, `ANTHROPIC_API_KEY`, `GROK_API_KEY`, and the other provider keys

Publish and migrate after install:

```bash
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
```

### Laravel Unicode PDF

[imrandevbd/laravel-unicode-pdf](https://packagist.org/packages/imrandevbd/laravel-unicode-pdf) `dev-main`

Stonebarn uses it when a SAR document has to print in the script Riyadh actually uses. An invoice prefix `STON-0762`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for User Roles Auto stay readable in the local script. A post, a knowledge article, or a record title from **User Roles Auto** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Stonebarn in Riyadh
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this automotive desk
- Print a Unicode PDF of a record in SAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Saudi Arabia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
php artisan vendor:publish --tag=ai-hub-config
php artisan migrate
php artisan serve
```

The three packages are already named in `composer.json`:

```bash
composer require imrandevbd/laravel-ai-hub:1.7.3 imrandevbd/laravel-unicode-pdf:dev-main imrandevbd/laravel-universal-slug:dev-main
```

`storage:link` makes an uploaded logo visible. The seeded logo is `public/brand/logo.svg`. Open `/admin` as `admin@example.com` / `password`, and `/ai-hub` after a provider key is saved. This copy is on disk for later publication. It is not on GitHub yet.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

