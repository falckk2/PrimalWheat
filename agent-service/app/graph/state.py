from typing import Annotated

from langchain_core.messages import BaseMessage
from langgraph.graph.message import add_messages
from typing_extensions import TypedDict


class AgentState(TypedDict):
    """Shared state flowing through the graph."""

    messages: Annotated[list[BaseMessage], add_messages]
    intent: str
    locale: str
