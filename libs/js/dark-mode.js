/**
 * Dark Mode Toggle Functionality
 * Handles dark mode switching, localStorage persistence, and theme application
 */

// Global dark mode state
let isDarkMode = false;

// Apply dark mode theme
function applyDarkModeTheme(dark) {
  const html = document.documentElement;
  const body = document.body;
  
  if (dark) {
    html.classList.add('dark-mode');
    body.classList.add('dark-mode');
  } else {
    html.classList.remove('dark-mode');
    body.classList.remove('dark-mode');
  }
  
  // Update toggle button icon
  updateDarkModeButton(dark);
  
  // Save preference
  localStorage.setItem('darkMode', dark.toString());
  
  isDarkMode = dark;
}

// Update toggle button icon
function updateDarkModeButton(dark) {
  const toggleBtn = document.getElementById('dark-mode-toggle');
  if (toggleBtn) {
    const icon = toggleBtn.querySelector('i');
    if (icon) {
      if (dark) {
        icon.className = 'fa fa-sun';
        toggleBtn.title = 'Switch to Light Mode';
      } else {
        icon.className = 'fa fa-moon';
        toggleBtn.title = 'Switch to Dark Mode';
      }
    }
  }
}

// Toggle dark mode
function toggleDarkMode() {
  isDarkMode = !isDarkMode;
  applyDarkModeTheme(isDarkMode);
  
  // Add animation effect
  const toggleBtn = document.getElementById('dark-mode-toggle');
  if (toggleBtn) {
    toggleBtn.classList.add('animating');
    setTimeout(() => {
      toggleBtn.classList.remove('animating');
    }, 300);
  }
}

// Initialize dark mode on page load
function initDarkMode() {
  // Check localStorage for saved preference
  const savedTheme = localStorage.getItem('darkMode');
  
  // Check system preference if no saved preference
  if (savedTheme === null) {
    const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    isDarkMode = prefersDark;
  } else {
    isDarkMode = savedTheme === 'true';
  }

  // Apply theme immediately
  applyDarkModeTheme(isDarkMode);
}

// Listen for system theme changes
if (window.matchMedia) {
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
    // Only auto-switch if user hasn't manually set a preference
    if (localStorage.getItem('darkMode') === null) {
      isDarkMode = e.matches;
      applyDarkModeTheme(isDarkMode);
    }
  });
}

// Initialize when DOM is ready
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initDarkMode);
} else {
  // DOM already loaded
  initDarkMode();
}

// Expose toggle function globally
window.toggleDarkMode = toggleDarkMode;

