# Quarrywest

Business Max is the operating desk Quarrywest uses in Doha for local business work: customers, stock, money, and the people on the desk.

![Dashboard of Quarrywest](docs/screenshots/dashboard.svg)

Business Max is the local business desk Quarrywest runs in Doha, Qatar. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in QAR. Tax is seeded as VAT at 0%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Quarrywest
- Admin at `/admin` with a dashboard that counts every book in QAR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `QUAR-0993`
- Three roles: owner, lead, and floor
- Sample rows that name Quarrywest and are not the rows of another app
- Chat on the public site
- Qatar profile: QAR, VAT 0%, timezone Asia/Qatar, locale ar_QA, address 1093 Corniche
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Quarrywest uses Business Max to keep the day's work in Doha: the main record, the people who pay, the money in QAR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `QUAR-0993`

This copy is seeded for Qatar (QAR, VAT 0%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Quarrywest only.

## Books

### Business Max

Table `b0993_record`.

- **Job title** (`job_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Due** (`due_on`, date)
- **Channel** (`channel_name`, string)
- **Amount** (`money_amount`, decimal)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- Business Max record 1 · Omar Nasser Quarrywest · Quarrywest · 4507.00
- Business Max record 2 · Layla Khan Quarrywest · Quarrywest · 4531.00
- Business Max record 3 · Hassan Nasser Quarrywest · Quarrywest · 4555.00
- Business Max record 4 · Yara Khan Quarrywest · Quarrywest · 4579.00

### Accounts · Business Max

Table `b0993_party`.

- **Account** (`account_name`, string)
- **Phone** (`phone_no`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Account note** (`account_note`, text)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Business Max party 1 · Karim Nasser Quarrywest · Quarrywest · 4518.00
- Business Max party 2 · Hiba Khan Quarrywest · Quarrywest · 4542.00
- Business Max party 3 · Samir Nasser Quarrywest · Quarrywest · 4566.00
- Business Max party 4 · Dina Khan Quarrywest · Quarrywest · 4590.00

### Money · Quarrywest

Table `b0993_cash`.

- **Money record** (`money_title`, string)
- **Issued** (`issued_on`, date)
- **Due** (`due_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)

Sample rows already loaded:

- Business Max cash 1 · Rashid Nasser Quarrywest · Quarrywest · 4529.00
- Business Max cash 2 · Salma Khan Quarrywest · Quarrywest · 4553.00
- Business Max cash 3 · Farid Nasser Quarrywest · Quarrywest · 4577.00
- Business Max cash 4 · Amira Khan Quarrywest · Quarrywest · 4601.00

### Crew · Doha

Table `b0993_crew`.

- **Person** (`crew_name`, string)
- **Shift** (`shift_name`, select)
- **Phone** (`phone_no`, string)
- **Hired** (`hired_on`, date)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Business Max crew 1 · Omar Nasser Quarrywest · Quarrywest · 4540.00
- Business Max crew 2 · Layla Khan Quarrywest · Quarrywest · 4564.00
- Business Max crew 3 · Hassan Nasser Quarrywest · Quarrywest · 4588.00
- Business Max crew 4 · Yara Khan Quarrywest · Quarrywest · 4612.00

### Suppliers · Business Max

Table `b0993_supply`.

- **Supplier** (`supplier_name`, string)
- **Supplier SKU** (`sku_code`, string)
- **Last cost** (`last_cost`, decimal)
- **Contract until** (`contract_until`, date)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Business Max supply 1 · Karim Nasser Quarrywest · Quarrywest · 4551.00
- Business Max supply 2 · Hiba Khan Quarrywest · Quarrywest · 4575.00
- Business Max supply 3 · Samir Nasser Quarrywest · Quarrywest · 4599.00
- Business Max supply 4 · Dina Khan Quarrywest · Quarrywest · 4623.00

### Diary · Quarrywest

Table `b0993_diary`.

- **Entry** (`entry_title`, string)
- **Time** (`happened_at`, datetime)
- **Follow up** (`follow_up_on`, date)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Business Max diary 1 · Rashid Nasser Quarrywest · Quarrywest · 4562.00
- Business Max diary 2 · Salma Khan Quarrywest · Quarrywest · 4586.00
- Business Max diary 3 · Farid Nasser Quarrywest · Quarrywest · 4610.00
- Business Max diary 4 · Amira Khan Quarrywest · Quarrywest · 4634.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Quarrywest Owner | admin@example.com | password | Every book, settings, and users |
| Omar Nasser Quarrywest | manager@business-max.test | password | Money, crew, and suppliers |
| Layla Khan Quarrywest | staff@business-max.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Business Max**. The first sample already there is “Business Max record 1 · Omar Nasser Quarrywest · Quarrywest”.
3. The lead checks **Money · Quarrywest** and marks what was paid.
4. Crew changes go on **Crew · Doha**. Supplier changes go on **Suppliers · Business Max**.
5. The day closes with a line on **Diary · Quarrywest**.
6. Settings is where the owner changes the logo, the Qatar tax, or the QAR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Quarrywest.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Quarrywest uses it for the desk assistant: draft a reply, summarize **Diary · Quarrywest**, or turn a local business note into a customer message in the language of Qatar.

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

Quarrywest uses it when a QAR document has to print in the script Doha actually uses. An invoice prefix `QUAR-0993`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Business Max stay readable in the local script. A post, a knowledge article, or a record title from **Business Max** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Quarrywest in Doha
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this local business desk
- Print a Unicode PDF of a record in QAR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Qatar and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

