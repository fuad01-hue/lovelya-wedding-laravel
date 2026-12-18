(function () {
    function initLovelyaNav() {
        var sidebar = document.querySelector('[data-lw-sidebar], .atelier-rail, aside');
        if (!sidebar) return;

        sidebar.setAttribute('data-lw-sidebar', 'true');
        if (sidebar.parentElement) {
            sidebar.parentElement.setAttribute('data-lw-shell', 'true');
        }

        var mainArea = document.querySelector('[data-lw-main], .atelier-main');
        if (mainArea) {
            mainArea.setAttribute('data-lw-main', 'true');
        }

        var topbar = document.querySelector('[data-lw-topbar], .atelier-topbar');
        if (topbar) {
            topbar.setAttribute('data-lw-topbar', 'true');
        }

        // Backdrop layar HP
        var backdrop = document.getElementById('lwMobileBackdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.id = 'lwMobileBackdrop';
            document.body.appendChild(backdrop);
        }

        var toggleBtn = document.getElementById('lwSidebarToggle');
        var closeBtn = document.getElementById('lwSidebarCloseBtn');

        function openMobileNav() {
            document.body.classList.add('lw-mobile-nav-open');
            document.body.style.overflow = 'hidden';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'true');
        }

        function closeMobileNav() {
            document.body.classList.remove('lw-mobile-nav-open');
            document.body.style.overflow = '';
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', 'false');
        }

        function setDesktopCollapsed(collapsed) {
            document.body.classList.toggle('lw-sidebar-collapsed', collapsed);
            if (toggleBtn) toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
            try {
                localStorage.setItem('lw_sidebar_collapsed', collapsed ? '1' : '0');
            } catch (e) {}
        }

        // Terapkan status tersimpan di desktop
        try {
            if (window.innerWidth > 860) {
                var saved = localStorage.getItem('lw_sidebar_collapsed') === '1';
                setDesktopCollapsed(saved);
            }
        } catch (e) {}

        if (closeBtn) {
            closeBtn.addEventListener('click', function () {
                if (window.innerWidth <= 860) {
                    closeMobileNav();
                } else {
                    setDesktopCollapsed(true);
                }
            });
        }

        if (toggleBtn) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (window.innerWidth <= 860) {
                    if (document.body.classList.contains('lw-mobile-nav-open')) {
                        closeMobileNav();
                    } else {
                        openMobileNav();
                    }
                } else {
                    var isCollapsed = document.body.classList.contains('lw-sidebar-collapsed');
                    setDesktopCollapsed(!isCollapsed);
                }
            });
        }

        backdrop.addEventListener('click', closeMobileNav);

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth <= 860) {
                    closeMobileNav();
                }
            });
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 860) {
                closeMobileNav();
                try {
                    setDesktopCollapsed(localStorage.getItem('lw_sidebar_collapsed') === '1');
                } catch (e) {}
            } else {
                document.body.classList.remove('lw-sidebar-collapsed');
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLovelyaNav);
    } else {
        initLovelyaNav();
    }
})();
