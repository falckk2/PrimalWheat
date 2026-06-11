# PrimalWheat Agent Service

LangGraph/LangChain-powered grain assistant exposed as a small FastAPI service.
The Laravel webshop calls `POST /api/chat` (via a server-side proxy) with a
shared API key.

## Architecture

```
POST /api/chat ──> router node (intent classification)
                     ├─ grain_advice   — grain types, nutrition, gluten strength, baking uses
                     ├─ product_help   — live webshop catalog via GET {SHOP_API_URL}/api/agent/products
                     ├─ gluten_celiac  — gluten sensitivity / celiac info + medical disclaimer
                     └─ general        — everything else
```

- Knowledge base: `data/grains.json` (curated facts, injected into prompts — no vector DB needed).
- Conversation memory: in-memory per `session_id` (swappable via the `MemoryStore` interface).
- LLM: Anthropic Claude via `langchain-anthropic`; a fake model is used when `LLM_PROVIDER=fake`.

## Run locally

```bash
python -m venv .venv && .venv/Scripts/activate   # Windows
pip install -r requirements.txt
copy .env.example .env                            # then fill in keys
uvicorn app.main:app --reload --port 8081
```

Try it:

```bash
curl -X POST http://localhost:8081/api/chat \
  -H "Content-Type: application/json" -H "X-API-Key: change-me" \
  -d '{"session_id":"demo","message":"Vilket vete passar bäst till surdegsbröd?","locale":"sv"}'
```

## Tests

```bash
pytest
```

(Tests run with the fake LLM — no API key needed.)

## Deploy (Google Cloud Run — scales to zero)

```bash
gcloud run deploy primalwheat-agent --source . --region europe-north1 \
  --allow-unauthenticated \
  --set-env-vars LLM_PROVIDER=anthropic,ANTHROPIC_API_KEY=...,AGENT_API_KEY=...,SHOP_API_URL=https://www.primalwheat.se,ALLOWED_ORIGINS=https://www.primalwheat.se
```

Then set `AGENT_URL` and `AGENT_API_KEY` in the webshop `.env`.
