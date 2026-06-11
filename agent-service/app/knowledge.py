"""Curated grain knowledge base, loaded from data/grains.json."""
import json
from functools import lru_cache
from pathlib import Path

DATA_PATH = Path(__file__).resolve().parent.parent / "data" / "grains.json"


@lru_cache
def load_knowledge() -> dict:
    with open(DATA_PATH, encoding="utf-8") as f:
        return json.load(f)


def grain_knowledge_text() -> str:
    """Render the knowledge base as compact text for system prompts."""
    kb = load_knowledge()
    parts: list[str] = []
    for g in kb["grains"]:
        n = g["nutrition_per_100g"]
        parts.append(
            f"### {g['name_sv']} / {g['name_en']} ({g['type']})\n"
            f"{g['description_en']}\n"
            f"Gluten strength: {g['gluten_strength']}. {g['gluten_notes']}\n"
            f"Nutrition per 100 g: protein {n['protein_g']} g, fibre {n['fiber_g']} g. {n['notable']}\n"
            f"Best uses: {', '.join(g['best_uses'])}.\n"
            f"Baking tips: {g['baking_tips']}"
        )
    for t in kb["tools"]:
        parts.append(f"### {t['name_sv']} / {t['name_en']} (tool)\n{t['advice_en']}")
    return "\n\n".join(parts)
