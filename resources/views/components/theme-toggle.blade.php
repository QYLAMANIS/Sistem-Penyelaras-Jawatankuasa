<div class="theme-switch-wrapper">
    <i class="fas fa-sun theme-icon"></i>
    <label class="theme-switch">
        <input type="checkbox" id="darkModeToggle">
        <span class="slider"></span>
    </label>
    <i class="fas fa-moon theme-icon"></i>
</div>

@push('scripts')
<script>
    // Dark mode initialization
    (function() {
        const toggle = document.getElementById('darkModeToggle');
        if (!toggle) return;
        
        if (localStorage.getItem('theme') === 'dark') {
            document.body.classList.add('dark');
            toggle.checked = true;
        } else if (localStorage.getItem('theme') === 'light') {
            document.body.classList.remove('dark');
            toggle.checked = false;
        } else {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (prefersDark) {
                document.body.classList.add('dark');
                toggle.checked = true;
            }
        }
        
        toggle.addEventListener('change', (e) => {
            if (e.target.checked) {
                document.body.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.body.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            }
        });
    })();
</script>
@endpush