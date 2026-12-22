# Regus Digital Solutions — Engineering & Automation Samples

Sanitized reference implementations by **Sanjay Burman** (Founder & Technical Delivery Lead, Regus Digital Solutions), reflecting 17+ years of PHP/MySQL delivery, SaaS architecture, API/webhook reliability, and AI-assisted code workflows.

## Core Stack & Focus
- **Backend & Data:** PHP 8.4, Laravel 12, legacy PHP/MySQL & MariaDB maintenance, prepared statements, schema migrations
- **Infra & Edge:** Linux, Apache/Nginx, WHM/cPanel, Cloudflare DNS & routing, cron/worker guards
- **AI-Assisted Delivery:** LLM-assisted codebase tracing, test drafting, and strict manual review (security, locking, idempotency, headers)

## Included Samples
- `src/SafeRepository.php` — Prepared `mysqli` writes, explicit rollback handling, and bounded deadlock/lock-wait retries.
- `src/WebhookDispatcher.php` — Strict JSON validation and SHA-256 idempotency guards for external marketplace/carrier events.

## Active Ventures & Domains
- Regus Digital Solutions (`regusdigitalsolutions.in`) — SaaS & web engineering
- RDS Pro (`rdspro.in`) — Business & automation platforms
- FurStay (`furstay.in`) — Pet boarding operations

> Note: Production repositories and client codebases remain private under NDA; these files illustrate coding standards and review habits.
