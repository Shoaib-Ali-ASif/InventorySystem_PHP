/**
 * Device Fingerprinting Library
 * Generates a unique device fingerprint using browser and system parameters
 */

(function() {
    'use strict';
    
    /**
     * Generate device fingerprint
     */
    function generateFingerprint() {
        const components = [];
        
        // User Agent
        components.push(navigator.userAgent || '');
        
        // Language
        components.push(navigator.language || navigator.userLanguage || '');
        
        // Screen properties
        components.push(screen.width + 'x' + screen.height);
        components.push(screen.colorDepth || '');
        components.push(screen.pixelDepth || '');
        
        // Timezone
        components.push(Intl.DateTimeFormat().resolvedOptions().timeZone || '');
        
        // Platform
        components.push(navigator.platform || '');
        
        // Hardware concurrency
        components.push(navigator.hardwareConcurrency || '');
        
        // Max touch points
        components.push(navigator.maxTouchPoints || '');
        
        // Canvas fingerprint (simplified)
        try {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            ctx.textBaseline = 'top';
            ctx.font = '14px Arial';
            ctx.fillText('Device fingerprint', 2, 2);
            components.push(canvas.toDataURL());
        } catch(e) {
            components.push('canvas-unsupported');
        }
        
        // WebGL fingerprint (simplified)
        try {
            const canvas = document.createElement('canvas');
            const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            if (gl) {
                const debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
                if (debugInfo) {
                    components.push(gl.getParameter(debugInfo.UNMASKED_VENDOR_WEBGL));
                    components.push(gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL));
                }
            }
        } catch(e) {
            components.push('webgl-unsupported');
        }
        
        // Audio context fingerprint (simplified)
        try {
            const audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioContext.createOscillator();
            const analyser = audioContext.createAnalyser();
            oscillator.connect(analyser);
            oscillator.start(0);
            oscillator.stop(0);
            components.push('audio-supported');
        } catch(e) {
            components.push('audio-unsupported');
        }
        
        // Combine all components and hash
        const fingerprintString = components.join('|');
        
        // Simple hash function (for production, consider using a library like crypto-js)
        function hashString(str) {
            let hash = 0;
            if (str.length === 0) return hash.toString();
            for (let i = 0; i < str.length; i++) {
                const char = str.charCodeAt(i);
                hash = ((hash << 5) - hash) + char;
                hash = hash & hash; // Convert to 32bit integer
            }
            return Math.abs(hash).toString(16);
        }
        
        return hashString(fingerprintString);
    }
    
    /**
     * Get device information
     */
    function getDeviceInfo() {
        return {
            device_fingerprint: generateFingerprint(),
            user_agent: navigator.userAgent || '',
            language: navigator.language || navigator.userLanguage || '',
            platform: navigator.platform || '',
            screen_width: screen.width || 0,
            screen_height: screen.height || 0,
            color_depth: screen.colorDepth || 0,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone || '',
            hardware_concurrency: navigator.hardwareConcurrency || 0,
            max_touch_points: navigator.maxTouchPoints || 0
        };
    }
    
    /**
     * Add fingerprint to form before submission
     */
    function addFingerprintToForm(form) {
        if (!form) return;
        
        const deviceInfo = getDeviceInfo();
        
        // Remove existing fingerprint input if any
        const existing = form.querySelector('input[name="device_fingerprint"]');
        if (existing) {
            existing.remove();
        }
        
        // Add hidden input with fingerprint
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'device_fingerprint';
        input.value = deviceInfo.device_fingerprint;
        form.appendChild(input);
        
        // Also add device info as JSON (optional, for detailed tracking)
        const deviceInfoInput = document.createElement('input');
        deviceInfoInput.type = 'hidden';
        deviceInfoInput.name = 'device_info';
        deviceInfoInput.value = JSON.stringify(deviceInfo);
        form.appendChild(deviceInfoInput);
    }
    
    /**
     * Initialize device fingerprinting
     */
    function init() {
        // Find all login forms
        const forms = document.querySelectorAll('form[action*="auth"]');
        
        forms.forEach(form => {
            // Add fingerprint on form submit
            form.addEventListener('submit', function(e) {
                addFingerprintToForm(this);
            }, false);
            
            // Also add on page load (in case form is submitted via JavaScript)
            addFingerprintToForm(form);
        });
        
        // Store fingerprint in sessionStorage for later use
        const deviceInfo = getDeviceInfo();
        sessionStorage.setItem('device_fingerprint', deviceInfo.device_fingerprint);
        sessionStorage.setItem('device_info', JSON.stringify(deviceInfo));
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    // Export for global access if needed
    window.DeviceFingerprint = {
        generate: generateFingerprint,
        getInfo: getDeviceInfo
    };
})();
