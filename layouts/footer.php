     </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.2/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
  <script src="//cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.min.js"></script>
  <script type="text/javascript" src="libs/js/functions.js"></script>
  <!-- Dark Mode Toggle Script - Load at end for DOM ready -->
  <script src="libs/js/dark-mode.js"></script>
  <script>
    // Ensure dark mode toggle works after page load
    document.addEventListener('DOMContentLoaded', function() {
      const darkModeToggle = document.getElementById('dark-mode-toggle');
      if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function(e) {
          e.preventDefault();
          if (typeof toggleDarkMode === 'function') {
            toggleDarkMode();
          } else {
            console.error('Dark mode toggle function not loaded');
            // Fallback: try to load theme directly
            const isDark = document.body.classList.contains('dark-mode');
            if (isDark) {
              document.body.classList.remove('dark-mode');
              document.documentElement.classList.remove('dark-mode');
              localStorage.setItem('darkMode', 'false');
              darkModeToggle.querySelector('i').className = 'fa fa-moon';
            } else {
              document.body.classList.add('dark-mode');
              document.documentElement.classList.add('dark-mode');
              localStorage.setItem('darkMode', 'true');
              darkModeToggle.querySelector('i').className = 'fa fa-sun';
            }
          }
          return false;
        });
      }
    });
  </script>
  </body>
</html>

<?php if(isset($db)) { $db->db_disconnect(); } ?>
