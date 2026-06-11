# Deploying PrimalWheat

Two deployments: the Laravel webshop on a Swedish webbhotell (Loopia/Strato — PHP + MySQL shared hosting), and the Python agent service on a cloud service that scales to zero.

---

## 1. Webshop → webbhotell (Loopia/Strato)

**Requirements on the host:** PHP 8.2+ (enable in the control panel), MySQL database, cron jobs, SSH or SFTP. Loopia and Strato both provide all of these on their standard plans.

### Build locally

```bash
cd webshop
composer install --no-dev --optimize-autoloader
npm ci && npm run build        # compiles Tailwind/Alpine into public/build
```

### Upload

1. Upload the whole `webshop/` folder **except** `node_modules/` to the host, e.g. to `~/primalwheat/`.
2. Point the site's document root at `~/primalwheat/public`.
   - **Loopia:** set "webbmapp" for the domain to the `public` subfolder.
   - If the panel can't point below the web root, upload the app *outside* `public_html` and copy only `public/`'s contents into `public_html`, then edit `public_html/index.php` so the two `require` paths point at `../primalwheat/vendor/autoload.php` and `../primalwheat/bootstrap/app.php`.

### Configure

Create `.env` on the server (copy `.env.example`) and set:

```ini
APP_ENV=production
APP_DEBUG=false
APP_URL=https://www.primalwheat.se
APP_KEY=                      # run: php artisan key:generate --show  locally, paste here

DB_CONNECTION=mysql
DB_HOST=...                   # from the hosting control panel
DB_DATABASE=...
DB_USERNAME=...
DB_PASSWORD=...

MAIL_MAILER=smtp              # webbhotell SMTP settings
MAIL_HOST=mailcluster.loopia.se
MAIL_USERNAME=...
MAIL_PASSWORD=...

PAYMENT_PROVIDER=mock         # switch to stripe when keys are in place
MARKETPLACE_COMMISSION_RATE=0.03

AGENT_URL=https://primalwheat-agent-xxxx.run.app   # from step 2
AGENT_API_KEY=<long random secret, same as agent service>
```

Then over SSH (or the host's "run command" feature):

```bash
php artisan migrate --force
php artisan db:seed --force          # first deploy only (demo/FAQ data)
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

### Cron (required for auctions)

Add one cron job running **every minute** in the hosting panel:

```
* * * * * php /home/<user>/primalwheat/artisan schedule:run >> /dev/null 2>&1
```

This closes ended auctions and creates winner orders (`marketplace:close-auctions`).

### Updating

Re-upload changed files (or `git pull` if the host has git), then:
`php artisan migrate --force && php artisan config:cache && php artisan view:cache`.

---

## 2. Agent service → Google Cloud Run (or Render)

Cloud Run scales to zero, so an idle assistant costs ~0 kr/month; Render's free/starter tier also works (free tier sleeps → first reply is slow).

### Cloud Run

```bash
cd agent-service
gcloud run deploy primalwheat-agent \
  --source . \
  --region europe-north1 \
  --allow-unauthenticated \
  --set-env-vars "LLM_PROVIDER=anthropic,ANTHROPIC_API_KEY=sk-ant-...,AGENT_API_KEY=<same secret as webshop>,SHOP_API_URL=https://www.primalwheat.se,ALLOWED_ORIGINS=https://www.primalwheat.se"
```

Copy the service URL into the webshop's `.env` as `AGENT_URL`. The endpoint is protected by the `X-API-Key` header even though the Cloud Run service itself is public.

### Render (alternative)

New Web Service → connect the repo → root directory `agent-service` → environment **Docker** → add the same environment variables. Render injects `PORT` automatically (the Dockerfile honours it).

### Smoke test

```bash
curl -X POST https://<agent-url>/api/chat \
  -H "Content-Type: application/json" -H "X-API-Key: <secret>" \
  -d '{"session_id":"test","message":"Vilket vete passar bäst till surdegsbröd?","locale":"sv"}'
```

---

## 3. Going live checklist

- [ ] `APP_DEBUG=false`, `APP_KEY` set, HTTPS enabled (Loopia/Strato provide Let's Encrypt).
- [ ] Cron job running (check `/admin` → listings: ended auctions should close within a minute).
- [ ] Real SMTP credentials so order/auction notifications can be added later.
- [ ] Replace mock payments: implement `StripePaymentProvider` (or a Klarna/Swish provider), set `PAYMENT_PROVIDER=stripe` — no other code changes needed.
- [ ] Rotate `AGENT_API_KEY` to a long random value, identical in both `.env`s.
- [ ] Create the real admin user and remove the seeded demo accounts.
