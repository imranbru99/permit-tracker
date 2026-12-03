# Primeyard

Primeyard keeps Permit Tracker on one screen so a construction team in Shanghai can see jobs, stock, and cash together.

![Dashboard of Primeyard](docs/screenshots/dashboard.svg)

Permit Tracker is the construction desk Primeyard runs in Shanghai, China. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in CNY. Tax is seeded as VAT at 13%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Primeyard
- Admin at `/admin` with a dashboard that counts every book in CNY
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PRIM-0267`
- Three roles: owner, lead, and floor
- Sample rows that name Primeyard and are not the rows of another app
- Chat on the public site
- China profile: CNY, VAT 13%, timezone Asia/Shanghai, locale zh_CN, address 367 Nanjing Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Primeyard uses Permit Tracker to keep the day's work in Shanghai: the main record, the people who pay, the money in CNY, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PRIM-0267`

This copy is seeded for China (CNY, VAT 13%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Primeyard only.

## Books

### Permit Tracker

Table `b0267_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Cost to date** (`cost_to_date`, decimal)
- **Report date** (`report_on`, date)
- **Window end** (`window_end`, datetime)
- **External reference** (`external_ref`, string)

Sample rows already loaded:

- Permit Tracker record 1 · Hana Tran Primeyard · Primeyard · 313.00
- Permit Tracker record 2 · Kenji Nguyen Primeyard · Primeyard · 337.00
- Permit Tracker record 3 · Mei Tran Primeyard · Primeyard · 361.00
- Permit Tracker record 4 · Sora Nguyen Primeyard · Primeyard · 385.00

### Accounts · Permit Tracker

Table `b0267_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Credit ok** (`credit_ok`, bool)
- **Priority** (`priority_band`, select)
- **Balance** (`balance_due`, decimal)

Sample rows already loaded:

- Permit Tracker party 1 · Minh Tran Primeyard · Primeyard · 324.00
- Permit Tracker party 2 · Aya Nguyen Primeyard · Primeyard · 348.00
- Permit Tracker party 3 · Wei Tran Primeyard · Primeyard · 372.00
- Permit Tracker party 4 · Haruto Nguyen Primeyard · Primeyard · 396.00

### Money · Primeyard

Table `b0267_cash`.

- **Payer** (`payer_name`, string)
- **Paid** (`paid_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Currency** (`currency_code`, string)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Permit Tracker cash 1 · Linh Tran Primeyard · Primeyard · 335.00
- Permit Tracker cash 2 · Jiwoo Nguyen Primeyard · Primeyard · 359.00
- Permit Tracker cash 3 · An Tran Primeyard · Primeyard · 383.00
- Permit Tracker cash 4 · Riku Nguyen Primeyard · Primeyard · 407.00

### Crew · Shanghai

Table `b0267_crew`.

- **Role title** (`role_title`, string)
- **Active** (`active_crew`, bool)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Overtime ok** (`overtime_ok`, bool)
- **Crew note** (`crew_note`, text)

Sample rows already loaded:

- Permit Tracker crew 1 · Hana Tran Primeyard · Primeyard · 346.00
- Permit Tracker crew 2 · Kenji Nguyen Primeyard · Primeyard · 370.00
- Permit Tracker crew 3 · Mei Tran Primeyard · Primeyard · 394.00
- Permit Tracker crew 4 · Sora Nguyen Primeyard · Primeyard · 418.00

### Suppliers · Permit Tracker

Table `b0267_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Lead days** (`lead_days`, int)
- **Ships from** (`warehouse_name`, string)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Permit Tracker supply 1 · Minh Tran Primeyard · Primeyard · 357.00
- Permit Tracker supply 2 · Aya Nguyen Primeyard · Primeyard · 381.00
- Permit Tracker supply 3 · Wei Tran Primeyard · Primeyard · 405.00
- Permit Tracker supply 4 · Haruto Nguyen Primeyard · Primeyard · 429.00

### Diary · Primeyard

Table `b0267_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)

Sample rows already loaded:

- Permit Tracker diary 1 · Linh Tran Primeyard · Primeyard · 368.00
- Permit Tracker diary 2 · Jiwoo Nguyen Primeyard · Primeyard · 392.00
- Permit Tracker diary 3 · An Tran Primeyard · Primeyard · 416.00
- Permit Tracker diary 4 · Riku Nguyen Primeyard · Primeyard · 440.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Primeyard Owner | admin@example.com | password | Every book, settings, and users |
| Hana Tran Primeyard | manager@permit-tracker.test | password | Money, crew, and suppliers |
| Kenji Nguyen Primeyard | staff@permit-tracker.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Permit Tracker**. The first sample already there is “Permit Tracker record 1 · Hana Tran Primeyard · Primeyard”.
3. The lead checks **Money · Primeyard** and marks what was paid.
4. Crew changes go on **Crew · Shanghai**. Supplier changes go on **Suppliers · Permit Tracker**.
5. The day closes with a line on **Diary · Primeyard**.
6. Settings is where the owner changes the logo, the China tax, or the CNY label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Primeyard.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Primeyard uses it for the desk assistant: draft a reply, summarize **Diary · Primeyard**, or turn a construction note into a customer message in the language of China.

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

Primeyard uses it when a CNY document has to print in the script Shanghai actually uses. An invoice prefix `PRIM-0267`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Permit Tracker stay readable in the local script. A post, a knowledge article, or a record title from **Permit Tracker** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Primeyard in Shanghai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in CNY
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for China and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

