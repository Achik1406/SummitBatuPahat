document.addEventListener("DOMContentLoaded", function () {
    console.log('admin.js loaded');

    const allSideMenu = document.querySelectorAll('#sidebar .side-menu.top li a');

    allSideMenu.forEach(item => {
        const li = item.parentElement;

        item.addEventListener('click', function () {
            allSideMenu.forEach(i => {
                i.parentElement.classList.remove('active');
            });
            li.classList.add('active');
        });
    });

    // TOGGLE SIDEBAR
    const menuBar = document.querySelector('#content nav .bx.bx-menu');
    const sidebar = document.getElementById('sidebar');

    if (menuBar && sidebar) {
        menuBar.addEventListener('click', function () {
            sidebar.classList.toggle('hide');
        });
    }

    // Adjust sidebar on load & resize
    function adjustSidebar() {
        if (window.innerWidth <= 576) {
            sidebar.classList.add('hide');
            sidebar.classList.remove('show');
        } else {
            sidebar.classList.remove('hide');
            sidebar.classList.add('show');
        }
    }

    adjustSidebar(); // Initial run
    window.addEventListener('resize', adjustSidebar);

    // Toggle search button (responsive)
    const searchButton = document.querySelector('#content nav form .form-input button');
    const searchButtonIcon = document.querySelector('#content nav form .form-input button .bx');
    const searchForm = document.querySelector('#content nav form');

    if (searchButton && searchForm && searchButtonIcon) {
        searchButton.addEventListener('click', function (e) {
            if (window.innerWidth < 768) {
                e.preventDefault();
                searchForm.classList.toggle('show');
                if (searchForm.classList.contains('show')) {
                    searchButtonIcon.classList.replace('bx-search', 'bx-x');
                } else {
                    searchButtonIcon.classList.replace('bx-x', 'bx-search');
                }
            }
        });
    }

    // Dark mode toggle
    const switchMode = document.getElementById('switch-mode');
    if (switchMode) {
        switchMode.addEventListener('change', function () {
            document.body.classList.toggle('dark', this.checked);
        });
    }

    // Notifications & profile menus
    const notificationBtn = document.querySelector('.notification');
    const profileBtn = document.querySelector('.profile');
    const notificationMenu = document.querySelector('.notification-menu');
    const profileMenu = document.querySelector('.profile-menu');

    if (notificationBtn && notificationMenu && profileMenu) {
        notificationBtn.addEventListener('click', function () {
            notificationMenu.classList.toggle('show');
            profileMenu.classList.remove('show');
        });

        profileBtn.addEventListener('click', function () {
            profileMenu.classList.toggle('show');
            notificationMenu.classList.remove('show');
        });

        window.addEventListener('click', function (e) {
            if (!e.target.closest('.notification') && !e.target.closest('.profile')) {
                notificationMenu.classList.remove('show');
                profileMenu.classList.remove('show');
            }
        });
    }

    // Custom menu toggling logic
    function toggleMenu(menuId) {
        const menu = document.getElementById(menuId);
        const allMenus = document.querySelectorAll('.menu');

        allMenus.forEach(function (m) {
            if (m !== menu) {
                m.style.display = 'none';
            }
        });

        if (menu) {
            menu.style.display = (menu.style.display === 'none' || menu.style.display === '') ? 'block' : 'none';
        }
    }

    // Hide all menus on page load
    const allMenus = document.querySelectorAll('.menu');
    allMenus.forEach(function (menu) {
        menu.style.display = 'none';
    });

    // Optional: expose toggleMenu globally
    window.toggleMenu = toggleMenu;
});
