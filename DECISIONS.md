# Architectural & Product Decisions (`DECISIONS.md`)

## 1. Key Technical Choices
- **Laravel 13 + MySQL:** Chosen for clean MVC routing, Eloquent JSON casting for structured website sections (`hero`, `about`, `services`, `contact`), and reliable relational storage.
- **Google Gemini 2.5 Flash (REST API via Laravel HTTP Client):** Selected for fast, low-latency structured JSON extraction and section-level copy generation without heavy SDK overhead.
- **Two-Stage Anti-Hallucination Pipeline (`analyze` -> `clarify` -> `generate`):** Instead of generating HTML in one shot, the system first extracts verified facts, flags missing fields, detects conflicting data across sources (e.g., mismatched phone numbers), and identifies duplicate business entities—forcing user confirmation before generation.
- **Safe Public Web Extraction:** Implemented graceful handling for social media URLs that block scraping (such as Instagram/Facebook) by alerting the user instead of failing silently or guessing data.
- **Section-Level Granularity:** Stored each website section independently in JSON so users can manually edit or AI-regenerate a single section without overwriting approved content.

## 2. What Was Cut (Scope Trade-offs for Timebox)
- **Full OCR / Image Vision Parsing:** Prioritized deterministic text/document ingestion (`.txt`, `.csv`, `.json`, `.md`, `.html`) and public URL scraping over heavy OCR binaries to keep local XAMPP setup zero-dependency and reliable.
- **Multi-Theme Drag-and-Drop Builder:** Focused on one clean, responsive Tailwind CSS business template with verified content accuracy rather than multiple unverified visual themes.
- **Custom Domain Mapping:** Implemented clean slug-based public URLs (`/site/{slug}`) to demonstrate immediate public publishing locally.

## 3. What's Next (Future Roadmap)
- Add PDF (`smalot/pdfparser`) and multimodal image/menu extraction using Gemini Vision.
- Add automated Google Business Profile / Maps grounding verification.
- Support custom themes, color palettes, and one-click static HTML export.
