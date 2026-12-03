# Yarrowforge

In Amsterdam, Yarrowforge runs Tax Tracker Construction as the daily book of the site, from the first quote to the paid invoice.

![Dashboard of Yarrowforge](docs/screenshots/dashboard.svg)

Tax Tracker Construction is the construction desk Yarrowforge runs in Amsterdam, Netherlands. The public site, the admin, the six books, the settings, and the sample rows below belong to this business. Money is stored in EUR. Tax is seeded as BTW at 21%.

## Every feature in this app

- Public home, services, about, contact, blog, and knowledge base, branded for Yarrowforge
- Admin at `/admin` with a dashboard that counts every book in EUR
- Six books, each with its own table, create, edit, delete, and search
- Settings that change the name, legal name, tagline, logo, brand color, country, city, address, timezone, locale, currency, tax name, tax rate, phone, email, WhatsApp, service area, and invoice prefix `YARR-0250`
- Three roles: owner, lead, and floor
- Sample rows that name Yarrowforge and are not the rows of another app
- Chat on the public site
- Netherlands profile: EUR, BTW 21%, timezone Europe/Amsterdam, locale nl_NL, address 350 Damrak
- Installed packages: Laravel AI Hub, Laravel Unicode PDF, and Laravel Universal Slug

## The business this app runs

Yarrowforge uses Tax Tracker Construction to keep the day's work in Amsterdam: the main record, the people who pay, the money in EUR, the crew, the suppliers, and the diary. The dashboard counts the live rows in every book. Saving Settings rewrites the public header, the footer, the logo, the color, and the admin brand.

## Settings that change the business

Open **Settings** in the admin. Saving there changes the public site and the admin brand. Nothing visual is locked to the old template.

- Company name, legal name, and tagline
- Logo upload and brand color
- Country, city, address, timezone, and locale
- Currency, BTW, and tax rate
- Phone, email, WhatsApp, and service area
- Invoice prefix `YARR-0250`

This copy is seeded for Netherlands (EUR, BTW 21%). Choose another country in Settings and the currency, tax name, timezone, and locale follow that country. The sample rows in the six books belong to Yarrowforge only.

## Books

### Tax Tracker Construction

Table `b0250_record`.

- **Job code** (`job_code`, string)
- **Site** (`site_name`, string)
- **Percent done** (`percent_done`, int)
- **Window start** (`window_start`, datetime)
- **External reference** (`external_ref`, string)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Tax Tracker Construction record 1 · Elena Horvat Yarrowforge · Yarrowforge · 4790.00
- Tax Tracker Construction record 2 · Jonas Silva Yarrowforge · Yarrowforge · 4814.00
- Tax Tracker Construction record 3 · Ines Horvat Yarrowforge · Yarrowforge · 4838.00
- Tax Tracker Construction record 4 · Hugo Silva Yarrowforge · Yarrowforge · 62.00

### Accounts · Tax Tracker Construction

Table `b0250_party`.

- **Account** (`account_name`, string)
- **Contact** (`contact_name`, string)
- **Open balance** (`open_balance`, decimal)
- **Customer since** (`since_on`, date)
- **Account note** (`account_note`, text)
- **Sequence** (`sequence_no`, int)

Sample rows already loaded:

- Tax Tracker Construction party 1 · Greta Horvat Yarrowforge · Yarrowforge · 4801.00
- Tax Tracker Construction party 2 · Luca Silva Yarrowforge · Yarrowforge · 4825.00
- Tax Tracker Construction party 3 · Freya Horvat Yarrowforge · Yarrowforge · 49.00
- Tax Tracker Construction party 4 · Mateo Silva Yarrowforge · Yarrowforge · 73.00

### Money · Yarrowforge

Table `b0250_cash`.

- **Payer** (`payer_name`, string)
- **Net** (`net_amount`, decimal)
- **Money state** (`money_state`, select)
- **Chase on** (`chase_on`, date)
- **Late fee** (`late_fee`, decimal)
- **Approved** (`approved_flag`, bool)

Sample rows already loaded:

- Tax Tracker Construction cash 1 · Clara Horvat Yarrowforge · Yarrowforge · 4812.00
- Tax Tracker Construction cash 2 · Soren Silva Yarrowforge · Yarrowforge · 4836.00
- Tax Tracker Construction cash 3 · Petra Horvat Yarrowforge · Yarrowforge · 60.00
- Tax Tracker Construction cash 4 · Nolan Silva Yarrowforge · Yarrowforge · 84.00

### Crew · Amsterdam

Table `b0250_crew`.

- **Role title** (`role_title`, string)
- **Hired** (`hired_on`, date)
- **Hours this week** (`hours_week`, int)
- **Crew note** (`crew_note`, text)
- **Emergency contact** (`emergency_name`, string)
- **Language** (`language_name`, string)

Sample rows already loaded:

- Tax Tracker Construction crew 1 · Elena Horvat Yarrowforge · Yarrowforge · 4823.00
- Tax Tracker Construction crew 2 · Jonas Silva Yarrowforge · Yarrowforge · 47.00
- Tax Tracker Construction crew 3 · Ines Horvat Yarrowforge · Yarrowforge · 71.00
- Tax Tracker Construction crew 4 · Hugo Silva Yarrowforge · Yarrowforge · 95.00

### Suppliers · Tax Tracker Construction

Table `b0250_supply`.

- **Item** (`item_name`, string)
- **Next delivery** (`next_delivery`, date)
- **Preferred** (`preferred`, bool)
- **Supplier contact** (`contact_name`, string)
- **Minimum order** (`min_order`, int)
- **Tax number** (`tax_number`, string)

Sample rows already loaded:

- Tax Tracker Construction supply 1 · Greta Horvat Yarrowforge · Yarrowforge · 4834.00
- Tax Tracker Construction supply 2 · Luca Silva Yarrowforge · Yarrowforge · 58.00
- Tax Tracker Construction supply 3 · Freya Horvat Yarrowforge · Yarrowforge · 82.00
- Tax Tracker Construction supply 4 · Mateo Silva Yarrowforge · Yarrowforge · 106.00

### Diary · Yarrowforge

Table `b0250_diary`.

- **Witness** (`witness_name`, string)
- **Cost impact** (`cost_impact`, decimal)
- **Visible to the team** (`public_flag`, bool)
- **Happened** (`happened_on`, date)
- **What happened** (`entry_body`, text)
- **Severity** (`severity`, select)

Sample rows already loaded:

- Tax Tracker Construction diary 1 · Clara Horvat Yarrowforge · Yarrowforge · 45.00
- Tax Tracker Construction diary 2 · Soren Silva Yarrowforge · Yarrowforge · 69.00
- Tax Tracker Construction diary 3 · Petra Horvat Yarrowforge · Yarrowforge · 93.00
- Tax Tracker Construction diary 4 · Nolan Silva Yarrowforge · Yarrowforge · 117.00


## Roles

| Person | Email | Password | What they run |
| --- | --- | --- | --- |
| Yarrowforge Owner | admin@example.com | password | Every book, settings, and users |
| Elena Horvat Yarrowforge | manager@tax-tracker-construction.test | password | Money, crew, and suppliers |
| Jonas Silva Yarrowforge | staff@tax-tracker-construction.test | password | Daily records and the diary |

## A working day

1. The owner signs in and checks the dashboard counts.
2. Floor staff add a row to **Tax Tracker Construction**. The first sample already there is “Tax Tracker Construction record 1 · Elena Horvat Yarrowforge · Yarrowforge”.
3. The lead checks **Money · Yarrowforge** and marks what was paid.
4. Crew changes go on **Crew · Amsterdam**. Supplier changes go on **Suppliers · Tax Tracker Construction**.
5. The day closes with a line on **Diary · Yarrowforge**.
6. Settings is where the owner changes the logo, the Netherlands tax, or the EUR label the public site shows.

## Packages installed

These three packages are required in `composer.json` for Yarrowforge.

### Laravel AI Hub

[imrandevbd/laravel-ai-hub](https://packagist.org/packages/imrandevbd/laravel-ai-hub) `1.7.3`

Yarrowforge uses it for the desk assistant: draft a reply, summarize **Diary · Yarrowforge**, or turn a construction note into a customer message in the language of Netherlands.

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

Yarrowforge uses it when a EUR document has to print in the script Amsterdam actually uses. An invoice prefix `YARR-0250`, a diary line, or a supplier note can be a PDF without losing Bengali, Arabic, Hindi, Thai, CJK, or any other script.

- Unicode and RTL, with font fallback and locale presets
- Native PDF engine, plus optional Dompdf, mPDF, TCPDF, or Browsershot
- Download, stream, save, queue, cache, and attach to mail
- Watermark, encryption, headers, footers, and page numbers
- Artisan checks for fonts and a test render

### Laravel Universal Slug

[imrandevbd/laravel-universal-slug](https://packagist.org/packages/imrandevbd/laravel-universal-slug) `dev-main`

Public URLs for Tax Tracker Construction stay readable in the local script. A post, a knowledge article, or a record title from **Tax Tracker Construction** can become a unique slug without stripping letters that are not Latin.

- Unicode-preserving, transliterated, or ASCII-only slugs
- Eloquent trait and a `#[Slug]` attribute, with numeric, random, timestamp, or date suffixes when two titles collide
- Locale scope and tenant scope so the same title can exist in two languages
- Old slugs kept for a 301 redirect
- Reserved words skipped, stopwords for several languages, and `slug:generate`, `slug:regenerate`, `slug:prune`, `slug:audit`

## What this desk can do

- Run the public site and the admin for Yarrowforge in Amsterdam
- Change every visual setting: logo, name, color, country, currency, and tax
- Add, edit, search, and delete rows on all six books
- Sign in as owner, lead, or floor, each with the password `password`
- Ask the AI hub about this construction desk
- Print a Unicode PDF of a record in EUR
- Give blog posts and record titles a unique slug in the local language

The six books are lists with the columns above. They do not open a till, seat a table, or post a general-ledger entry by themselves. The packages add the assistant, the PDF, and the slug. The country list in Settings covers the seeded profile for Netherlands and the other countries in the office catalog, so the owner can switch currency and tax without editing code.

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

