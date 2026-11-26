document.addEventListener('DOMContentLoaded', () => {
    if (!navigator.modelContext || typeof navigator.modelContext.registerTool !== 'function') return;

    navigator.modelContext.registerTool({
        name: 'get_mgkey_contact',
        description: 'Return MGkey public contact details and key website pages.',
        inputSchema: {
            type: 'object',
            properties: {}
        },
        execute: async () => ({
            name: 'MGkey',
            email: 'contact@mgkey-dev.com',
            phone: '+995595362232',
            location: 'Tbilisi, Georgia',
            pages: {
                about: 'https://mgkey-dev.com/about.html',
                services: 'https://mgkey-dev.com/services.html',
                pricing: 'https://mgkey-dev.com/pricing.html',
                contact: 'https://mgkey-dev.com/contact.html'
            }
        })
    });
});