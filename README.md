# Lumengate

Appointment Lawyer at Lumengate is how a Austin office opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Lumengate](docs/screenshots/dashboard.svg)

Appointment Lawyer is the professional services desk Lumengate runs in Austin, United States. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in USD. Tax is seeded as Sales tax at 8.25%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Lumengate
- Admin at `/admin` with a dashboard that counts every book in USD
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `LUME-0604`
- Three roles: owner, lead, and floor
- Sample rows that name Lumengate and are not the rows of another app
- Chat on the public site
- United States profile: USD, Sales tax 8.25%, timezone America/Chicago, locale en_US, address 704 Congress Avenue
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Lumengate uses Appointment Lawyer to keep the day's work in Austin: the main record, the people who pay, the money in USD, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, Sales tax, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `LUME-0604`

This copy is seeded for United States (USD, Sales tax 8.25%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Lumengate only.

## Books

### Appointment Lawyer

Table `b0604_record`.

- **Visit** (`visit_title`, string)
- **Booked for** (`booked_for`, datetime)
- **Fee** (`visit_fee`, decimal)
- **Opened** (`opened_on`, date)
- **Billable** (`billable`, bool)
- **Priority** (`priority_band`, select)

Sample rows already loaded:

- Appointment Lawyer record 1 · Mateo Santos Lumengate · Lumengate · 1916.00
- Appointment Lawyer record 2 · Sofia Oliveira Lumengate · Lumengate · 1940.00
- Appointment Lawyer record 3 · Camila Santos Lumengate · Lumengate · 1964.00
- Appointment Lawyer record 4 · Andre Oliveira Lumengate · Lumengate · 1988.00

### Accounts · Appointment Lawyer

Table `b0604_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Reference** (`reference_code`, string)
- **Opened** (`opened_on`, date)
- **Approved** (`approved_flag`, bool)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Appointment Lawyer party 1 · Lucia Santos Lumengate · Lumengate · 1927.00
- Appointment Lawyer party 2 · Diego Oliveira Lumengate · Lumengate · 1951.00
- Appointment Lawyer party 3 · Valentina Santos Lumengate · Lumengate · 1975.00
- Appointment Lawyer party 4 · Noah Oliveira Lumengate · Lumengate · 1999.00

### Money · Lumengate

Table `b0604_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)
- **Money note** (`money_note`, text)

Sample rows already loaded:

- Appointment Lawyer cash 1 · Isabella Santos Lumengate · Lumengate · 1938.00
- Appointment Lawyer cash 2 · Leo Oliveira Lumengate · Lumengate · 1962.00
- Appointment Lawyer cash 3 · Maya Santos Lumengate · Lumengate · 1986.00
- Appointment Lawyer cash 4 · Owen Oliveira Lumengate · Lumengate · 2010.00

### Crew · Austin

Table `b0604_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Active** (`active_crew`, bool)
- **Station** (`station_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Badge** (`badge_code`, string)

Sample rows already loaded:

- Appointment Lawyer crew 1 · Mateo Santos Lumengate · Lumengate · 1949.00
- Appointment Lawyer crew 2 · Sofia Oliveira Lumengate · Lumengate · 1973.00
- Appointment Lawyer crew 3 · Camila Santos Lumengate · Lumengate · 1997.00
- Appointment Lawyer crew 4 · Andre Oliveira Lumengate · Lumengate · 2021.00

### Suppliers · Appointment Lawyer

Table `b0604_supply`.

- **Supplier** (`supplier_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Appointment Lawyer supply 1 · Lucia Santos Lumengate · Lumengate · 1960.00
- Appointment Lawyer supply 2 · Diego Oliveira Lumengate · Lumengate · 1984.00
- Appointment Lawyer supply 3 · Valentina Santos Lumengate · Lumengate · 2008.00
- Appointment Lawyer supply 4 · Noah Oliveira Lumengate · Lumengate · 2032.00

### Diary · Lumengate

Table `b0604_diary`.

- **Entry** (`entry_title`, string)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Appointment Lawyer diary 1 · Isabella Santos Lumengate · Lumengate · 1971.00
- Appointment Lawyer diary 2 · Leo Oliveira Lumengate · Lumengate · 1995.00
- Appointment Lawyer diary 3 · Maya Santos Lumengate · Lumengate · 2019.00
- Appointment Lawyer diary 4 · Owen Oliveira Lumengate · Lumengate · 2043.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Lumengate Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Santos Lumengate | manager@appointment-lawyer.test | password | Money, crew, and suppliers |
| Sofia Oliveira Lumengate | staff@appointment-lawyer.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Appointment Lawyer**. The first sample already there is “Appointment Lawyer record 1 · Mateo Santos Lumengate · Lumengate”.
3. The lead checks **Money · Lumengate** and marks what was paid.
4. Crew changes go on **Crew · Austin**. Supplier changes go on **Suppliers · Appointment Lawyer**.
5. The day closes with a line on **Diary · Lumengate**.
6. Settings is where the owner changes the logo, the United States tax, or the USD label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Lumengate.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Lumengate uses it for the desk assistant: draft a reply, summarize **Diary · Lumengate**, or turn a professional services note into a customer message in the language of United States.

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

Lumengate uses it when a USD document has to print in the script Austin actually uses. An invoice prefix `LUME-0604`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Appointment Lawyer stay readable in the local script. A post, a knowledge article, or a record title from **Appointment Lawyer** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Lumengate in Austin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this professional services desk
- Print a Unicode PDF of a record in USD
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for United States and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

