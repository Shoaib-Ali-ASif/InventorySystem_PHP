/**
 * Offline Integration for Inventory System
 * Intercepts form submissions and API calls to work offline
 */

(function() {
  'use strict';

  if (!window.offlineManager) {
    console.warn('[OfflineIntegration] OfflineManager not available');
    return;
  }

  const manager = window.offlineManager;

  /**
   * Intercept form submissions
   */
  function interceptForms() {
    document.addEventListener('submit', async function(e) {
      const form = e.target;
      
      // Skip if already handled or if online
      if (form.dataset.offlineHandled || manager.checkOnline()) {
        return;
      }

      // Check if form should be handled offline
      const formAction = form.action || '';
      const formMethod = form.method || 'GET';

      // Handle specific forms
      if (formAction.includes('add_sale.php') || formAction.includes('place_order.php') || 
          formAction.includes('complete_order.php') || formAction.includes('edit_product.php')) {
        
        e.preventDefault();
        form.dataset.offlineHandled = 'true';

        // Get form data
        const formData = new FormData(form);
        const data = {};
        for (const [key, value] of formData.entries()) {
          data[key] = value;
        }

        // Determine operation type
        let operationType = 'unknown';
        let endpoint = formAction;

        if (formAction.includes('add_sale.php')) {
          operationType = 'add_sale';
        } else if (formAction.includes('place_order.php')) {
          operationType = 'create_order';
        } else if (formAction.includes('complete_order.php')) {
          operationType = 'complete_order';
        } else if (formAction.includes('edit_product.php')) {
          operationType = 'update_product';
        }

        // Queue operation
        await manager.queueOperation({
          type: operationType,
          data: data,
          endpoint: endpoint,
          method: formMethod
        });

        // Show success message
        showOfflineSuccess(operationType);
        
        // Reset form if needed
        if (formAction.includes('add_sale.php') || formAction.includes('place_order.php')) {
          form.reset();
        }
      }
    });
  }

  /**
   * Intercept AJAX calls
   */
  function interceptAjax() {
    // Override fetch for offline handling
    const originalFetch = window.fetch;
    window.fetch = async function(url, options = {}) {
      const isOnline = manager.checkOnline();

      // If online, proceed normally
      if (isOnline) {
        try {
          return await originalFetch(url, options);
        } catch (error) {
          // Network error, handle offline
          if (options.method && options.method !== 'GET') {
            return handleOfflineRequest(url, options);
          }
          throw error;
        }
      }

      // If offline and it's a mutation request, queue it
      if (options.method && options.method !== 'GET') {
        return handleOfflineRequest(url, options);
      }

      // For GET requests, try cache or return offline response
      return originalFetch(url, options).catch(() => {
        return new Response(
          JSON.stringify({ offline: true, cached: false }),
          { status: 503, headers: { 'Content-Type': 'application/json' } }
        );
      });
    };
  }

  /**
   * Handle offline request
   */
  async function handleOfflineRequest(url, options) {
    // Extract data from options
    let data = {};
    if (options.body) {
      if (options.body instanceof FormData) {
        for (const [key, value] of options.body.entries()) {
          data[key] = value;
        }
      } else if (typeof options.body === 'string') {
        try {
          data = JSON.parse(options.body);
        } catch (e) {
          // Try URLSearchParams
          const params = new URLSearchParams(options.body);
          for (const [key, value] of params.entries()) {
            data[key] = value;
          }
        }
      }
    }

    // Determine operation type from URL
    let operationType = 'api_call';
    if (url.includes('add_sale')) operationType = 'add_sale';
    else if (url.includes('place_order')) operationType = 'create_order';
    else if (url.includes('complete_order')) operationType = 'complete_order';
    else if (url.includes('edit_product')) operationType = 'update_product';
    else if (url.includes('update_activity')) operationType = 'update_activity';

    // Queue operation
    await manager.queueOperation({
      type: operationType,
      data: data,
      endpoint: url,
      method: options.method || 'POST'
    });

    // Return success response
    return new Response(
      JSON.stringify({ 
        queued: true, 
        offline: true,
        message: 'Operation queued for sync when online'
      }),
      {
        status: 202,
        headers: { 'Content-Type': 'application/json' }
      }
    );
  }

  /**
   * Show offline success message
   */
  function showOfflineSuccess(operationType) {
    const messages = {
      'add_sale': 'Sale saved locally. Will be synced when online.',
      'create_order': 'Order saved locally. Will be synced when online.',
      'complete_order': 'Order completion queued. Will be processed when online.',
      'update_product': 'Product update saved locally. Will be synced when online.'
    };

    const message = messages[operationType] || 'Operation saved locally. Will be synced when online.';
    
    if (typeof showNotification === 'function') {
      showNotification('Offline Mode', message, 'info');
    } else {
      alert(message);
    }
  }

  /**
   * Initialize offline integration
   */
  function init() {
    interceptForms();
    interceptAjax();
    
    console.log('[OfflineIntegration] Initialized');
  }

  // Initialize when DOM is ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
