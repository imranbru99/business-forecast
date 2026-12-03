# Willowpoint

Open Willowpoint when the desk in Casablanca needs Business Forecast handled beside payroll, vendors, and the week's cash.

![Dashboard of Willowpoint](docs/screenshots/dashboard.svg)

Business Forecast is the local business desk Willowpoint runs in Casablanca, Morocco. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in MAD. Tax is seeded as VAT at 20%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Willowpoint
- Admin at `/admin` with a dashboard that counts every book in MAD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `WILL-0949`
- Three roles: owner, lead, and floor
- Sample rows that name Willowpoint and are not the rows of another app
- Chat on the public site
- Morocco profile: MAD, VAT 20%, timezone Africa/Casablanca, locale fr_MA, address 1049 Boulevard Zerktouni
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Willowpoint uses Business Forecast to keep the day's work in Casablanca: the main record, the people who pay, the money in MAD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `WILL-0949`

This copy is seeded for Morocco (MAD, VAT 20%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Willowpoint only.

## Books

### Business Forecast

Table `b0949_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Finished** (`finished`, bool)
- **Window end** (`window_end`, datetime)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Business Forecast record 1 · Amara Adebayo Willowpoint · Willowpoint · 3671.00
- Business Forecast record 2 · Chika Abebe Willowpoint · Willowpoint · 3695.00
- Business Forecast record 3 · Kwame Adebayo Willowpoint · Willowpoint · 3719.00
- Business Forecast record 4 · Amina Abebe Willowpoint · Willowpoint · 3743.00

### Accounts · Business Forecast

Table `b0949_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **City** (`city_name`, string)
- **Opened** (`opened_on`, date)
- **Handler** (`handler_name`, string)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Business Forecast party 1 · Jelani Adebayo Willowpoint · Willowpoint · 3682.00
- Business Forecast party 2 · Zuri Abebe Willowpoint · Willowpoint · 3706.00
- Business Forecast party 3 · Kofi Adebayo Willowpoint · Willowpoint · 3730.00
- Business Forecast party 4 · Ayo Abebe Willowpoint · Willowpoint · 3754.00

### Money · Willowpoint

Table `b0949_cash`.

- **Money record** (`money_title`, string)
- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Tax** (`tax_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)

Sample rows already loaded:

- Business Forecast cash 1 · Imani Adebayo Willowpoint · Willowpoint · 3693.00
- Business Forecast cash 2 · Thabo Abebe Willowpoint · Willowpoint · 3717.00
- Business Forecast cash 3 · Nia Adebayo Willowpoint · Willowpoint · 3741.00
- Business Forecast cash 4 · Sefu Abebe Willowpoint · Willowpoint · 3765.00

### Crew · Casablanca

Table `b0949_crew`.

- **Person** (`crew_name`, string)
- **Role title** (`role_title`, string)
- **Hourly rate** (`hourly_rate`, decimal)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)

Sample rows already loaded:

- Business Forecast crew 1 · Amara Adebayo Willowpoint · Willowpoint · 3704.00
- Business Forecast crew 2 · Chika Abebe Willowpoint · Willowpoint · 3728.00
- Business Forecast crew 3 · Kwame Adebayo Willowpoint · Willowpoint · 3752.00
- Business Forecast crew 4 · Amina Abebe Willowpoint · Willowpoint · 3776.00

### Suppliers · Business Forecast

Table `b0949_supply`.

- **Supplier** (`supplier_name`, string)
- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Business Forecast supply 1 · Jelani Adebayo Willowpoint · Willowpoint · 3715.00
- Business Forecast supply 2 · Zuri Abebe Willowpoint · Willowpoint · 3739.00
- Business Forecast supply 3 · Kofi Adebayo Willowpoint · Willowpoint · 3763.00
- Business Forecast supply 4 · Ayo Abebe Willowpoint · Willowpoint · 3787.00

### Diary · Willowpoint

Table `b0949_diary`.

- **Entry** (`entry_title`, string)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Forecast diary 1 · Imani Adebayo Willowpoint · Willowpoint · 3726.00
- Business Forecast diary 2 · Thabo Abebe Willowpoint · Willowpoint · 3750.00
- Business Forecast diary 3 · Nia Adebayo Willowpoint · Willowpoint · 3774.00
- Business Forecast diary 4 · Sefu Abebe Willowpoint · Willowpoint · 3798.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Willowpoint Owner | admin@example.com | password | Every book, settings, and users |
| Amara Adebayo Willowpoint | manager@business-forecast.test | password | Money, crew, and suppliers |
| Chika Abebe Willowpoint | staff@business-forecast.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Forecast**. The first sample already there is “Business Forecast record 1 · Amara Adebayo Willowpoint · Willowpoint”.
3. The lead checks **Money · Willowpoint** and marks what was paid.
4. Crew changes go on **Crew · Casablanca**. Supplier changes go on **Suppliers · Business Forecast**.
5. The day closes with a line on **Diary · Willowpoint**.
6. Settings is where the owner changes the logo, the Morocco tax, or the MAD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Willowpoint.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Willowpoint uses it for the desk assistant: draft a reply, summarize **Diary · Willowpoint**, or turn a local business note into a customer message in the language of Morocco.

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

Willowpoint uses it when a MAD document has to print in the script Casablanca actually uses. An invoice prefix `WILL-0949`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Forecast stay readable in the local script. A post, a knowledge article, or a record title from **Business Forecast** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Willowpoint in Casablanca
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in MAD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Morocco and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

