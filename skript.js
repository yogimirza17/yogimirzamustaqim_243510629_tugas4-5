// --- Theme Toggle (Dark / Light Mode) ---
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon = document.getElementById('theme-icon');

const savedTheme = localStorage.getItem('theme') || 'light';
if (savedTheme === 'dark') {
    document.body.classList.add('dark');
    themeIcon.className = 'fa-regular fa-sun';
} else {
    document.body.classList.remove('dark');
    themeIcon.className = 'fa-regular fa-moon';
}

themeToggleBtn.addEventListener('click', () => {
    if (document.body.classList.contains('dark')) {
        document.body.classList.remove('dark');
        themeIcon.className = 'fa-regular fa-moon';
        localStorage.setItem('theme', 'light');
    } else {
        document.body.classList.add('dark');
        themeIcon.className = 'fa-regular fa-sun';
        localStorage.setItem('theme', 'dark');
    }
});

// --- Mobile Menu Toggle ---
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');
const menuIcon = document.getElementById('menu-icon');

mobileMenuBtn.addEventListener('click', () => {
    const isHidden = mobileMenu.classList.contains('hidden');
    if (isHidden) {
        mobileMenu.classList.remove('hidden');
        menuIcon.className = 'fa-solid fa-xmark';
    } else {
        mobileMenu.classList.add('hidden');
        menuIcon.className = 'fa-solid fa-bars';
    }
});

document.querySelectorAll('.mobile-nav-link').forEach(link => {
    link.addEventListener('click', () => {
        mobileMenu.classList.add('hidden');
        menuIcon.className = 'fa-solid fa-bars';
    });
});

// --- Dialog Konfirmasi Reset Todo (Custom Modal) ---
window.confirmReset = function() {
    const overlay = document.createElement('div');
    overlay.className = 'modal-overlay';
    overlay.id = 'reset-confirm-modal';
    
    overlay.innerHTML = `
        <div class="modal-box">
            <p class="modal-text">Apakah Anda yakin ingin menghapus semua tugas?</p>
            <div class="modal-buttons">
                <button type="button" class="btn-modal-cancel" id="btn-cancel-reset">Batal</button>
                <button type="button" class="btn-modal-confirm" id="btn-confirm-reset">Hapus</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(overlay);
    
    document.getElementById('btn-cancel-reset').onclick = () => overlay.remove();
    document.getElementById('btn-confirm-reset').onclick = () => {
        window.location.href = 'proses_todo.php?clear=1';
        overlay.remove();
    };
    
    overlay.onclick = (e) => {
        if (e.target === overlay) overlay.remove();
    };
};

// --- SVG Avatar Generator Fallback ---
window.handleImageError = function(image) {
    image.onerror = null;
    image.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="none"><rect width="100" height="100" fill="%23f1f5f9"/><circle cx="50" cy="40" r="18" fill="%2394a3b8"/><path d="M22,82 C22,65 34,58 50,58 C66,58 78,65 78,82" fill="%2394a3b8"/></svg>`;
    if (document.body.classList.contains('dark')) {
        image.src = `data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="none"><rect width="100" height="100" fill="%230f172a"/><circle cx="50" cy="40" r="18" fill="%23475569"/><path d="M22,82 C22,65 34,58 50,58 C66,58 78,65 78,82" fill="%23475569"/></svg>`;
    }
};