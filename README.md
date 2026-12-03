# Yarrowmill

Yarrowmill in Mumbai: For hospitality in Mumbai, Yarrowmill uses Restaurant Hotel Connector instead of a notebook, a spreadsheet, and a separate till.

![Dashboard of Yarrowmill](docs/screenshots/dashboard.svg)

Restaurant Hotel Connector is the hospitality desk Yarrowmill runs in Mumbai, India. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in INR. Tax is seeded as GST at 18%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowmill
- Admin at `/admin` with a dashboard that counts every book in INR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0600`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowmill and are not the rows of another app
- Chat on the public site
- India profile: INR, GST 18%, timezone Asia/Kolkata, locale en_IN, address 700 Linking Road
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowmill uses Restaurant Hotel Connector to keep the day's work in Mumbai: the main record, the people who pay, the money in INR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, GST, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0600`

This copy is seeded for India (INR, GST 18%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowmill only.

## Books

### Restaurant Hotel Connector

Table `b0600_record`.

- **Folio** (`folio_no`, string)
- **Room** (`room_code`, string)
- **Checked in** (`checked_in`, bool)
- **Tax** (`tax_amount`, decimal)
- **Balance** (`balance_due`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Restaurant Hotel Connector record 1 · Amina Ali Yarrowmill · Yarrowmill · 1840.00
- Restaurant Hotel Connector record 2 · Yusuf Akter Yarrowmill · Yarrowmill · 1864.00
- Restaurant Hotel Connector record 3 · Noor Ali Yarrowmill · Yarrowmill · 1888.00
- Restaurant Hotel Connector record 4 · Farid Akter Yarrowmill · Yarrowmill · 1912.00

### Accounts · Restaurant Hotel Connector

Table `b0600_party`.

- **Guest** (`guest_name`, string)
- **Folio** (`folio_no`, string)
- **Nights** (`nights`, int)
- **Window start** (`window_start`, datetime)
- **Balance** (`balance_due`, decimal)
- **Renewal** (`renewal_on`, date)

Sample rows already loaded:

- Restaurant Hotel Connector party 1 · Hana Ali Yarrowmill · Yarrowmill · 1851.00
- Restaurant Hotel Connector party 2 · Imran Akter Yarrowmill · Yarrowmill · 1875.00
- Restaurant Hotel Connector party 3 · Sadia Ali Yarrowmill · Yarrowmill · 1899.00
- Restaurant Hotel Connector party 4 · Rahim Akter Yarrowmill · Yarrowmill · 1923.00

### Money · Yarrowmill

Table `b0600_cash`.

- **Money record** (`money_title`, string)
- **Net** (`net_amount`, decimal)
- **Method** (`method_name`, select)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant Hotel Connector cash 1 · Lamia Ali Yarrowmill · Yarrowmill · 1862.00
- Restaurant Hotel Connector cash 2 · Kabir Akter Yarrowmill · Yarrowmill · 1886.00
- Restaurant Hotel Connector cash 3 · Nusrat Ali Yarrowmill · Yarrowmill · 1910.00
- Restaurant Hotel Connector cash 4 · Tariq Akter Yarrowmill · Yarrowmill · 1934.00

### Crew · Mumbai

Table `b0600_crew`.

- **Person** (`crew_name`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Active** (`active_crew`, bool)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Restaurant Hotel Connector crew 1 · Amina Ali Yarrowmill · Yarrowmill · 1873.00
- Restaurant Hotel Connector crew 2 · Yusuf Akter Yarrowmill · Yarrowmill · 1897.00
- Restaurant Hotel Connector crew 3 · Noor Ali Yarrowmill · Yarrowmill · 1921.00
- Restaurant Hotel Connector crew 4 · Farid Akter Yarrowmill · Yarrowmill · 1945.00

### Suppliers · Restaurant Hotel Connector

Table `b0600_supply`.

- **Supplier** (`supplier_name`, string)
- **Lead days** (`lead_days`, int)
- **Supplier contact** (`contact_name`, string)
- **Contract until** (`contract_until`, date)
- **Quality ok** (`quality_ok`, bool)
- **Currency** (`currency_code`, string)

Sample rows already loaded:

- Restaurant Hotel Connector supply 1 · Hana Ali Yarrowmill · Yarrowmill · 1884.00
- Restaurant Hotel Connector supply 2 · Imran Akter Yarrowmill · Yarrowmill · 1908.00
- Restaurant Hotel Connector supply 3 · Sadia Ali Yarrowmill · Yarrowmill · 1932.00
- Restaurant Hotel Connector supply 4 · Rahim Akter Yarrowmill · Yarrowmill · 1956.00

### Diary · Yarrowmill

Table `b0600_diary`.

- **Entry** (`entry_title`, string)
- **Closed** (`closed_flag`, bool)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Visible to the team** (`public_flag`, bool)
- **Extra note** (`diary_note`, text)

Sample rows already loaded:

- Restaurant Hotel Connector diary 1 · Lamia Ali Yarrowmill · Yarrowmill · 1895.00
- Restaurant Hotel Connector diary 2 · Kabir Akter Yarrowmill · Yarrowmill · 1919.00
- Restaurant Hotel Connector diary 3 · Nusrat Ali Yarrowmill · Yarrowmill · 1943.00
- Restaurant Hotel Connector diary 4 · Tariq Akter Yarrowmill · Yarrowmill · 1967.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowmill Owner | admin@example.com | password | Every book, settings, and users |
| Amina Ali Yarrowmill | manager@restaurant-hotel-connector.test | password | Money, crew, and suppliers |
| Yusuf Akter Yarrowmill | staff@restaurant-hotel-connector.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Restaurant Hotel Connector**. The first sample already there is “Restaurant Hotel Connector record 1 · Amina Ali Yarrowmill · Yarrowmill”.
3. The lead checks **Money · Yarrowmill** and marks what was paid.
4. Crew changes go on **Crew · Mumbai**. Supplier changes go on **Suppliers · Restaurant Hotel Connector**.
5. The day closes with a line on **Diary · Yarrowmill**.
6. Settings is where the owner changes the logo, the India tax, or the INR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowmill.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowmill uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowmill**, or turn a hospitality note into a customer message in the language of India.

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

Yarrowmill uses it when a INR document has to print in the script Mumbai actually uses. An invoice prefix `YARR-0600`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Restaurant Hotel Connector stay readable in the local script. A post, a knowledge article, or a record title from **Restaurant Hotel Connector** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowmill in Mumbai
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this hospitality desk
- Print a Unicode PDF of a record in INR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for India and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

