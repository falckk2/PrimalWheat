"""Per-session conversation memory.

MemoryStore is an interface so the in-memory implementation can be swapped
for Redis/Firestore later without touching the API or graph code.
"""
from abc import ABC, abstractmethod

from langchain_core.messages import BaseMessage


class MemoryStore(ABC):
    @abstractmethod
    def get(self, session_id: str) -> list[BaseMessage]: ...

    @abstractmethod
    def append(self, session_id: str, messages: list[BaseMessage]) -> None: ...


class InMemoryStore(MemoryStore):
    def __init__(self, max_messages: int = 20) -> None:
        self._sessions: dict[str, list[BaseMessage]] = {}
        self._max_messages = max_messages

    def get(self, session_id: str) -> list[BaseMessage]:
        return list(self._sessions.get(session_id, []))

    def append(self, session_id: str, messages: list[BaseMessage]) -> None:
        history = self._sessions.setdefault(session_id, [])
        history.extend(messages)
        if len(history) > self._max_messages:
            del history[: len(history) - self._max_messages]
