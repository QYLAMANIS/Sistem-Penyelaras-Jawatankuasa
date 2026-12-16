<script>
    // Mobile sidebar toggle
    const toggleBtn = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
        
        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', function(event) {
            const isClickInsideSidebar = sidebar.contains(event.target);
            const isClickOnToggle = toggleBtn.contains(event.target);
            
            if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 768) {
                sidebar.classList.remove('open');
            }
        });
    }
    
    // Active navigation highlight (fallback for dynamic content)
    function setActiveNav() {
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-item').forEach(nav => {
            const href = nav.getAttribute('href');
            if (href && currentPath === href) {
                nav.classList.add('active');
            } else if (href && currentPath.startsWith(href) && href !== '/') {
                nav.classList.add('active');
            }
        });
    }
    setActiveNav();
</script>