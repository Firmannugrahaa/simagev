// Global Event Proxy - Catch all dynamic custom events
// This file should be loaded before app-optimized.js

(function() {
    // Store original dispatchEvent method
    const originalDispatchEvent = EventTarget.prototype.dispatchEvent;

    // Override dispatchEvent to intercept custom events
    EventTarget.prototype.dispatchEvent = function(event) {
        if (event.type.startsWith('show-alert-')) {
            // Check if the event type matches a dynamic pattern like show-alert-edit-user-123
            const match = event.type.match(/^(show-alert-[a-z]+-[a-z]+)-(\d+)$/);

            if (match) {
                const [, baseType, id] = match;

                // Create a new event with the base type and include the ID in detail
                // Dispatch the new event which our listeners can handle
                document.dispatchEvent(new CustomEvent(baseType, {
                    detail: Object.assign({}, event.detail, { id: id })
                }));

                // Return true to indicate the event was handled
                return true;
            } else {
                // For non-dynamic events like show-alert-edit-user (without ID),
                // just pass through the original event
            }
        }

        // For non-dynamic events, use the original method
        return originalDispatchEvent.call(this, event);
    };
})();