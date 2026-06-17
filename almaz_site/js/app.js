const App = {
    deliveryPricePerKm: 200,
    minDeliveryCost: 1000,
    currentProduct: null,
    products: [],
    cart: []
};

document.addEventListener('DOMContentLoaded', function() {
    loadCartFromSession();
    initMobileMenu();
    initUserMenu();
    initModal();
    initAddToCartButtons();
    if (document.getElementById('calculatorForm')) {
        initCalculator();
    }
    initCartEditButtons();
    updateCartCount();
});

function initMobileMenu() {
    const menuBtn = document.getElementById('mobileMenuBtn');
    const nav = document.getElementById('mainNav');
    
    if (menuBtn && nav) {
        menuBtn.addEventListener('click', function() {
            nav.classList.toggle('active');
            menuBtn.classList.toggle('active');
        });
        
        nav.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', function() {
                nav.classList.remove('active');
                menuBtn.classList.remove('active');
            });
        });
    }
}

function initUserMenu() {
    const userBtn = document.getElementById('userBtn');
    const userDropdown = document.getElementById('userDropdown');
    
    if (userBtn && userDropdown) {
        userBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('show');
        });
        
        document.addEventListener('click', function() {
            userDropdown.classList.remove('show');
        });
    }
}

function initModal() {
    const modal = document.getElementById('productModal');
    const overlay = document.getElementById('modalOverlay');
    const closeBtn = document.getElementById('modalClose');
    const cancelBtn = document.getElementById('modalCancel');
    const form = document.getElementById('modalForm');
    const qtyMinus = document.getElementById('qtyMinus');
    const qtyPlus = document.getElementById('qtyPlus');
    const quantityInput = document.getElementById('modalQuantity');
    const deliveryDistance = document.getElementById('deliveryDistance');
    const deliveryAddress = document.getElementById('deliveryAddress');
    
    if (!modal) return;
    
    function closeModal() {
        modal.classList.remove('show');
        document.body.style.overflow = '';
        
        if (document.querySelector('.cart-page')) {
            setTimeout(initCartEditButtons, 100);
        }
    }
    
    if (overlay) overlay.addEventListener('click', closeModal);
    if (closeBtn) closeBtn.addEventListener('click', closeModal);
    if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
    
    if (qtyMinus && quantityInput) {
        qtyMinus.addEventListener('click', function() {
            let value = parseInt(quantityInput.value) || 1;
            if (value > 1) {
                quantityInput.value = value - 1;
                updateModalTotal();
            }
        });
    }
    
    if (qtyPlus && quantityInput) {
        qtyPlus.addEventListener('click', function() {
            let value = parseInt(quantityInput.value) || 1;
            if (value < 1000) {
                quantityInput.value = value + 1;
                updateModalTotal();
            }
        });
    }
    
    if (quantityInput) {
        quantityInput.addEventListener('input', updateModalTotal);
    }
    
    if (deliveryDistance) {
        deliveryDistance.addEventListener('input', updateModalTotal);
    }
    
    if (deliveryDistance && deliveryAddress && document.getElementById('addressGroup')) {
        deliveryDistance.addEventListener('input', function() {
            const addressGroup = document.getElementById('addressGroup');
            const notesGroup = document.getElementById('notesGroup');
            if (parseInt(this.value) > 0) {
                addressGroup.style.display = 'block';
                if (notesGroup) notesGroup.style.display = 'block';
            } else {
                addressGroup.style.display = 'none';
            }
        });
    }
    
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitCartForm();
        });
    }
}

function openProductModal(product, prefillData = null) {
    const modal = document.getElementById('productModal');
    if (!modal) return;
    
    App.currentProduct = product;
    
    document.getElementById('modalProductId').value = product.id;
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductPrice').textContent = formatPrice(product.price) + ' / ' + product.unit;
    
    const quantity = prefillData ? prefillData.quantity : 1;
    const distance = prefillData ? prefillData.distance : 10;
    const address = prefillData ? prefillData.address : '';
    const notes = prefillData ? prefillData.notes : '';
    
    document.getElementById('modalQuantity').value = quantity;
    document.getElementById('deliveryDistance').value = distance;
    document.getElementById('deliveryAddress').value = address;
    document.getElementById('notes').value = notes;
    
    const addressGroup = document.getElementById('addressGroup');
    const notesGroup = document.getElementById('notesGroup');
    if (parseInt(distance) > 0) {
        addressGroup.style.display = 'block';
        if (notesGroup) notesGroup.style.display = 'block';
    } else {
        addressGroup.style.display = 'none';
    }
    
    updateModalTotal();
    
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
}
function updateModalTotal() {
    const quantity = parseInt(document.getElementById('modalQuantity').value) || 1;
    const deliveryDistance = parseInt(document.getElementById('deliveryDistance').value) || 0;
    
    if (!App.currentProduct) return;
    
    const subtotal = App.currentProduct.price * quantity;
    const deliveryCost = calculateDeliveryCost(deliveryDistance);
    const total = subtotal + deliveryCost;
    
    document.getElementById('modalSubtotal').textContent = formatPrice(subtotal);
    document.getElementById('modalDeliveryCost').textContent = formatPrice(deliveryCost);
    document.getElementById('modalTotal').textContent = formatPrice(total);
}
function calculateDeliveryCost(distance) {
    if (distance <= 0) return 0;
    const cost = distance * App.deliveryPricePerKm;
    return Math.max(cost, App.minDeliveryCost);
}
function submitCartForm() {
    const productId = document.getElementById('modalProductId').value;
    const quantity = parseInt(document.getElementById('modalQuantity').value) || 1;
    const deliveryDistance = parseInt(document.getElementById('deliveryDistance').value) || 0;
    const deliveryAddress = document.getElementById('deliveryAddress').value;
    const notes = document.getElementById('notes').value;
    const action = document.getElementById('modalAction').value;
    
    const formData = new FormData();
    formData.append('action', action);
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    formData.append('delivery_distance', deliveryDistance);
    formData.append('delivery_address', deliveryAddress);
    formData.append('notes', notes);
    
    fetch('handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const modal = document.getElementById('productModal');
            modal.classList.remove('show');
            document.body.style.overflow = '';
            
            loadCartFromSession();
            updateCartCount();
            
            showAlert('success', 'Успешно!', data.message);
            
            if (document.querySelector('.cart-page')) {
                setTimeout(() => location.reload(), 500);
            }
        } else {
            showAlert('error', 'Ошибка', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Ошибка', 'Произошла ошибка при отправке запроса');
    });
}
function initAddToCartButtons() {
    document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            const productData = this.dataset.product;
            
            if (productData) {
                try {
                    const product = JSON.parse(productData);
                    openProductModal(product);
                } catch (e) {
                    console.error('Error parsing product data:', e);
                }
            } else if (productId) {
                fetchProductById(productId).then(product => {
                    if (product) {
                        openProductModal(product);
                    }
                });
            }
        });
    });
}
async function fetchProductById(productId) {
    try {
        const response = await fetch(`handler.php?action=get_product&id=${productId}`);
        const data = await response.json();
        return data.product;
    } catch (error) {
        console.error('Error fetching product:', error);
        return null;
    }
}
function loadCartFromSession() {
    fetch('handler.php?action=get_cart')
    .then(response => response.json())
    .then(data => {
        App.cart = data.cart || [];
        updateCartCount();
    })
    .catch(error => {
        console.error('Error loading cart:', error);
    });
}
function updateCartCount() {
    const cartCount = document.getElementById('cartCount');
    const cartBtn = document.getElementById('cartBtn');
    if (cartCount) {
        const uniqueItems = App.cart.length;
        cartCount.textContent = uniqueItems;
        cartCount.classList.toggle('empty', uniqueItems === 0);
        if (cartBtn) {
            cartBtn.setAttribute('aria-label', uniqueItems > 0 ? `Корзина, товаров: ${uniqueItems}` : 'Корзина');
        }
    }
}
function initCartEditButtons() {
    document.querySelectorAll('.cart-edit-btn').forEach(btn => {
        btn.replaceWith(btn.cloneNode(true));
    });
    document.querySelectorAll('.cart-edit-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productId = this.dataset.productId;
            const productData = this.dataset.product;
            const currentQty = this.dataset.currentQty;
            const currentDistance = this.dataset.currentDistance;
            const currentAddress = this.dataset.currentAddress;
            const currentNotes = this.dataset.currentNotes;
            
            let product = null;
            
            if (productData && productData !== '{}') {
                try {
                    product = JSON.parse(productData);
                } catch (e) {
                    console.error('Error parsing product data:', e);
                }
            }
            
            if (!product && productId) {
                fetchProductById(productId).then(p => {
                    if (p) {
                        openProductModal(p, {
                            quantity: currentQty,
                            distance: currentDistance,
                            address: currentAddress,
                            notes: currentNotes
                        });
                    }
                });
            } else if (product) {
                openProductModal(product, {
                    quantity: currentQty,
                    distance: currentDistance,
                    address: currentAddress,
                    notes: currentNotes
                });
            }
        });
    });
}

function initCalculator() {
    const form = document.getElementById('calculatorForm');
    const materialSelect = document.getElementById('calcMaterial');
    const volumeInput = document.getElementById('calcVolume');
    const distanceInput = document.getElementById('calcDistance');
    
    if (!form) return;
    if (materialSelect && materialSelect.options.length <= 1) {
        loadMaterialsForCalculator();
    }
    if (materialSelect) {
        materialSelect.addEventListener('change', function() {
            calculateTotal(false);
        });
    }
    if (volumeInput) {
        volumeInput.addEventListener('input', function() {
            calculateTotal(false);
        });
    }
    if (distanceInput) {
        distanceInput.addEventListener('input', function() {
            calculateTotal(false);
        });
    }

    calculateTotal(false);
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        addToCartFromCalculator();
    });
}
function loadMaterialsForCalculator() {
    const select = document.getElementById('calcMaterial');
    if (!select) return;
    
    fetch('handler.php?action=get_materials')
    .then(response => response.json())
    .then(data => {
        App.products = data.materials || [];
        select.innerHTML = '<option value="">Выберите материал</option>';
        App.products.forEach(product => {
            const option = document.createElement('option');
            option.value = product.id;
            option.textContent = product.name + ' - ' + formatPrice(product.price) + '/' + product.unit;
            option.dataset.price = product.price;
            option.dataset.name = product.name;
            select.appendChild(option);
        });
    })
    .catch(error => {
        console.error('Error loading materials:', error);
    });
}
function calculateTotal(submitOrder = false) {
    const materialSelect = document.getElementById('calcMaterial');
    const volumeInput = document.getElementById('calcVolume');
    const distanceInput = document.getElementById('calcDistance');
    
    if (!materialSelect || !volumeInput || !distanceInput) return;
    
    const materialId = materialSelect.value;
    const volume = parseFloat(volumeInput.value) || 0;
    const distance = parseFloat(distanceInput.value) || 0;
    
    const selectedOption = materialSelect.options[materialSelect.selectedIndex];
    const price = selectedOption && selectedOption.dataset.price ? parseFloat(selectedOption.dataset.price) : 0;
    const materialName = selectedOption && selectedOption.dataset.name ? selectedOption.dataset.name : '';
    
    const materialCost = price * volume;
    const deliveryCost = calculateDeliveryCost(distance);
    const total = materialCost + deliveryCost;
    
    const resultMaterial = document.getElementById('resultMaterial');
    const resultVolume = document.getElementById('resultVolume');
    const resultMaterialCost = document.getElementById('resultMaterialCost');
    const resultDelivery = document.getElementById('resultDelivery');
    const resultTotal = document.getElementById('resultTotal');
    
    if (resultMaterial) resultMaterial.textContent = materialName || '-';
    if (resultVolume) resultVolume.textContent = volume + ' т';
    if (resultMaterialCost) resultMaterialCost.textContent = formatPrice(materialCost);
    if (resultDelivery) resultDelivery.textContent = formatPrice(deliveryCost);
    if (resultTotal) resultTotal.textContent = formatPrice(total);
}
function addToCartFromCalculator() {
    const materialSelect = document.getElementById('calcMaterial');
    const volumeInput = document.getElementById('calcVolume');
    const distanceInput = document.getElementById('calcDistance');
    const addressInput = document.getElementById('calcAddress');
    const notesInput = document.getElementById('calcNotes');
    
    const materialId = parseInt(materialSelect.value) || 0;
    const volume = parseFloat(volumeInput.value) || 0;
    const distance = parseFloat(distanceInput.value) || 0;
    
    if (!materialId || volume <= 0) {
        showAlert('error', 'Ошибка', 'Выберите материал и укажите объем');
        return;
    }
    
    const selectedOption = materialSelect.options[materialSelect.selectedIndex];
    const price = parseFloat(selectedOption.dataset.price) || 0;
    const materialName = selectedOption.dataset.name || '';
    const address = addressInput ? addressInput.value : '';
    const notes = notesInput ? notesInput.value : '';
    
    const formData = new FormData();
    formData.append('action', 'add_to_cart');
    formData.append('product_id', materialId);
    formData.append('quantity', volume);
    formData.append('delivery_distance', distance);
    formData.append('delivery_address', address);
    formData.append('notes', notes);
    
    fetch('handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            loadCartFromSession();
            updateCartCount();
            showAlert('success', 'Успешно!', 'Товар добавлен в корзину');
        } else {
            showAlert('error', 'Ошибка', data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Ошибка', 'Произошла ошибка при добавлении в корзину');
    });
}
function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU').format(price) + ' ₽';
}
function showAlert(type, title, message) {
    const modal = document.getElementById('alertModal');
    const icon = document.getElementById('alertIcon');
    const titleEl = document.getElementById('alertTitle');
    const messageEl = document.getElementById('alertMessage');
    const btn = document.getElementById('alertBtn');
    const overlay = document.getElementById('alertModalOverlay');
    
    if (!modal) return;
    
    if (type === 'success') {
        icon.textContent = '✓';
        icon.style.color = 'var(--success)';
    } else if (type === 'error') {
        icon.textContent = '✕';
        icon.style.color = 'var(--danger)';
    }
    
    titleEl.textContent = title;
    messageEl.textContent = message;
    
    modal.classList.add('show');
    
    btn.onclick = function() {
        modal.classList.remove('show');
    };
    
    if (overlay) {
        overlay.onclick = function() {
            modal.classList.remove('show');
        };
    }
}
window.openModal = function(product) {
    openProductModal(product);
};
window.addToCart = function(productId) {
    fetchProductById(productId).then(product => {
        if (product) {
            openProductModal(product);
        }
    });
};
window.refreshCart = function() {
    loadCartFromSession();
};
