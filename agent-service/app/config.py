from functools import lru_cache

from pydantic_settings import BaseSettings, SettingsConfigDict


class Settings(BaseSettings):
    """Runtime configuration, loaded from environment / .env file."""

    model_config = SettingsConfigDict(env_file=".env", extra="ignore")

    # LLM
    llm_provider: str = "anthropic"  # "anthropic" | "ollama" (local) | "fake" (tests)
    anthropic_api_key: str = ""
    anthropic_model: str = "claude-haiku-4-5-20251001"
    ollama_model: str = "llama3.2"
    ollama_base_url: str = "http://localhost:11434"

    # Auth between the webshop and this service
    agent_api_key: str = "dev-key"

    # Laravel shop API (product catalog lookups)
    shop_api_url: str = "http://localhost:8000"
    shop_api_timeout: float = 5.0

    # CORS
    allowed_origins: str = "http://localhost:8000"

    # Conversation memory
    max_history_messages: int = 20


@lru_cache
def get_settings() -> Settings:
    return Settings()
