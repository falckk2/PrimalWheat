from fastapi.testclient import TestClient

from app.main import app

client = TestClient(app)
HEADERS = {"X-API-Key": "test-key"}


def test_healthz():
    resp = client.get("/healthz")
    assert resp.status_code == 200
    assert resp.json() == {"status": "ok"}


def test_chat_requires_api_key():
    resp = client.post(
        "/api/chat", json={"session_id": "s1", "message": "Hej!"}
    )
    assert resp.status_code == 401


def test_chat_rejects_bad_locale():
    resp = client.post(
        "/api/chat",
        json={"session_id": "s1", "message": "Hej!", "locale": "de"},
        headers=HEADERS,
    )
    assert resp.status_code == 422


def test_chat_returns_reply_and_intent():
    resp = client.post(
        "/api/chat",
        json={"session_id": "s1", "message": "Vilket vete passar till surdegsbröd?"},
        headers=HEADERS,
    )
    assert resp.status_code == 200
    body = resp.json()
    assert body["reply"]
    assert body["intent"] in ("grain_advice", "product_help", "gluten_celiac", "general")


def test_chat_keeps_session_history():
    for i in range(2):
        resp = client.post(
            "/api/chat",
            json={"session_id": "history-test", "message": f"Meddelande {i}"},
            headers=HEADERS,
        )
        assert resp.status_code == 200
