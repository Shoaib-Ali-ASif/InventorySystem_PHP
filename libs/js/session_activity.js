/**
 * Session Activity Updater
 * Periodically updates session activity to track user engagement
 */

(function() {
    'use strict';
    
    let activityUpdateInterval = null;
    const UPDATE_INTERVAL = 30000; // 30 seconds
    
    function updateActivity() {
        // Get device fingerprint from sessionStorage
        const deviceFingerprint = sessionStorage.getItem('device_fingerprint');
        
        if (!deviceFingerprint) {
            return; // No fingerprint available
        }
        
        // Send activity update via AJAX
        fetch('ajax/update_activity.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'device_fingerprint=' + encodeURIComponent(deviceFingerprint),
            credentials: 'same-origin'
        })
        .then(response => response.json())
        .then(data => {
            // Activity updated successfully
            // Optionally log for debugging
            // console.log('Activity updated:', data);
        })
        .catch(error => {
            // Silently fail - don't interrupt user experience
            // console.error('Activity update failed:', error);
        });
    }
    
    function startActivityTracking() {
        // Update immediately
        updateActivity();
        
        // Then update periodically
        activityUpdateInterval = setInterval(updateActivity, UPDATE_INTERVAL);
        
        // Also update on user interaction
        const events = ['mousedown', 'keydown', 'scroll', 'touchstart'];
        events.forEach(event => {
            document.addEventListener(event, function() {
                updateActivity();
            }, { passive: true });
        });
    }
    
    function stopActivityTracking() {
        if (activityUpdateInterval) {
            clearInterval(activityUpdateInterval);
            activityUpdateInterval = null;
        }
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function() {
            // Only start if user is logged in (check for session)
            // This is a simple check - adjust based on your needs
            if (document.body && !document.body.classList.contains('login-page')) {
                startActivityTracking();
            }
        });
    } else {
        if (document.body && !document.body.classList.contains('login-page')) {
            startActivityTracking();
        }
    }
    
    // Stop tracking when page is unloaded
    window.addEventListener('beforeunload', stopActivityTracking);
    
    // Export for manual control if needed
    window.SessionActivity = {
        start: startActivityTracking,
        stop: stopActivityTracking,
        update: updateActivity
    };
})();
