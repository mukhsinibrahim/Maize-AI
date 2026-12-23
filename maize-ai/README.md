<div align="center">

# 🌽

# Tanzania Maize AI

*Practical, region-aware maize farming guidance for Tanzanian smallholder farmers, powered by Google Gemini.*

![Laravel 11+](https://img.shields.io/badge/Laravel-11%2B-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP 8.3+](https://img.shields.io/badge/PHP-8.3%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Google Gemini 3.5 Flash-Lite](https://img.shields.io/badge/Google%20Gemini-3.5%20Flash--Lite-15803D?style=flat-square&logo=googlegemini&logoColor=white)
[![License: MIT](https://img.shields.io/badge/License-MIT-052E16?style=flat-square)](../LICENSE)

</div>

---

## Overview

**Tanzania Maize AI** is a focused agricultural Q&A web assistant tailored to maize cultivation across Tanzania, covering regions such as Arusha, Kilimanjaro, Manyara, Dodoma, Morogoro, Iringa, Mbeya, Ruvuma, Tabora, Mwanza, and Kigoma.

It helps farmers, students, and extension workers with seed varieties, planting seasons (*Masika*, *Vuli*, and *Msimu*), soil and fertilizer management, pest and disease control (especially Fall Armyworm), harvesting, and post-harvest storage—while politely redirecting off-topic questions and avoiding invented chemical dosage rates.

## Features

- **Maize-Green Hero & Chat UI** — Responsive dark-to-light maize-green gradient interface (`resources/views/maize/chat.blade.php`) with subtle particle lighting, smooth hero-to-chat transition, Markdown formatting, and inline error feedback.
- **12-Message Contextual Memory** — Persists conversations and messages in MySQL (`maize_conversations` and `maize_messages`) and sends the latest 12 messages in chronological order to Gemini for multi-turn follow-ups.
- **Session Persistence & `+ New Chat` Reset** — Restores active threads automatically via `localStorage` (`maize_ai_conversation_uuid`) and lets users start a fresh conversation anytime with `+ New Chat`.
- **Safe & Scoped Guardrails** — Domain-locked system instructions, API rate limiting (`throttle:10,1`), and server-side header authentication (`x-goog-api-key`) so API keys are never exposed to the client or logs.

## Tech Stack

- **Backend:** Laravel 11+ (PHP 8.3+)
- **Database:** MySQL (`maize_conversations`, `maize_messages`)
- **Frontend:** Laravel Blade + Vanilla HTML5, CSS3, and JavaScript
- **AI Model:** Google Gemini API (`gemini-3.5-flash-lite`)

## Setup & Installation

1. **Clone the repository and enter the `maize-ai` project directory:**

   ```bash
   git clone https://github.com/mukhsinibrahim/Maize-AI.git
   cd Maize-AI/maize-ai
   ```

2. **Install PHP dependencies:**

   ```bash
   composer install
   ```

3. **Create and configure your `.env` file:**

   ```bash
   # macOS / Linux / Git Bash
   cp .env.example .env

   # Windows PowerShell
   Copy-Item .env.example .env
   ```

   Create the `maize_ai` database in MySQL / MySQL Workbench if it does not exist yet, then configure `DB_DATABASE=maize_ai`, `DB_USERNAME`, `DB_PASSWORD`, `GEMINI_API_KEY`, and `GEMINI_MODEL=gemini-3.5-flash-lite`.

4. **Generate the application encryption key:**

   ```bash
   php artisan key:generate
   ```

5. **Run database migrations:**

   ```bash
   php artisan migrate
   ```

6. **Start the local development server:**

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000` in your browser (also accessible at `http://127.0.0.1:8000/maize-ai`).

## Environment Variables

| Variable | Example / Placeholder | Description |
| :--- | :--- | :--- |
| `DB_CONNECTION` | `mysql` | Database driver |
| `DB_HOST` | `127.0.0.1` | MySQL server host |
| `DB_PORT` | `3306` | MySQL server port |
| `DB_DATABASE` | `maize_ai` | MySQL database name |
| `DB_USERNAME` | `root` | MySQL username |
| `DB_PASSWORD` | *(empty or `your_db_password`)* | MySQL password |
| `GEMINI_API_KEY` | `your_actual_gemini_api_key` | Google Gemini API key from Google AI Studio |
| `GEMINI_MODEL` | `gemini-3.5-flash-lite` | Gemini model identifier |

## Notes

- **Windows Local SSL Compatibility:** In `MaizeAIController`, `withoutVerifying()` is strictly gated behind `app()->environment('local')` to avoid Windows local cURL CA bundle errors (`cURL error 60`). Full SSL certificate verification remains enforced in `production` and all non-local environments.
- **Agricultural Advisory Disclaimer:** AI responses are provided for general educational guidance. Farmers should always follow official product labels and confirm important soil, pest, disease, and input decisions with a qualified local agricultural extension officer (*Afisa Ugani*).

## Author & License

- **Author:** **Mukhsin Ibrahim Kalage** ([@mukhsinibrahim](https://github.com/mukhsinibrahim))
- **License:** Released under the MIT License — see the [LICENSE](../LICENSE) file for details.
