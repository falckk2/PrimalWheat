"""Product catalog lookup against the Laravel webshop API."""
import logging

import httpx
from langchain_core.tools import tool

from ..config import get_settings

logger = logging.getLogger(__name__)


def fetch_products() -> list[dict]:
    """Fetch the public product catalog from the webshop.

    Returns an empty list on failure — the agent degrades gracefully to
    knowledge-base-only answers instead of erroring out.
    """
    settings = get_settings()
    url = f"{settings.shop_api_url.rstrip('/')}/api/agent/products"
    try:
        resp = httpx.get(url, timeout=settings.shop_api_timeout)
        resp.raise_for_status()
        return resp.json().get("data", [])
    except Exception:
        logger.warning("Could not fetch product catalog from %s", url, exc_info=True)
        return []


@tool
def get_product_catalog() -> str:
    """List products currently for sale in the PrimalWheat webshop, with
    names, categories, prices (SEK) and stock. Use it to recommend concrete
    items the customer can buy right now."""
    products = fetch_products()
    if not products:
        return "Product catalog is currently unavailable."
    lines = []
    for p in products:
        lines.append(
            f"- {p.get('name')} ({p.get('category')}) — {p.get('price')} SEK"
            f"{' — OUT OF STOCK' if not p.get('in_stock', True) else ''}"
            f" | {p.get('url', '')}"
        )
    return "\n".join(lines)
