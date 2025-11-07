
        document.getElementById('menu-toggle').addEventListener('click', function () {
            const mobileMenu = document.getElementById('mobile-menu');
            const searchBar = document.getElementById('search-bar');
            const welcomeMsg = document.getElementById('welcome-message');
            const userSection = document.getElementById('user-section');

            // Toggle mobile menu
            mobileMenu.classList.toggle('hidden');

            // Hide desktop elements on mobile when menu is open
            if (window.innerWidth < 768) {
                searchBar.classList.add('hidden');
                welcomeMsg.classList.add('hidden');
                userSection.classList.add('hidden');
            }
        });

        // Toggle Sidebar on Mobile
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebar = document.getElementById('sidebar');

        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('-translate-x-full');
        });

        // Collapse/Expand Sidebar on Desktop
        const collapseToggle = document.getElementById('collapse-toggle');

        collapseToggle.addEventListener('click', () => {
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');

            // Toggle icons and text
            const navItems = sidebar.querySelectorAll('nav a span');
            const navIcons = sidebar.querySelectorAll('nav a i');

            navItems.forEach(item => item.classList.toggle('hidden'));
            collapseToggle.querySelector('span').textContent =
                sidebar.classList.contains('w-20') ? 'Expand' : 'Collapse';
            collapseToggle.querySelector('i').className =
                sidebar.classList.contains('w-20') ? 'fa-solid fa-angles-right mr-2' : 'fa-solid fa-angles-left mr-2';
        });
    