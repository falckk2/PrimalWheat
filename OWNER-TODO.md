# What's needed from you before launch

Everything in this file requires accounts, credentials, money, or business decisions that
only you can provide. The code side is ready and waiting on these. Check items off as you
go and keep this file up to date.

## 1. Accounts & credentials

- [ ] **Webbhotell** (Loopia, Strato or similar) with PHP 8.2+, a MySQL database and cron
  support, plus your **domain**. Once you have it, follow [DEPLOY.md](DEPLOY.md) §1 and
  send/enter: MySQL host, database name, username, password.
- [ ] **Cloud service for the AI agent** — a Google Cloud account (Cloud Run, recommended,
  scales to zero) or Render account. Deploy steps are in [DEPLOY.md](DEPLOY.md) §2.
- [ ] **Anthropic API key** for the production agent (local dev already runs free on
  Ollama). Get one at console.anthropic.com → set `ANTHROPIC_API_KEY` on the agent service.
- [ ] **SMTP credentials** for outgoing mail (order confirmations, auction/outbid notices,
  shipped notifications, password resets). Your webbhotell usually includes SMTP —
  set `MAIL_*` in `webshop/.env`.
- [ ] **Stripe account** (or decide on Klarna/Swish instead) to replace the mock payment
  provider. Also decide: **how do farmers get paid?**
  - Stripe Connect (automatic split payouts, more setup), or
  - platform collects everything and pays farmers manually (simpler to start).
  When you have test keys, the `StripePaymentProvider` class can be implemented — no other
  code changes are needed (`PAYMENT_PROVIDER=stripe` in `.env`).

## 2. Company details (legal requirement)

The legal pages are templates and say so on the page. Replace the placeholder notes in:

- `webshop/resources/views/legal/terms.blade.php`
- `webshop/resources/views/legal/privacy.blade.php`

with your real:

- [ ] Company/sole-trader name and **organisationsnummer**
- [ ] Registered address
- [ ] Contact email (also set it as the data controller contact in the privacy policy)

## 3. Secrets to set at deploy time

- [ ] `APP_KEY` — generate with `php artisan key:generate --show`, put in server `.env`
- [ ] `AGENT_API_KEY` — one long random string, identical in **both** the webshop `.env`
  and the agent service env (current value `dev-key` must not reach production)
- [ ] `APP_DEBUG=false`, `APP_ENV=production`, real `APP_URL`

## 4. First-day production tasks

- [ ] Create your real admin account, then delete the seeded demo accounts
  (`admin@`, `farmer@`, `consumer@primalwheat.se`) via the admin panel
- [ ] Replace seeded demo products/listings with your real catalog (photos upload via
  `/admin` → Products; farmers attach photos on their listings)
- [ ] Review/extend the seeded FAQ entries
- [ ] Set up the cron job (`* * * * * php …/artisan schedule:run`) — auctions do not
  close without it
- [ ] Enable automatic **database backups** in the webbhotell control panel

## 5. Open product decisions (no code blocked, decide when ready)

- [ ] Should buying/bidding require a **verified email**? (Currently only registration +
  complete profile are required.)
- [ ] Who reviews and approves **farmer accounts**, and what are the criteria?
- [ ] Want **favorites/watchlists** and **farmer ratings**? (Deferred features —
  straightforward to add when wanted.)
- [ ] Persistent agent chat memory across Cloud Run cold starts needs a small **Redis**
  instance (paid). Without it, assistant conversations reset after idle periods —
  acceptable at launch.

---

*When an item is done, tick it here. If it changes architecture or config, also update
README.md / DEPLOY.md so the docs stay truthful.*
