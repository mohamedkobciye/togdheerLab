// C:\xampp\htdocs\togdheerLab\assets\js\main.js

document.addEventListener('DOMContentLoaded', () => {
    // Dark/Light Theme Handler
    const themeToggleBtn = document.getElementById('theme-toggle-btn');
    const rootElement = document.documentElement;
    
    // Check saved theme or system preference
    const savedTheme = localStorage.getItem('theme') || 'light';
    rootElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = rootElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            rootElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            showToast(`Theme switched to ${newTheme} mode!`, 'info');
        });
    }

    function updateThemeIcon(theme) {
        if (!themeToggleBtn) return;
        const icon = themeToggleBtn.querySelector('i');
        if (icon) {
            if (theme === 'dark') {
                icon.className = 'bi bi-sun-fill';
                icon.style.color = '#ffc107';
            } else {
                icon.className = 'bi bi-moon-stars-fill';
                icon.style.color = '#fff';
            }
        }
    }

    // Scroll Header Styling
    const navbar = document.querySelector('.sticky-navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.style.padding = '5px 0';
                navbar.style.boxShadow = '0 10px 30px rgba(0,0,0,0.15)';
            } else {
                navbar.style.padding = '10px 0';
                navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
            }
        });
    }

    // Statistics Counter Animation (CountUp)
    const counters = document.querySelectorAll('.stat-number');
    if (counters.length > 0) {
        const countOptions = {
            threshold: 0.5,
            rootMargin: '0px'
        };

        const counterObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.getAttribute('data-target'), 10) || 0;
                    animateCounter(counter, target);
                    observer.unobserve(counter);
                }
            });
        }, countOptions);

        counters.forEach(counter => counterObserver.observe(counter));
    }

    function animateCounter(element, target) {
        let count = 0;
        const duration = 1500; // ms
        const increment = Math.ceil(target / (duration / 16)); // approx 60fps
        const timer = setInterval(() => {
            count += increment;
            if (count >= target) {
                element.innerText = target + (element.innerText.includes('+') ? '+' : '');
                clearInterval(timer);
            } else {
                element.innerText = count + (element.innerText.includes('+') ? '+' : '');
            }
        }, 16);
    }
});

// Toast Notification Utility
function showToast(message, type = 'success') {
    // Create toast container if not exists
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.style.position = 'fixed';
        toastContainer.style.bottom = '20px';
        toastContainer.style.right = '20px';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }

    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'error' ? 'danger' : type === 'info' ? 'info' : 'success'} border-0 show m-2`;
    toast.role = 'alert';
    toast.ariaLive = 'assertive';
    toast.ariaAtomic = 'true';
    toast.style.minWidth = '250px';

    const bgMap = {
        success: '#0A8A3A',
        danger: '#dc3545',
        info: '#0dcaf0',
        warning: '#ffc107'
    };
    
    toast.style.backgroundColor = bgMap[type] || bgMap.success;
    toast.style.boxShadow = '0 8px 16px rgba(0,0,0,0.15)';
    toast.style.borderRadius = '10px';

    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body p-3 font-weight-bold">
                <i class="bi ${type === 'error' ? 'bi-exclamation-triangle-fill' : type === 'info' ? 'bi-info-circle-fill' : 'bi-check-circle-fill'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;

    toastContainer.appendChild(toast);
    
    // Automatically remove after 4 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 500);
    }, 4000);
}
