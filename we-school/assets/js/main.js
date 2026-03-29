// Toggle favorite with instant visual feedback
function toggleFav(id, btn) {
    // Prevent double clicks
    if (btn.classList.contains('processing')) return;
    btn.classList.add('processing');
    
    // Get current state
    const isCurrentlyActive = btn.classList.contains('active');
    const icon = btn.querySelector('i');
    
    // INSTANT VISUAL FEEDBACK (before server response)
    if (!isCurrentlyActive) {
        // Adding to favorites - show immediately
        btn.classList.add('active', 'animating');
        icon.classList.remove('far');
        icon.classList.add('fas');
        
        // Show toast notification
        showFavToast('Added to Favorites ❤️');
        
        // Update navbar count immediately
        updateFavCount(1);
    } else {
        // Removing from favorites
        btn.classList.remove('active');
        icon.classList.remove('fas');
        icon.classList.add('far');
        
        showFavToast('Removed from Favorites');
        updateFavCount(-1);
    }
    
    // Send to server (background)
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        btn.classList.remove('processing', 'animating');
        
        // Sync with server response (in case of error)
        if (!data.success) {
            // Revert if server error
            if (!isCurrentlyActive) {
                btn.classList.remove('active');
                icon.classList.remove('fas');
                icon.classList.add('far');
            } else {
                btn.classList.add('active');
                icon.classList.remove('far');
                icon.classList.add('fas');
            }
        }
    })
    .catch(() => {
        btn.classList.remove('processing', 'animating');
    });
}

// Show favorite toast notification
function showFavToast(message) {
    // Remove existing toast
    const existing = document.querySelector('.fav-toast');
    if (existing) existing.remove();
    
    // Create new toast
    const toast = document.createElement('div');
    toast.className = 'fav-toast';
    toast.innerHTML = `
        <i class="fas fa-heart"></i>
        <span class="fav-toast-text">${message}</span>
    `;
    
    document.body.appendChild(toast);
    
    // Show animation
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Hide after 2 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// Update favorite count in navbar
function updateFavCount(change) {
    const badge = document.querySelector('.fav-badge');
    if (badge) {
        let count = parseInt(badge.textContent) || 0;
        count += change;
        badge.textContent = count;
        badge.style.display = count > 0 ? 'inline' : 'none';
    }
}

// Add to cart with feedback
function addToCart(id, name, price) {
    const btn = event.target.closest('.btn-add');
    const originalText = btn.innerHTML;
    
    // Visual feedback
    btn.innerHTML = '<i class="fas fa-check me-2"></i> Added!';
    btn.style.background = '#27ae60';
    
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&qty=1`
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            // Update cart badge
            const badge = document.querySelector('.cart-badge');
            if (badge) {
                badge.textContent = data.count;
                badge.style.display = 'inline';
            }
            
            // Reset button after 1.5 seconds
            setTimeout(() => {
                btn.innerHTML = originalText;
                btn.style.background = '';
            }, 1500);
        }
    });
}
function toggleFav(id, btn) {
    const icon = btn.querySelector('i');
    const isActive = btn.classList.contains('active');
    
    // INSTANT visual change
    if (!isActive) {
        btn.classList.add('active');
        icon.classList.remove('far');
        icon.classList.add('fas');
        btn.style.background = '#e74c3c';
        icon.style.color = 'white';
        
        // Optional: show "Added!" text temporarily
        const originalHTML = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check"></i>';
        setTimeout(() => btn.innerHTML = originalHTML, 800);
    } else {
        btn.classList.remove('active');
        icon.classList.remove('fas');
        icon.classList.add('far');
        btn.style.background = '';
        icon.style.color = '';
    }
    
    // Send to server
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    });
}
// إضافة للمفضلة مع إظهار الكارد فوراً
function toggleFav(id, btn) {
    const card = btn.closest('.product-card');
    const isAdding = !btn.classList.contains('active');
    
    // تأثير بصري فوري على الزر
    if (isAdding) {
        btn.classList.add('active', 'animating');
        btn.querySelector('i').classList.remove('far');
        btn.querySelector('i').classList.add('fas');
        
        // إظهار Toast
        showToast('❤️ Added to Favorites');
        
        // ======= الحل: إضافة الكارد لصفحة Favorites لو احنا فيها =======
        if (window.location.pathname.includes('favorites.php')) {
            // احنا في صفحة المفضلة، الكارد موجود بالفعل
            return;
        }
        
        // ======= الحل: إزالة الكارد من صفحة Favorites =======
        if (window.location.pathname.includes('favorites.php') && !isAdding) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => card.remove(), 300);
        }
        
    } else {
        btn.classList.remove('active');
        btn.querySelector('i').classList.remove('fas');
        btn.querySelector('i').classList.add('far');
        showToast('💔 Removed from Favorites');
        
        // لو احنا في صفحة المفضلة، نخفي الكارد
        if (window.location.pathname.includes('favorites.php')) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.remove();
                // لو مفيش كاردات تانية، نظهر "Empty"
                if (document.querySelectorAll('.product-card').length === 0) {
                    location.reload(); // نظهر حالة الفاضي
                }
            }, 300);
        }
    }
    
    // إرسال للسيرفر
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        btn.classList.remove('animating');
        // تحديث العداد في الـ Navbar
        updateFavCount(data.count);
    });
}

// Toast بسيط
function showToast(message) {
    const existing = document.querySelector('.toast-notification');
    if (existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = message;
    toast.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        z-index: 9999;
        font-weight: 500;
        animation: slideIn 0.3s ease;
        border-left: 4px solid #e74c3c;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// CSS للـ Toast
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
function toggleFavAndSend(id, btn, productData) {
    const isAdding = !btn.classList.contains('active');
    
    // تأثير بصري
    if (isAdding) {
        btn.classList.add('active');
        btn.querySelector('i').classList.remove('far');
        btn.querySelector('i').classList.add('fas');
        showToast('❤️ Added to Favorites');
        
        // ======= الحل الرئيسي: فتح favorites في tab جديدة لو مش مفتوحة =======
        // أو: تخزين في localStorage للـ cross-tab communication
        
    } else {
        btn.classList.remove('active');
        btn.querySelector('i').classList.remove('fas');
        btn.querySelector('i').classList.add('far');
        showToast('💔 Removed from Favorites');
    }
    
    // إرسال للسيرفر
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        updateFavCount(data.count);
    });
}
// إضافة للمفضلة مع إظهار الكارد فوراً
function toggleFav(id, btn) {
    const card = btn.closest('.product-card');
    const isAdding = !btn.classList.contains('active');
    
    // تأثير بصري فوري على الزر
    if (isAdding) {
        btn.classList.add('active', 'animating');
        btn.querySelector('i').classList.remove('far');
        btn.querySelector('i').classList.add('fas');
        
        // إظهار Toast
        showToast('❤️ Added to Favorites');
        
        // ======= الحل: إضافة الكارد لصفحة Favorites لو احنا فيها =======
        if (window.location.pathname.includes('favorites.php')) {
            // احنا في صفحة المفضلة، الكارد موجود بالفعل
            return;
        }
        
        // ======= الحل: إزالة الكارد من صفحة Favorites =======
        if (window.location.pathname.includes('favorites.php') && !isAdding) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => card.remove(), 300);
        }
        
    } else {
        btn.classList.remove('active');
        btn.querySelector('i').classList.remove('fas');
        btn.querySelector('i').classList.add('far');
        showToast('💔 Removed from Favorites');
        
        // لو احنا في صفحة المفضلة، نخفي الكارد
        if (window.location.pathname.includes('favorites.php')) {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.remove();
                // لو مفيش كاردات تانية، نظهر "Empty"
                if (document.querySelectorAll('.product-card').length === 0) {
                    location.reload(); // نظهر حالة الفاضي
                }
            }, 300);
        }
    }
    
    // إرسال للسيرفر
    fetch('cart-handler.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=fav&id=${id}`
    })
    .then(r => r.json())
    .then(data => {
        btn.classList.remove('animating');
        // تحديث العداد في الـ Navbar
        updateFavCount(data.count);
    });
}

// Toast بسيط
function showToast(message) {
    const existing = document.querySelector('.toast-notification');
    if (existing) existing.remove();
    
    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.innerHTML = message;
    toast.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: white;
        padding: 16px 24px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        z-index: 9999;
        font-weight: 500;
        animation: slideIn 0.3s ease;
        border-left: 4px solid #e74c3c;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 2000);
}

// CSS للـ Toast
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
// حفظ المفضلة في LocalStorage
function saveFavToStorage() {
    fetch('cart-handler.php?action=get_favs')
        .then(r => r.json())
        .then(data => {
            localStorage.setItem('favorites', JSON.stringify(data.favorites));
        });
}

// عند فتح favorites.php، نجيب من LocalStorage أولاً
window.addEventListener('load', function() {
    if (window.location.pathname.includes('favorites.php')) {
        const stored = localStorage.getItem('favorites');
        if (stored) {
            const favs = JSON.parse(stored);
            // تحديث العداد
            updateFavCount(favs.length);
        }
    }
});