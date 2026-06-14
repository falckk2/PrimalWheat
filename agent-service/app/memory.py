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
    def __init__(self, max_messages: int = 20, max_sessions: int = 1000) -> None:
        self._sessions: dict[str, list[BaseMessage]] = {}
        self._max_messages = max_messages
        self._max_sessions = max_sessions
        self._access_order: list[str] = []  # LRU tracking

    def get(self, session_id: str) -> list[BaseMessage]:
        self._touch(session_id)
        return list(self._sessions.get(session_id, []))

    def append(self, session_id: str, messages: list[BaseMessage]) -> None:
        if session_id not in self._sessions:
            self._evict_if_needed()
            self._sessions[session_id] = []
        history = self._sessions[session_id]
        history.extend(messages)
        if len(history) > self._max_messages:
            del history[: len(history) - self._max_messages]
        self._touch(session_id)

    def _touch(self, session_id: str) -> None:
        """Move session to the end of the LRU order."""
        if session_id in self._access_order:
            self._access_order.remove(session_id)
        self._access_order.append(session_id)

    def _evict_if_needed(self) -> None:
        """Evict the oldest (least recently used) session if at capacity."""
        while len(self._sessions) >= self._max_sessions and self._access_order:
            oldest = self._access_order.pop(0)
            self._sessions.pop(oldest, None)
