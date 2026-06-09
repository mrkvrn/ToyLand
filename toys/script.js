
const userId = document.body.dataset.userId || null;
const cartKey = userId ? 'cart_user_' + userId : 'cart_guest';

let cart = [];

const saveCartToLocalStorage = () => {
    localStorage.setItem(cartKey, JSON.stringify(cart));
};

const loadCartFromLocalStorage = () => {
    const savedCart = localStorage.getItem(cartKey);
    if (savedCart) {
        cart = JSON.parse(savedCart);
        renderCart();
    }
};

const renderCart = () => {
    const cartItems = document.getElementById('cartItems');
    const totalPrice = document.getElementById('totalPrice');

    if (!cartItems || !totalPrice) return;

    cartItems.innerHTML = '';

    if (cart.length === 0) {
        cartItems.innerHTML = '<li>Корзина пуста</li>';
        totalPrice.textContent = 'Итого: 0 ₽';
        return;
    }

    cart.forEach((item, index) => {
        const li = document.createElement('li');
        li.innerHTML = item.name + ' - ' + item.price + ' ₽ <button class="remove-from-cart" data-index="' + index + '">Удалить</button>';
        cartItems.appendChild(li);
    });

    const total = calculateTotal();
    totalPrice.textContent = 'Итого: ' + total + ' ₽';

    document.querySelectorAll('.remove-from-cart').forEach(btn => {
        btn.addEventListener('click', function() {
            removeFromCart(this.dataset.index);
        });
    });
};

const calculateTotal = () => {
    return cart.reduce((total, item) => total + item.price, 0);
};

const removeFromCart = (index) => {
    cart.splice(index, 1);
    saveCartToLocalStorage();
    renderCart();
};

const addToCart = (productName, productPrice) => {
    cart.push({
        name: productName,
        price: productPrice
    });
    saveCartToLocalStorage();
    renderCart();
};

const clearCart = () => {
    cart = [];
    saveCartToLocalStorage();
    renderCart();
};

const payCart = () => {
    if (cart.length === 0) {
        alert('Корзина пуста!');
        return;
    }

    const order = {
        id: Date.now(),
        date: new Date().toLocaleString('ru-RU'),
        items: [...cart],
        total: calculateTotal()
    };

    const ordersKey = userId ? 'orders_user_' + userId : 'orders_guest';

    const existingOrders = JSON.parse(localStorage.getItem(ordersKey) || '[]');
    existingOrders.push(order);
    localStorage.setItem(ordersKey, JSON.stringify(existingOrders));

    alert('Заказ №' + order.id + ' оплачен!');
    clearCart();
};

const handleAddToCart = (button) => {
    const productCard = button.closest('.product-card');
    let productName;
    let productPrice;

    if (productCard.dataset.name && productCard.dataset.price) {
        productName = productCard.dataset.name;
        productPrice = Number(productCard.dataset.price);
    } else {
        const nameElement = productCard.querySelector('h3');
        const priceElement = productCard.querySelector('p');

        productName = nameElement ? nameElement.textContent : 'Товар';
        const priceText = priceElement ? priceElement.textContent : '0 ₽';
        productPrice = Number(priceText.replace('Цена: ', '').replace(' ₽', ''));
    }

    addToCart(productName, productPrice);
};

const filterProducts = () => {
    const selectedCategory = document.getElementById('categoryFilter').value;
    const products = document.querySelectorAll('.product-card');

    products.forEach(product => {
        const productCategory = product.dataset.category;
        if (selectedCategory === 'all' || productCategory === selectedCategory) {
            product.style.display = 'inline-block';
        } else {
            product.style.display = 'none';
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    const filterSelect = document.getElementById('categoryFilter');
    if (filterSelect) {
        filterSelect.addEventListener('change', filterProducts);
    }

    const addButtons = document.querySelectorAll('.add-to-cart');
    addButtons.forEach(button => {
        button.addEventListener('click', () => handleAddToCart(button));
    });

    const clearCartButton = document.getElementById('clearCart');
    if (clearCartButton) {
        clearCartButton.addEventListener('click', clearCart);
    }

    const payButton = document.getElementById('payButton');
    
    if (payButton) {
        payButton.addEventListener('click', payCart);
    }

    loadCartFromLocalStorage();
    renderCart();
});