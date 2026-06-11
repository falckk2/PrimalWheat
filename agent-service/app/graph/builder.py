from langchain_core.language_models import BaseChatModel
from langgraph.graph import END, START, StateGraph

from . import nodes
from .state import AgentState


def build_graph(llm: BaseChatModel):
    """Router graph: classify intent, then dispatch to a specialist node.

    New intents are added by registering one node + one routing entry —
    existing nodes never change (Open/Closed).
    """
    graph = StateGraph(AgentState)

    graph.add_node("router", nodes.make_router(llm))
    graph.add_node("grain_advice", nodes.make_grain_advisor(llm))
    graph.add_node("product_help", nodes.make_product_helper(llm))
    graph.add_node("gluten_celiac", nodes.make_gluten_advisor(llm))
    graph.add_node("general", nodes.make_general_node(llm))

    graph.add_edge(START, "router")
    graph.add_conditional_edges(
        "router",
        nodes.route_by_intent,
        {intent: intent for intent in nodes.INTENTS},
    )
    for intent in nodes.INTENTS:
        graph.add_edge(intent, END)

    return graph.compile()
