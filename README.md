# PrimalWheat 🌾

Swedish e-commerce platform for heritage/ancient grains (kulturspannmål) — Ölandsvete, dinkel/spelt, emmer, enkorn — and related tools such as electric stone mills.

## What's inside

| Section | Description |
|---|---|
| **Webshop** | Platform-stocked grains & tools. Guest checkout with home delivery or pickup point (PostNord, DSV, Instabox), carrier-based shipping fees with free-shipping threshold, Swedish VAT (12%/25%) on receipts. |
| **Marketplace** | Tradera-style trading between consumers and farmers. Three formats: fixed price (buyer picks quantity), auction (whole lot to highest bidder), and auction + buy now (buy now disappears at the first bid). Anti-sniping extension in the final minutes. 3% platform commission, configurable. Photo uploads on listings. |
| **Email notifications** | Order confirmations (guests included), auction-won, listing-sold with payout breakdown, and outbid notices — sent via Laravel notifications (log driver in dev, SMTP in production). |
| **Legal** | Bilingual terms (incl. ångerrätt), GDPR privacy policy, cookie notice. Templates — add company details before launch. |
| **Messages & requests** | Direct conversations consumer ↔ farmer, plus a public request board ("Looking for 20 kg emmer"). |
| **FAQ** | Bilingual, admin-managed. |
| **AI grain assistant** | LangGraph/LangChain agent (separate Python service) advising on grain types, nutrition, gluten strength, baking uses, mills, and gluten-sensitivity/celiac questions with medical disclaimers. |
| **Admin** | Filament panel at `/admin`: products, orders, listings, FAQs, farmer approval. |

Profiles with contact info + address are required for marketplace trading, requests and messaging — the webshop works without an account.

## Architecture

```
PrimalWheat/
├── webshop/          Laravel 12 + Breeze + Filament 4 + Tailwind/Alpine (PHP 8.2+, MySQL/SQLite)
│                     → deploys to shared webbhotell (Loopia/Strato)
└── agent-service/    FastAPI + LangGraph + langchain-anthropic (Python 3.12+)
                      → deploys to Cloud Run/Render; the shop calls it over HTTPS
```

Key extension points (SOLID):
- `PaymentProviderInterface` — `mock` provider included; Stripe skeleton ready; add Klarna/Swish as new classes + config.
- `ListingFormatInterface` — each marketplace format is a strategy; new formats are new classes registered in `ListingFormatResolver`.
- `AgentClientInterface` — HTTP client to the agent with graceful fallback.
- Domain events (`BidPlaced`, `AuctionWon`, `OrderPlaced`) for notifications/integrations.

## Run locally

**Webshop** (needs PHP 8.2+ with sqlite, Composer, Node):

```bash
cd webshop
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
npm run build           # or `npm run dev` while developing
php artisan serve       # http://localhost:8000
```

Demo accounts (password `password`): `admin@primalwheat.se` (admin → /admin), `farmer@primalwheat.se` (approved farmer), `consumer@primalwheat.se`.

**Agent service**:

```bash
cd agent-service
python -m venv .venv && .venv/Scripts/activate
pip install -r requirements.txt
copy .env.example .env   # LLM_PROVIDER: ollama (free local), anthropic (needs API key), or fake
uvicorn app.main:app --reload --port 8081
```

For local runs the default is **Ollama** (`ollama pull llama3.2`, server on :11434) — no API key
or cloud cost. Production deployments use Anthropic Claude.

**Auctions**: ended auctions are closed by `php artisan marketplace:close-auctions` (scheduled every minute; run manually in dev).

## Tests

```bash
cd webshop && php artisan test     # 57 tests: formats, auctions, commission, checkout, gates
cd agent-service && pytest         # API tests with fake LLM
```

## Deployment

See [DEPLOY.md](DEPLOY.md) for webbhotell + Cloud Run instructions, and
[OWNER-TODO.md](OWNER-TODO.md) for the accounts, credentials and decisions
needed from the owner before launch.
