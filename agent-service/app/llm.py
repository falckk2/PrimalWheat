"""LLM factory.

Keeps the rest of the codebase independent of the concrete chat model
(Dependency Inversion): nodes receive a BaseChatModel and never import
provider-specific classes.
"""
from langchain_core.language_models import BaseChatModel
from langchain_core.language_models.fake_chat_models import FakeListChatModel

from .config import Settings


def build_chat_model(settings: Settings) -> BaseChatModel:
    if settings.llm_provider == "fake":
        # Deterministic model for tests and offline development. The first
        # response feeds the router (intent), later ones feed answer nodes.
        return FakeListChatModel(
            responses=[
                "general",
                "Detta är ett testsvar från PrimalWheat-assistenten.",
            ]
        )

    if settings.llm_provider == "ollama":
        # Local model server for development — no API key or cloud cost.
        from langchain_ollama import ChatOllama

        return ChatOllama(
            model=settings.ollama_model,
            base_url=settings.ollama_base_url,
            temperature=0.3,
            num_predict=1024,
        )

    from langchain_anthropic import ChatAnthropic

    return ChatAnthropic(
        model=settings.anthropic_model,
        api_key=settings.anthropic_api_key,
        max_tokens=1024,
        temperature=0.3,
    )
