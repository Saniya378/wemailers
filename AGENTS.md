# AGENTS.md — WeMailers Pvt. Ltd.

Permanent project development instructions for the **WeMailers Pvt. Ltd.** corporate website (`https://wemailers.com`).

## 1. Project Overview

- **Company:** WeMailers Pvt. Ltd.
- **Domain:** https://wemailers.com
- **Purpose:** Corporate digital marketing agency website targeting international businesses.
- **Design Direction:** Premium, modern, clean, light theme; fully responsive across mobile, tablet, and desktop viewports.

## 2. Technology Stack

- **Backend:** Laravel 12 (PHP ^8.2)
- **Templating:** Laravel Blade (layouts, reusable components, and partials)
- **Styling:** Tailwind CSS v4 (`@tailwindcss/vite`)
- **Interactivity:** Alpine.js (for lightweight, declarative UI interactions where appropriate)
- **Asset Bundling:** Vite 7 (`laravel-vite-plugin`)
- **Database:** MySQL (`wemailers_db`)

## 3. Architecture & Coding Standards

- Follow Laravel 12 conventions and best practices.
- Keep controllers thin; use Form Requests for validation and dedicated service/action classes when business logic grows.
- Use named routes in `routes/web.php` and organize Blade views cleanly (e.g., `layouts/`, `components/`, `pages/`, `partials/`).
- Do not modify existing working configurations without a clear, documented reason.
- Do not install unnecessary Composer or npm packages.
- Do not create unnecessary documentation files or folders.
- Keep code production-oriented, readable, and easy to maintain.

## 4. Phased Development & Content Rules

- **Public Website First:** Build and finalize the public-facing website before starting any admin panel work.
- **Admin Panel Deferred:** Do **not** build the admin panel until the public website is completed and explicitly approved.
- **Excluded Sections (Current Stage):** Do **not** create Case Studies or Portfolio sections at this stage.
- **No Fabricated Claims:** Never invent client testimonials, company statistics, awards, certifications, or achievements. Only use verified or placeholder-free real copy approved for WeMailers Pvt. Ltd.

## 5. Verification Checklist

Before concluding any implementation phase:
- Run `php artisan test` to verify all feature and unit tests pass.
- Run `vendor/bin/pint --test` (or `vendor/bin/pint`) to ensure PSR-12 / Laravel code style compliance.
- Run `npm run build` to verify Vite and Tailwind CSS assets compile cleanly without errors.
