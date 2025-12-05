// Fungsi untuk menampilkan notifikasi
function showNotification(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.style.minWidth = '300px';
    
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Fungsi untuk update quantity di keranjang
function updateQuantity(itemId, change) {
    const input = document.getElementById(`quantity-${itemId}`);
    const currentValue = parseInt(input.value);
    const newValue = currentValue + change;
    
    if (newValue >= 1) {
        input.value = newValue;
        
        // Update via AJAX
        fetch(`cart.php?update=${itemId}&quantity=${newValue}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById(`subtotal-${itemId}`).textContent = 
                        `Rp ${data.subtotal.toLocaleString('id-ID')}`;
                    document.getElementById('total-amount').textContent = 
                        `Rp ${data.total.toLocaleString('id-ID')}`;
                    showNotification('Keranjang berhasil diperbarui!');
                }
            });
    }
}

// Validasi form checkout
function validateCheckoutForm() {
    const address = document.getElementById('shipping_address').value;
    const payment = document.getElementById('payment_method').value;
    
    if (!address.trim()) {
        showNotification('Alamat pengiriman harus diisi!', 'danger');
        return false;
    }
    
    if (!payment) {
        showNotification('Metode pembayaran harus dipilih!', 'danger');
        return false;
    }
    
    return true;
}

// Fungsi untuk search produk
function searchProducts() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const productCards = document.querySelectorAll('.product-card');
    
    productCards.forEach(card => {
        const productName = card.querySelector('.product-name').textContent.toLowerCase();
        const productDesc = card.querySelector('.product-desc').textContent.toLowerCase();
        
        if (productName.includes(searchTerm) || productDesc.includes(searchTerm)) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Event listeners saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', searchProducts);
    }
    
    // Update cart quantity buttons
    document.querySelectorAll('.quantity-btn').forEach(button => {
        button.addEventListener('click', function() {
            const itemId = this.dataset.itemId;
            const change = this.classList.contains('increase') ? 1 : -1;
            updateQuantity(itemId, change);
        });
    });
});