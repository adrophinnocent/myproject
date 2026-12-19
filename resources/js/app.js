
import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse'

window.Alpine = Alpine;
Alpine.plugin(collapse)

Alpine.start();

/**
 * WebMCP Tool Registration
 * Exposes site functionality to in-browser AI agents.
 */
function registerWebMCPTools() {
    if (typeof navigator === 'undefined' || !navigator.modelContext || typeof navigator.modelContext.registerTool !== 'function') {
        return;
    }

    try {
        // Tool: Search Tours
        navigator.modelContext.registerTool({
            name: 'searchTours',
            description: 'Search for Tanzania safaris, Kilimanjaro treks, and Zanzibar holidays. Helps find specific itineraries based on destinations like Serengeti, Ngorongoro, or activities like trekking.',
            inputSchema: {
                type: 'object',
                properties: {
                    query: {
                        type: 'string',
                        description: 'Search terms, destination name, or duration (e.g., "5 days Serengeti", "Kilimanjaro Machame route").'
                    }
                },
                required: ['query']
            },
            execute: async ({ query }) => {
                const searchUrl = `/tours?search=${encodeURIComponent(query)}`;
                window.location.href = searchUrl;
                return { success: true, message: `Navigating to search results for: ${query}`, url: searchUrl };
            }
        });

        // Tool: Contact Support
        navigator.modelContext.registerTool({
            name: 'openContactForm',
            description: 'Navigate to the contact page to send a message to the Twina Safaris team.',
            inputSchema: { type: 'object', properties: {} },
            execute: async () => {
                window.location.href = '/contact';
                return { success: true, message: 'Navigating to contact page.' };
            }
        });

        // Tool: Custom Safari Planner
        navigator.modelContext.registerTool({
            name: 'openCustomSafariPlanner',
            description: 'Navigate to the bespoke safari planner where users can design their own Tanzania itinerary.',
            inputSchema: { type: 'object', properties: {} },
            execute: async () => {
                window.location.href = '/custom-safari';
                return { success: true, message: 'Navigating to custom safari planner.' };
            }
        });

        console.log('WebMCP tools registered successfully.');
    } catch (e) {
        // Silently fail if registerTool is not available or fails
    }
}

// Register on load
if (document.readyState === 'complete') {
    registerWebMCPTools();
} else {
    window.addEventListener('load', registerWebMCPTools);
}

