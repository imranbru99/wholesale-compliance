# Pebblebarn

For wholesale in Medellin, Pebblebarn uses Wholesale Compliance instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Pebblebarn](docs/screenshots/dashboard.svg)

Wholesale Compliance is the wholesale desk Pebblebarn runs in Medellin, Colombia. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in COP. Tax is seeded as IVA at 19%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Pebblebarn
- Admin at `/admin` with a dashboard that counts every book in COP
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `PEBB-0792`
- Three roles: owner, lead, and floor
- Sample rows that name Pebblebarn and are not the rows of another app
- Chat on the public site
- Colombia profile: COP, IVA 19%, timezone America/Bogota, locale es_CO, address 892 Carrera 70
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Pebblebarn uses Wholesale Compliance to keep the day's work in Medellin: the main record, the people who pay, the money in COP, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `PEBB-0792`

This copy is seeded for Colombia (COP, IVA 19%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Pebblebarn only.

## Books

### Wholesale Compliance

Table `b0792_record`.

- **Control** (`control_name`, string)
- **Rule reference** (`rule_ref`, string)
- **Findings** (`finding_count`, int)
- **Window end** (`window_end`, datetime)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Wholesale Compliance record 1 · Mateo Costa Pebblebarn · Pebblebarn · 688.00
- Wholesale Compliance record 2 · Sofia Almeida Pebblebarn · Pebblebarn · 712.00
- Wholesale Compliance record 3 · Camila Costa Pebblebarn · Pebblebarn · 736.00
- Wholesale Compliance record 4 · Andre Almeida Pebblebarn · Pebblebarn · 760.00

### Accounts · Wholesale Compliance

Table `b0792_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Priority** (`priority_band`, select)
- **External reference** (`external_ref`, string)
- **Renewal** (`renewal_on`, date)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Wholesale Compliance party 1 · Lucia Costa Pebblebarn · Pebblebarn · 699.00
- Wholesale Compliance party 2 · Diego Almeida Pebblebarn · Pebblebarn · 723.00
- Wholesale Compliance party 3 · Valentina Costa Pebblebarn · Pebblebarn · 747.00
- Wholesale Compliance party 4 · Noah Almeida Pebblebarn · Pebblebarn · 771.00

### Money · Pebblebarn

Table `b0792_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Issued** (`issued_on`, date)
- **Net** (`net_amount`, decimal)
- **Paid** (`paid_amount`, decimal)

Sample rows already loaded:

- Wholesale Compliance cash 1 · Isabella Costa Pebblebarn · Pebblebarn · 710.00
- Wholesale Compliance cash 2 · Leo Almeida Pebblebarn · Pebblebarn · 734.00
- Wholesale Compliance cash 3 · Maya Costa Pebblebarn · Pebblebarn · 758.00
- Wholesale Compliance cash 4 · Owen Almeida Pebblebarn · Pebblebarn · 782.00

### Crew · Medellin

Table `b0792_crew`.

- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Shift** (`shift_name`, select)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)

Sample rows already loaded:

- Wholesale Compliance crew 1 · Mateo Costa Pebblebarn · Pebblebarn · 721.00
- Wholesale Compliance crew 2 · Sofia Almeida Pebblebarn · Pebblebarn · 745.00
- Wholesale Compliance crew 3 · Camila Costa Pebblebarn · Pebblebarn · 769.00
- Wholesale Compliance crew 4 · Andre Almeida Pebblebarn · Pebblebarn · 793.00

### Suppliers · Wholesale Compliance

Table `b0792_supply`.

- **Supplier SKU** (`sku_code`, string)
- **Lead days** (`lead_days`, int)
- **Preferred** (`preferred`, bool)
- **Quality ok** (`quality_ok`, bool)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Wholesale Compliance supply 1 · Lucia Costa Pebblebarn · Pebblebarn · 732.00
- Wholesale Compliance supply 2 · Diego Almeida Pebblebarn · Pebblebarn · 756.00
- Wholesale Compliance supply 3 · Valentina Costa Pebblebarn · Pebblebarn · 780.00
- Wholesale Compliance supply 4 · Noah Almeida Pebblebarn · Pebblebarn · 804.00

### Diary · Pebblebarn

Table `b0792_diary`.

- **Next step** (`next_step`, string)
- **Extra note** (`diary_note`, text)
- **Time** (`happened_at`, datetime)
- **Closed** (`closed_flag`, bool)
- **What happened** (`entry_body`, text)
- **Cost impact** (`cost_impact`, decimal)

Sample rows already loaded:

- Wholesale Compliance diary 1 · Isabella Costa Pebblebarn · Pebblebarn · 743.00
- Wholesale Compliance diary 2 · Leo Almeida Pebblebarn · Pebblebarn · 767.00
- Wholesale Compliance diary 3 · Maya Costa Pebblebarn · Pebblebarn · 791.00
- Wholesale Compliance diary 4 · Owen Almeida Pebblebarn · Pebblebarn · 815.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Pebblebarn Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Costa Pebblebarn | manager@wholesale-compliance.test | password | Money, crew, and suppliers |
| Sofia Almeida Pebblebarn | staff@wholesale-compliance.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Wholesale Compliance**. The first sample already there is “Wholesale Compliance record 1 · Mateo Costa Pebblebarn · Pebblebarn”.
3. The lead checks **Money · Pebblebarn** and marks what was paid.
4. Crew changes go on **Crew · Medellin**. Supplier changes go on **Suppliers · Wholesale Compliance**.
5. The day closes with a line on **Diary · Pebblebarn**.
6. Settings is where the owner changes the logo, the Colombia tax, or the COP label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Pebblebarn.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Pebblebarn uses it for the desk assistant: draft a reply, summarize **Diary · Pebblebarn**, or turn a wholesale note into a customer message in the language of Colombia.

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

Pebblebarn uses it when a COP document has to print in the script Medellin actually uses. An invoice prefix `PEBB-0792`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Wholesale Compliance stay readable in the local script. A post, a knowledge article, or a record title from **Wholesale Compliance** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Pebblebarn in Medellin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this wholesale desk
- Print a Unicode PDF of a record in COP
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Colombia and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

