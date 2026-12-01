/* Funciones del menú principal de ConectUS. */
function toggleDropdown() {
    const dropdown = document.getElementById('dropdownMenu');

    if (dropdown) {
        dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
    }
}

function toggleMobileMenu() {
    const nav = document.getElementById('nav-menu');
    const button = document.querySelector('.menu-toggle');

    if (nav) {
        nav.classList.toggle('active');
    }

    if (button) {
        button.classList.toggle('active');
    }
}

function toggleReservationsDropdown(event, dropdownId) {
    event.preventDefault();

    const dropdown = document.getElementById(dropdownId);

    if (!dropdown) {
        return;
    }

    document.querySelectorAll('.reservations-dropdown').forEach(function (item) {
        if (item !== dropdown) {
            item.style.display = 'none';
        }
    });

    dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
}

document.addEventListener('click', function (event) {
    if (!event.target.closest('.dropdown') && !event.target.closest('.logo')) {
        document.querySelectorAll('.reservations-dropdown').forEach(function (item) {
            item.style.display = 'none';
        });

        const logoDropdown = document.getElementById('dropdownMenu');
        if (logoDropdown) {
            logoDropdown.style.display = 'none';
        }
    }
});
