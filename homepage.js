// Homepage JavaScript
$(document).ready(function() {
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        
        const target = this.hash;
        const $target = $(target);
        
        $('html, body').animate({
            'scrollTop': $target.offset().top - 80
        }, 800, 'swing');
    });
    
    // Back to top button
    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').addClass('show');
        } else {
            $('.back-to-top').removeClass('show');
        }
    });
    
    $('.back-to-top').click(function(e) {
        e.preventDefault();
        $('html, body').animate({scrollTop: 0}, 800);
        return false;
    });
    
    // Update cart count
    function updateCartCount() {
        $.ajax({
            url: 'user/get_cart_count.php',
            method: 'GET',
            success: function(response) {
                $('.cart-count').text(response.count || 0);
            }
        });
    }
    
    // Update cart count on page load if user is logged in
    if ($('.cart-count').length) {
        updateCartCount();
    }
    
    // Product image hover effect enhancement
    $('.product-card').hover(
        function() {
            $(this).find('.product-overlay').css('opacity', '1');
        },
        function() {
            $(this).find('.product-overlay').css('opacity', '0');
        }
    );
    
    // Add to cart animation
    $(document).on('submit', 'form[action*="cart.php"]', function(e) {
        e.preventDefault();
        
        const form = $(this);
        const productCard = form.closest('.product-card');
        const button = form.find('button[type="submit"]');
        const originalText = button.html();
        
        // Show loading state
        button.html('<i class="fas fa-spinner fa-spin"></i> Menambahkan...');
        button.prop('disabled', true);
        
        // Simulate API call
        setTimeout(function() {
            // In a real application, you would make an AJAX request here
            
            // Show success animation
            productCard.addClass('added-to-cart');
            
            // Update cart count
            const currentCount = parseInt($('.cart-count').text());
            $('.cart-count').text(currentCount + 1);
            
            // Show success message
            showNotification('Produk berhasil ditambahkan ke keranjang!', 'success');
            
            // Reset button state
            setTimeout(function() {
                button.html(originalText);
                button.prop('disabled', false);
                productCard.removeClass('added-to-cart');
            }, 1500);
            
            // Actually submit the form (remove this in production if using AJAX)
            form[0].submit();
        }, 1000);
    });
    
    // Notification function
    function showNotification(message, type) {
        const notification = $('<div class="notification alert alert-' + type + ' alert-dismissible fade show"></div>');
        notification.html('<strong>' + (type === 'success' ? 'Sukses!' : 'Peringatan!') + '</strong> ' + message + 
                         '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>');
        
        $('body').append(notification);
        
        notification.css({
            'position': 'fixed',
            'top': '20px',
            'right': '20px',
            'z-index': '9999',
            'min-width': '300px'
        });
        
        // Auto remove after 5 seconds
        setTimeout(function() {
            notification.alert('close');
        }, 5000);
    }
    
    // Animate stats counters
    function animateStats() {
        $('.stat-item h3').each(function() {
            const $this = $(this);
            const countTo = parseInt($this.text().replace('+', ''));
            
            $({countNum: 0}).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum) + '+');
                },
                complete: function() {
                    $this.text(countTo + '+');
                }
            });
        });
    }
    
    // Animate stats when they come into view
    if ($('.hero-stats').length) {
        const observer = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting) {
                animateStats();
                observer.unobserve(entries[0].target);
            }
        }, { threshold: 0.5 });
        
        observer.observe($('.hero-stats')[0]);
    }
    
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();
    
    // Parallax effect for hero section
    $(window).scroll(function() {
        const scrolled = $(window).scrollTop();
        $('.hero-image img').css('transform', 'translateY(' + (scrolled * 0.05) + 'px)');
    });
});

// Add CSS for animations
const style = document.createElement('style');
style.textContent = `
    .notification {
        animation: slideIn 0.5s ease;
    }
    
    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .added-to-cart {
        animation: pulse 1s;
    }
    
    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(255, 107, 139, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(255, 107, 139, 0); }
        100% { box-shadow: 0 0 0 0 rgba(255, 107, 139, 0); }
    }
`;
document.head.appendChild(style);