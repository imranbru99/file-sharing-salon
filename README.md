# Lumenloft

Lumenloft in Dublin: For salon and wellness in Dublin, Lumenloft uses File Sharing Salon instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Lumenloft](docs/screenshots/dashboard.svg)

File Sharing Salon is the salon and wellness desk Lumenloft runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumenloft
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0704`
- Three roles: owner, lead, and floor
- Sample rows that name Lumenloft and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 804 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumenloft uses File Sharing Salon to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0704`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumenloft only.

## Books

### File Sharing Salon

Table `b0704_record`.

- **Service** (`service_name`, string)
- **Stylist** (`stylist_name`, string)
- **Retail added** (`retail_added`, bool)
- **Opened** (`opened_on`, date)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)

Sample rows already loaded:

- File Sharing Salon record 1 · Elena Moreau Lumenloft · Lumenloft · 3816.00
- File Sharing Salon record 2 · Jonas Costa Lumenloft · Lumenloft · 3840.00
- File Sharing Salon record 3 · Ines Moreau Lumenloft · Lumenloft · 3864.00
- File Sharing Salon record 4 · Hugo Costa Lumenloft · Lumenloft · 3888.00

### Accounts · File Sharing Salon

Table `b0704_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Opened** (`opened_on`, date)
- **Priority** (`priority_band`, select)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- File Sharing Salon party 1 · Greta Moreau Lumenloft · Lumenloft · 3827.00
- File Sharing Salon party 2 · Luca Costa Lumenloft · Lumenloft · 3851.00
- File Sharing Salon party 3 · Freya Moreau Lumenloft · Lumenloft · 3875.00
- File Sharing Salon party 4 · Mateo Costa Lumenloft · Lumenloft · 3899.00

### Money · Lumenloft

Table `b0704_cash`.

- **Payer** (`payer_name`, string)
- **Due** (`due_on`, date)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- File Sharing Salon cash 1 · Clara Moreau Lumenloft · Lumenloft · 3838.00
- File Sharing Salon cash 2 · Soren Costa Lumenloft · Lumenloft · 3862.00
- File Sharing Salon cash 3 · Petra Moreau Lumenloft · Lumenloft · 3886.00
- File Sharing Salon cash 4 · Nolan Costa Lumenloft · Lumenloft · 3910.00

### Crew · Dublin

Table `b0704_crew`.

- **Role title** (`role_title`, string)
- **Phone** (`phone_no`, string)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- File Sharing Salon crew 1 · Elena Moreau Lumenloft · Lumenloft · 3849.00
- File Sharing Salon crew 2 · Jonas Costa Lumenloft · Lumenloft · 3873.00
- File Sharing Salon crew 3 · Ines Moreau Lumenloft · Lumenloft · 3897.00
- File Sharing Salon crew 4 · Hugo Costa Lumenloft · Lumenloft · 3921.00

### Suppliers · File Sharing Salon

Table `b0704_supply`.

- **Item** (`item_name`, string)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- File Sharing Salon supply 1 · Greta Moreau Lumenloft · Lumenloft · 3860.00
- File Sharing Salon supply 2 · Luca Costa Lumenloft · Lumenloft · 3884.00
- File Sharing Salon supply 3 · Freya Moreau Lumenloft · Lumenloft · 3908.00
- File Sharing Salon supply 4 · Mateo Costa Lumenloft · Lumenloft · 3932.00

### Diary · Lumenloft

Table `b0704_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- File Sharing Salon diary 1 · Clara Moreau Lumenloft · Lumenloft · 3871.00
- File Sharing Salon diary 2 · Soren Costa Lumenloft · Lumenloft · 3895.00
- File Sharing Salon diary 3 · Petra Moreau Lumenloft · Lumenloft · 3919.00
- File Sharing Salon diary 4 · Nolan Costa Lumenloft · Lumenloft · 3943.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumenloft Owner | admin@example.com | password | Every book, settings, and users |
| Elena Moreau Lumenloft | manager@file-sharing-salon.test | password | Money, crew, and suppliers |
| Jonas Costa Lumenloft | staff@file-sharing-salon.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **File Sharing Salon**. The first sample already there is “File Sharing Salon record 1 · Elena Moreau Lumenloft · Lumenloft”.
3. The lead checks **Money · Lumenloft** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · File Sharing Salon**.
5. The day closes with a line on **Diary · Lumenloft**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumenloft.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumenloft uses it for the desk assistant: draft a reply, summarize **Diary · Lumenloft**, or turn a salon and wellness note into a customer message in the language of Ireland.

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

Lumenloft uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `LUME-0704`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for File Sharing Salon stay readable in the local script. A post, a knowledge article, or a record title from **File Sharing Salon** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumenloft in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this salon and wellness desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Ireland and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

