# Sablehouse

Sablehouse keeps Manufacturing Growth on one screen so a manufacturing team in Buenos Aires can see jobs, stock, and cash together.

![Dashboard of Sablehouse](docs/screenshots/dashboard.svg)

Manufacturing Growth is the manufacturing desk Sablehouse runs in Buenos Aires, Argentina. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in ARS. Tax is seeded as IVA at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Sablehouse
- Admin at `/admin` with a dashboard that counts every book in ARS
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `SABL-0195`
- Three roles: owner, lead, and floor
- Sample rows that name Sablehouse and are not the rows of another app
- Chat on the public site
- Argentina profile: ARS, IVA 21%, timezone America/Argentina/Buenos_Aires, locale es_AR, address 295 Avenida Corrientes
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Sablehouse uses Manufacturing Growth to keep the day's work in Buenos Aires: the main record, the people who pay, the money in ARS, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, IVA, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `SABL-0195`

This copy is seeded for Argentina (ARS, IVA 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Sablehouse only.

## Books

### Manufacturing Growth

Table `b0195_record`.

- **Work order** (`work_order_no`, string)
- **Batch** (`batch_code`, string)
- **Good quantity** (`qty_good`, int)
- **Reference** (`reference_code`, string)
- **Amount** (`money_amount`, decimal)
- **Source** (`source_name`, string)

Sample rows already loaded:

- Manufacturing Growth record 1 · Mateo Duarte Sablehouse · Sablehouse · 3745.00
- Manufacturing Growth record 2 · Sofia Cunha Sablehouse · Sablehouse · 3769.00
- Manufacturing Growth record 3 · Camila Duarte Sablehouse · Sablehouse · 3793.00
- Manufacturing Growth record 4 · Andre Cunha Sablehouse · Sablehouse · 3817.00

### Accounts · Manufacturing Growth

Table `b0195_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **City** (`city_name`, string)
- **Owner** (`owner_name`, string)
- **Location** (`location_name`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Manufacturing Growth party 1 · Lucia Duarte Sablehouse · Sablehouse · 3756.00
- Manufacturing Growth party 2 · Diego Cunha Sablehouse · Sablehouse · 3780.00
- Manufacturing Growth party 3 · Valentina Duarte Sablehouse · Sablehouse · 3804.00
- Manufacturing Growth party 4 · Noah Cunha Sablehouse · Sablehouse · 3828.00

### Money · Sablehouse

Table `b0195_cash`.

- **Payer** (`payer_name`, string)
- **Issued** (`issued_on`, date)
- **Paid** (`paid_amount`, decimal)
- **Reference** (`reference_code`, string)
- **Chase on** (`chase_on`, date)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Manufacturing Growth cash 1 · Isabella Duarte Sablehouse · Sablehouse · 3767.00
- Manufacturing Growth cash 2 · Leo Cunha Sablehouse · Sablehouse · 3791.00
- Manufacturing Growth cash 3 · Maya Duarte Sablehouse · Sablehouse · 3815.00
- Manufacturing Growth cash 4 · Owen Cunha Sablehouse · Sablehouse · 3839.00

### Crew · Buenos Aires

Table `b0195_crew`.

- **Role title** (`role_title`, string)
- **Shift** (`shift_name`, select)
- **Skill** (`skill_name`, string)
- **Review** (`review_on`, date)
- **Crew note** (`crew_note`, text)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Manufacturing Growth crew 1 · Mateo Duarte Sablehouse · Sablehouse · 3778.00
- Manufacturing Growth crew 2 · Sofia Cunha Sablehouse · Sablehouse · 3802.00
- Manufacturing Growth crew 3 · Camila Duarte Sablehouse · Sablehouse · 3826.00
- Manufacturing Growth crew 4 · Andre Cunha Sablehouse · Sablehouse · 3850.00

### Suppliers · Manufacturing Growth

Table `b0195_supply`.

- **Item** (`item_name`, string)
- **Pack quantity** (`pack_qty`, int)
- **Last cost** (`last_cost`, decimal)
- **Preferred** (`preferred`, bool)
- **Ships from** (`warehouse_name`, string)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Manufacturing Growth supply 1 · Lucia Duarte Sablehouse · Sablehouse · 3789.00
- Manufacturing Growth supply 2 · Diego Cunha Sablehouse · Sablehouse · 3813.00
- Manufacturing Growth supply 3 · Valentina Duarte Sablehouse · Sablehouse · 3837.00
- Manufacturing Growth supply 4 · Noah Cunha Sablehouse · Sablehouse · 3861.00

### Diary · Sablehouse

Table `b0195_diary`.

- **Owner** (`owner_name`, string)
- **Follow up** (`follow_up_on`, date)
- **Severity** (`severity`, select)
- **File reference** (`attachment_ref`, string)
- **Minutes** (`minutes_spent`, int)
- **Happened** (`happened_on`, date)

Sample rows already loaded:

- Manufacturing Growth diary 1 · Isabella Duarte Sablehouse · Sablehouse · 3800.00
- Manufacturing Growth diary 2 · Leo Cunha Sablehouse · Sablehouse · 3824.00
- Manufacturing Growth diary 3 · Maya Duarte Sablehouse · Sablehouse · 3848.00
- Manufacturing Growth diary 4 · Owen Cunha Sablehouse · Sablehouse · 3872.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Sablehouse Owner | admin@example.com | password | Every book, settings, and users |
| Mateo Duarte Sablehouse | manager@manufacturing-growth.test | password | Money, crew, and suppliers |
| Sofia Cunha Sablehouse | staff@manufacturing-growth.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Manufacturing Growth**. The first sample already there is “Manufacturing Growth record 1 · Mateo Duarte Sablehouse · Sablehouse”.
3. The lead checks **Money · Sablehouse** and marks what was paid.
4. Crew changes go on **Crew · Buenos Aires**. Supplier changes go on **Suppliers · Manufacturing Growth**.
5. The day closes with a line on **Diary · Sablehouse**.
6. Settings is where the owner changes the logo, the Argentina tax, or the ARS label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Sablehouse.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Sablehouse uses it for the desk assistant: draft a reply, summarize **Diary · Sablehouse**, or turn a manufacturing note into a customer message in the language of Argentina.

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

Sablehouse uses it when a ARS document has to print in the script Buenos Aires actually uses. An invoice prefix `SABL-0195`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Manufacturing Growth stay readable in the local script. A post, a knowledge article, or a record title from **Manufacturing Growth** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Sablehouse in Buenos Aires
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this manufacturing desk
- Print a Unicode PDF of a record in ARS
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Argentina and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

