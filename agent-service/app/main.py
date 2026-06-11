import logging

from fastapi import Depends, FastAPI, Header, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from langchain_core.messages import HumanMessage
from pydantic import BaseModel, Field

from .config import Settings, get_settings
from .graph.builder import build_graph
from .llm import build_chat_model
from .memory import InMemoryStore, MemoryStore

logging.basicConfig(level=logging.INFO)

settings = get_settings()
app = FastAPI(title="PrimalWheat Agent", version="1.0.0")

app.add_middleware(
    CORSMiddleware,
    allow_origins=[o.strip() for o in settings.allowed_origins.split(",")],
    allow_methods=["POST", "GET"],
    allow_headers=["*"],
)

_memory: MemoryStore = InMemoryStore(max_messages=settings.max_history_messages)
_graph = None


def get_graph():
    global _graph
    if _graph is None:
        _graph = build_graph(build_chat_model(settings))
    return _graph


def require_api_key(
    x_api_key: str = Header(default=""),
    settings: Settings = Depends(get_settings),
) -> None:
    if x_api_key != settings.agent_api_key:
        raise HTTPException(status_code=401, detail="Invalid API key")


class ChatRequest(BaseModel):
    session_id: str = Field(min_length=1, max_length=128)
    message: str = Field(min_length=1, max_length=4000)
    locale: str = Field(default="sv", pattern="^(sv|en)$")


class ChatResponse(BaseModel):
    reply: str
    intent: str


@app.get("/healthz")
def healthz() -> dict:
    return {"status": "ok"}


@app.post("/api/chat", response_model=ChatResponse, dependencies=[Depends(require_api_key)])
def chat(req: ChatRequest) -> ChatResponse:
    history = _memory.get(req.session_id)
    user_message = HumanMessage(content=req.message)

    result = get_graph().invoke(
        {
            "messages": [*history, user_message],
            "intent": "general",
            "locale": req.locale,
        }
    )

    reply = result["messages"][-1]
    _memory.append(req.session_id, [user_message, reply])
    return ChatResponse(reply=str(reply.content), intent=result["intent"])
