# AI Business Website Builder (Laravel + MySQL + Gemini API)

## Overview
An end-to-end AI Website Builder built with Laravel 13, MySQL, Tailwind CSS, and Google Gemini 2.5 Flash. It collects business information from user notes, uploaded documents (`.txt`, `.csv`, `.json`, `.md`), public URLs, and web search snippets, verifies missing or conflicting facts before generation (Zero Hallucination policy), supports section-level manual editing and single-section AI regeneration, and publishes live websites to clean public URLs (`/site/{slug}`).

## Setup & Local Execution
1. Clone the repository and enter the project directory.
2. Install dependencies: `composer install`
3. Copy `.env.example` to `.env` and run `php artisan key:generate`
4. Configure MySQL credentials (`DB_DATABASE=ai_site_builder`) and add your `GEMINI_API_KEY` in `.env`.
5. Run database migrations: `php artisan migrate`
6. Start the server: `php artisan serve` and open `http://127.0.0.1:8000`.
