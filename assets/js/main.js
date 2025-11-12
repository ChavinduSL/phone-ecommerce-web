// Phone Store - Main JavaScript File

// ============================================
// Theme Toggle (Dark/Light Mode)
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = themeToggle?.querySelector('.theme-icon');
    
    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', currentTheme);
    updateThemeIcon(currentTheme);
    
    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            playSound('click');
        });
    }
    
    function updateThemeIcon(theme) {
        if (themeIcon) {
            themeIcon.textContent = theme === 'dark' ? '☀️' : '🌙';
        }
    }
});

// ============================================
// Mobile Menu Toggle
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mainNav = document.getElementById('mainNav');
    
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            mainNav.classList.toggle('active');
            playSound('click');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!mainNav.contains(e.target) && !mobileMenuToggle.contains(e.target)) {
                mainNav.classList.remove('active');
            }
        });
    }
});

// ============================================
// Hero Slider
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    let currentSlide = 0;
    
    if (slides.length > 0) {
        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.toggle('active', i === index);
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
        }
        
        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }
        
        // Auto-advance slides
        setInterval(nextSlide, 5000);
        
        // Dot navigation
        dots.forEach((dot, index) => {
            dot.addEventListener('click', function() {
                currentSlide = index;
                showSlide(currentSlide);
            });
        });
    }
});

// ============================================
// Shopping Cart Functions
// ============================================
function addToCart(productId, productName, productPrice, productImage) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    
    const existingItem = cart.find(item => item.id === productId);
    
    if (existingItem) {
        existingItem.quantity += 1;
    } else {
        cart.push({
            id: productId,
            name: productName,
            price: parseFloat(productPrice),
            image: productImage,
            quantity: 1
        });
    }
    
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    playSound('add');
    showNotification('Product added to cart!', 'success');
}

function removeFromCart(productId) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    cart = cart.filter(item => item.id !== productId);
    localStorage.setItem('cart', JSON.stringify(cart));
    updateCartCount();
    playSound('remove');
    showNotification('Product removed from cart', 'info');
    
    // Reload cart page if on cart page
    if (window.location.pathname.includes('cart.php')) {
        location.reload();
    }
}

function updateCartQuantity(productId, quantity) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];
    const item = cart.find(item => item.id === productId);
    
    if (item) {
        if (quantity <= 0) {
            removeFromCart(productId);
        } else {
            item.quantity = parseInt(quantity);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            if (window.location.pathname.includes('cart.php')) {
                location.reload();
            }
        }
    }
}

function updateCartCount() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
    const cartCountElements = document.querySelectorAll('.cart-count');
    cartCountElements.forEach(el => {
        el.textContent = totalItems;
    });
}

function getCartTotal() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

// Initialize cart count on page load
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
});

// ============================================
// Quick View Modal
// ============================================
function openQuickView(productId, productName, productBrand, productPrice, productImage, productDescription) {
    const modal = document.getElementById('quickViewModal');
    if (!modal) {
        createQuickViewModal();
    }
    
    const modalContent = document.getElementById('quickViewContent');
    if (modalContent) {
        // Determine image path based on current page location
        const isRoot = window.location.pathname.includes('index.php') || window.location.pathname === '/' || window.location.pathname.endsWith('/');
        const imageBasePath = isRoot ? 'assets/images/' : '../assets/images/';
        const imagePath = imageBasePath + productImage;
        const imageHtml = `<img src="${imagePath}" alt="${productName}" style="width: 100%; height: 100%; object-fit: contain; max-height: 400px;">`;
        
        modalContent.innerHTML = `
            <div class="quick-view-content">
                <div class="quick-view-image">
                    <div class="product-image" style="display: flex; align-items: center; justify-content: center; min-height: 300px;">
                        ${imageHtml}
                    </div>
                </div>
                <div class="quick-view-details">
                    <span class="product-brand">${productBrand}</span>
                    <h2 class="product-name">${productName}</h2>
                    <p class="product-description">${productDescription || 'Premium smartphone with advanced features.'}</p>
                    <div class="product-price">$${parseFloat(productPrice).toFixed(2)}</div>
                    <div class="product-actions" style="margin-top: 1.5rem;">
                        <button class="btn btn-primary" onclick="addToCart(${productId}, '${productName}', ${productPrice}, '${productImage}'); closeQuickView();">
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
        `;
    }
    
    document.getElementById('quickViewModal').classList.add('active');
    playSound('click');
}

function closeQuickView() {
    const modal = document.getElementById('quickViewModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

function createQuickViewModal() {
    const modal = document.createElement('div');
    modal.id = 'quickViewModal';
    modal.className = 'modal';
    modal.innerHTML = `
        <div class="modal-content">
            <button class="modal-close" onclick="closeQuickView()">&times;</button>
            <div id="quickViewContent"></div>
        </div>
    `;
    document.body.appendChild(modal);
    
    // Close on background click
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeQuickView();
        }
    });
}

// ============================================
// Search and Filter
// ============================================
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const brandFilter = document.getElementById('brandFilter');
    const priceFilter = document.getElementById('priceFilter');
    
    function filterProducts() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const selectedBrand = brandFilter?.value || 'all';
        const selectedPrice = priceFilter?.value || 'all';
        
        const productCards = document.querySelectorAll('.product-card');
        
        productCards.forEach(card => {
            const name = card.querySelector('.product-name')?.textContent.toLowerCase() || '';
            const brand = card.querySelector('.product-brand')?.textContent.toLowerCase() || '';
            const priceText = card.querySelector('.product-price')?.textContent || '';
            const price = parseFloat(priceText.replace(/[^0-9.]/g, '')) || 0;
            
            let matchesSearch = name.includes(searchTerm) || brand.includes(searchTerm);
            let matchesBrand = selectedBrand === 'all' || brand.includes(selectedBrand.toLowerCase());
            let matchesPrice = true;
            
            if (selectedPrice !== 'all') {
                switch(selectedPrice) {
                    case 'low':
                        matchesPrice = price < 500;
                        break;
                    case 'medium':
                        matchesPrice = price >= 500 && price < 800;
                        break;
                    case 'high':
                        matchesPrice = price >= 800;
                        break;
                }
            }
            
            if (matchesSearch && matchesBrand && matchesPrice) {
                card.style.display = 'block';
                card.style.animation = 'fadeInUp 0.5s ease';
            } else {
                card.style.display = 'none';
            }
        });
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
    if (brandFilter) {
        brandFilter.addEventListener('change', filterProducts);
    }
    if (priceFilter) {
        priceFilter.addEventListener('change', filterProducts);
    }
});

// ============================================
// Sound Effects
// ============================================
function playSound(type) {
    // Create audio context for sound effects
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    
    let frequency = 800;
    let duration = 100;
    
    switch(type) {
        case 'click':
            frequency = 600;
            duration = 50;
            break;
        case 'add':
            frequency = 800;
            duration = 100;
            break;
        case 'remove':
            frequency = 400;
            duration = 100;
            break;
    }
    
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();
    
    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);
    
    oscillator.frequency.value = frequency;
    oscillator.type = 'sine';
    
    gainNode.gain.setValueAtTime(0.1, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + duration / 1000);
    
    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + duration / 1000);
}

// ============================================
// Notifications
// ============================================
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#3b82f6'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        z-index: 3000;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// ============================================
// Form Validation
// ============================================
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            input.style.borderColor = '';
        }
    });
    
    return isValid;
}

// ============================================
// Smooth Scroll
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
});

// Add CSS animations for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }
    
    .quick-view-content {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }
    
    @media (max-width: 768px) {
        .quick-view-content {
            grid-template-columns: 1fr;
        }
    }
`;
document.head.appendChild(style);

