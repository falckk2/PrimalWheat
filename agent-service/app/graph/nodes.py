"""Graph nodes: an intent router and three specialist answer nodes.

Each node only depends on the BaseChatModel interface, so models can be
swapped (Anthropic, fake for tests) without changing any node code.
"""
from langchain_core.language_models import BaseChatModel
from langchain_core.messages import AIMessage, SystemMessage

from ..knowledge import grain_knowledge_text
from ..tools.products import get_product_catalog
from .state import AgentState

INTENTS = ("grain_advice", "product_help", "gluten_celiac", "general")

ROUTER_PROMPT = """You are an intent classifier for PrimalWheat, a Swedish shop and \
marketplace for ancient/heritage grains. Classify the user's LAST message into exactly \
one of these intents and reply with ONLY the intent word:

- grain_advice: questions about grain types, flavour, nutrition, gluten strength, \
baking/cooking uses, which grain suits a need
- product_help: questions about what is for sale, prices, stock, mills, flakers, \
tools, or requests to recommend a concrete product to buy
- gluten_celiac: questions about gluten sensitivity, celiac disease (celiaki), \
gluten intolerance or related dietary concerns
- general: anything else (greetings, the platform, shipping, ordering, small talk)"""

BASE_PERSONA = """You are the PrimalWheat assistant — a friendly, knowledgeable guide for a \
Swedish webshop and marketplace for ancient and heritage grains (kulturspannmål) such as \
Ölandsvete, dinkel/spelt, emmer and enkorn/einkorn, plus related tools like electric mills.

Rules:
- Answer in {language}.
- Be concise and concrete. Use the knowledge base below as your primary source for grain facts.
- When relevant, mention that the products may be available in the PrimalWheat webshop or \
from farmers on the marketplace.

KNOWLEDGE BASE:
{knowledge}"""

GLUTEN_EXTRA = """
IMPORTANT — health questions:
- All wheats sold here (Ölandsvete, spelt, emmer, einkorn) and rye/barley CONTAIN GLUTEN \
and are NOT safe for people with celiac disease (celiaki). Never suggest otherwise.
- For non-celiac gluten sensitivity you may note that some people anecdotally tolerate \
ancient grains or long-fermented sourdough better, but evidence varies by person.
- Always end health-related answers with a short disclaimer that this is general \
information, not medical advice, and that they should consult a doctor or dietitian \
(especially before changing diet with suspected celiac disease, since testing requires \
eating gluten)."""

PRODUCT_EXTRA = """
CURRENT WEBSHOP CATALOG (live data — only recommend items from this list when suggesting \
something to buy; include the price in SEK):
{catalog}"""


def _language(state: AgentState) -> str:
    return "Swedish" if state.get("locale", "sv") == "sv" else "English"


def make_router(llm: BaseChatModel):
    def router(state: AgentState) -> dict:
        response = llm.invoke(
            [SystemMessage(content=ROUTER_PROMPT), *state["messages"]]
        )
        intent = response.content.strip().lower()
        if intent not in INTENTS:
            intent = "general"
        return {"intent": intent}

    return router


def route_by_intent(state: AgentState) -> str:
    return state["intent"]


def _answer(llm: BaseChatModel, state: AgentState, extra: str = "") -> dict:
    system = BASE_PERSONA.format(
        language=_language(state), knowledge=grain_knowledge_text()
    ) + extra
    response = llm.invoke([SystemMessage(content=system), *state["messages"]])
    return {"messages": [AIMessage(content=response.content)]}


def make_grain_advisor(llm: BaseChatModel):
    def grain_advisor(state: AgentState) -> dict:
        return _answer(llm, state)

    return grain_advisor


def make_product_helper(llm: BaseChatModel):
    def product_helper(state: AgentState) -> dict:
        catalog = get_product_catalog.invoke({})
        return _answer(llm, state, PRODUCT_EXTRA.format(catalog=catalog))

    return product_helper


def make_gluten_advisor(llm: BaseChatModel):
    def gluten_advisor(state: AgentState) -> dict:
        return _answer(llm, state, GLUTEN_EXTRA)

    return gluten_advisor


def make_general_node(llm: BaseChatModel):
    def general(state: AgentState) -> dict:
        return _answer(llm, state)

    return general
