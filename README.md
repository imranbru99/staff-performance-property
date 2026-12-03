# Beacontable

Staff Performance Property at Beacontable is how a Dublin portfolio opens the day: who is booked, what is owed, and what is running low.

![Dashboard of Beacontable](docs/screenshots/dashboard.svg)

Staff Performance Property is the real estate desk Beacontable runs in Dublin, Ireland. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as VAT at 23%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Beacontable
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `BEAC-0428`
- Three roles: owner, lead, and floor
- Sample rows that name Beacontable and are not the rows of another app
- Chat on the public site
- Ireland profile: EUR, VAT 23%, timezone Europe/Dublin, locale en_IE, address 528 Grafton Street
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Beacontable uses Staff Performance Property to keep the day's work in Dublin: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, VAT, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `BEAC-0428`

This copy is seeded for Ireland (EUR, VAT 23%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Beacontable only.

## Books

### Staff Performance Property

Table `b0428_record`.

- **Property code** (`property_code`, string)
- **Address** (`address_line`, string)
- **Available** (`available_on`, date)
- **Keys ready** (`keys_ready`, bool)
- **Property note** (`property_note`, text)
- **Reference** (`reference_code`, string)

Sample rows already loaded:

- Staff Performance Property record 1 · Elena Lind Beacontable · Beacontable · 3372.00
- Staff Performance Property record 2 · Jonas Keller Beacontable · Beacontable · 3396.00
- Staff Performance Property record 3 · Ines Lind Beacontable · Beacontable · 3420.00
- Staff Performance Property record 4 · Hugo Keller Beacontable · Beacontable · 3444.00

### Accounts · Staff Performance Property

Table `b0428_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Customer since** (`since_on`, date)
- **Quantity** (`quantity_count`, int)
- **Tax** (`tax_amount`, decimal)
- **Condition** (`condition_note`, text)

Sample rows already loaded:

- Staff Performance Property party 1 · Greta Lind Beacontable · Beacontable · 3383.00
- Staff Performance Property party 2 · Luca Keller Beacontable · Beacontable · 3407.00
- Staff Performance Property party 3 · Freya Lind Beacontable · Beacontable · 3431.00
- Staff Performance Property party 4 · Mateo Keller Beacontable · Beacontable · 3455.00

### Money · Beacontable

Table `b0428_cash`.

- **Currency** (`currency_code`, string)
- **Late fee** (`late_fee`, decimal)
- **Money note** (`money_note`, text)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Receipt sent** (`receipt_sent`, bool)

Sample rows already loaded:

- Staff Performance Property cash 1 · Clara Lind Beacontable · Beacontable · 3394.00
- Staff Performance Property cash 2 · Soren Keller Beacontable · Beacontable · 3418.00
- Staff Performance Property cash 3 · Petra Lind Beacontable · Beacontable · 3442.00
- Staff Performance Property cash 4 · Nolan Keller Beacontable · Beacontable · 3466.00

### Crew · Dublin

Table `b0428_crew`.

- **Skill** (`skill_name`, string)
- **Overtime ok** (`overtime_ok`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)

Sample rows already loaded:

- Staff Performance Property crew 1 · Elena Lind Beacontable · Beacontable · 3405.00
- Staff Performance Property crew 2 · Jonas Keller Beacontable · Beacontable · 3429.00
- Staff Performance Property crew 3 · Ines Lind Beacontable · Beacontable · 3453.00
- Staff Performance Property crew 4 · Hugo Keller Beacontable · Beacontable · 3477.00

### Suppliers · Staff Performance Property

Table `b0428_supply`.

- **Ships from** (`warehouse_name`, string)
- **Supply note** (`supply_note`, text)
- **Tax number** (`tax_number`, string)
- **Lead days** (`lead_days`, int)
- **Minimum order** (`min_order`, int)
- **Contract until** (`contract_until`, date)

Sample rows already loaded:

- Staff Performance Property supply 1 · Greta Lind Beacontable · Beacontable · 3416.00
- Staff Performance Property supply 2 · Luca Keller Beacontable · Beacontable · 3440.00
- Staff Performance Property supply 3 · Freya Lind Beacontable · Beacontable · 3464.00
- Staff Performance Property supply 4 · Mateo Keller Beacontable · Beacontable · 3488.00

### Diary · Beacontable

Table `b0428_diary`.

- **Witness** (`witness_name`, string)
- **Minutes** (`minutes_spent`, int)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)
- **Closed** (`closed_flag`, bool)

Sample rows already loaded:

- Staff Performance Property diary 1 · Clara Lind Beacontable · Beacontable · 3427.00
- Staff Performance Property diary 2 · Soren Keller Beacontable · Beacontable · 3451.00
- Staff Performance Property diary 3 · Petra Lind Beacontable · Beacontable · 3475.00
- Staff Performance Property diary 4 · Nolan Keller Beacontable · Beacontable · 3499.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Beacontable Owner | admin@example.com | password | Every book, settings, and users |
| Elena Lind Beacontable | manager@staff-performance-property.test | password | Money, crew, and suppliers |
| Jonas Keller Beacontable | staff@staff-performance-property.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Staff Performance Property**. The first sample already there is “Staff Performance Property record 1 · Elena Lind Beacontable · Beacontable”.
3. The lead checks **Money · Beacontable** and marks what was paid.
4. Crew changes go on **Crew · Dublin**. Supplier changes go on **Suppliers · Staff Performance Property**.
5. The day closes with a line on **Diary · Beacontable**.
6. Settings is where the owner changes the logo, the Ireland tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Beacontable.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Beacontable uses it for the desk assistant: draft a reply, summarize **Diary · Beacontable**, or turn a real estate note into a customer message in the language of Ireland.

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

Beacontable uses it when a EUR document has to print in the script Dublin actually uses. An invoice prefix `BEAC-0428`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Staff Performance Property stay readable in the local script. A post, a knowledge article, or a record title from **Staff Performance Property** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Beacontable in Dublin
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this real estate desk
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

