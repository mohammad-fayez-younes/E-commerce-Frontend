function getCart() {
    return JSON.parse(localStorage.getItem('cart')) || [];
}

function saveCart(cart) {
    localStorage.setItem('cart', JSON.stringify(cart));
}

function getTotal() {
    const cart = getCart();
    return cart.reduce((sum, item) => sum + (Number(item.total) || 0), 0);
}

function addToCartWithQty(id, image, name, price) {
    // جلب القيمة من حقل الإدخال باستخدام الـ ID
    const quantity = document.getElementById('qty_' + id).value;
console.log(quantity);
    // التأكد أن الكمية لا تقل عن 1
    const finalQty = parseInt(quantity) > 0 ? parseInt(quantity) : 1;

    // استدعاء وظيفتك الأصلية مع القيمة الجديدة
    addCart(id, image, name, price, finalQty);
}

// --- 2. دوال التحكم (إضافة، تعديل، حذف) ---

function addCart(id, image, name, price, quantity) {
    let cart = getCart();
    id = Number(id);
    price = Number(price);
    quantity = Number(quantity);

    let item = cart.find(p => p.id === id);

    if (item) {
        item.quantity += quantity;
        item.total = item.price * item.quantity;
    } else {
        cart.push({ id, image, name, price, quantity, total: price * quantity });
    }

    saveCart(cart);
    refreshCount();
}

function updateQuantity(id, quantity) {
    let cart = getCart();
    quantity = Number(quantity);
    if (quantity < 1) quantity = 1;

    let item = cart.find(p => p.id === id);
    if (item) {
        item.quantity = quantity;
        item.total = item.price * quantity;
        saveCart(cart);
        // تحديث الواجهات الموجودة فقط
        renderCart();
        renderDetailsCart();
    }
}

function removeFromCart(id) {
    let cart = getCart();
    cart = cart.filter(p => p.id !== id);
    saveCart(cart);
    renderCart();
    renderDetailsCart();
    refreshCount();
}

function clearCart() {
    localStorage.removeItem('cart');
    renderCart();
    renderDetailsCart();
    refreshCount();
}

// --- 3. دوال العرض (Rendering) ---

// عرض السلة في صفحة الـ Cart
function renderCart() {
    const tableBody = document.getElementById('cart-table-body');
    if (!tableBody) return;

    const cart = getCart();
    tableBody.innerHTML = cart.length === 0
        ? '<tr><td colspan="6" class="text-center p-5">Your cart is empty 🍎</td></tr>'
        : '';

    cart.forEach(item => {
        tableBody.innerHTML += `
            <tr class="table-body-row">
                <td class="product-remove"><a href="javascript:void(0)" onclick="removeFromCart(${item.id})"><i class="far fa-window-close"></i></a></td>
                <td class="product-image"><img src="${item.image}" alt="${item.name}" style="width:50px"></td>
                <td class="product-name">${item.name}</td>
                <td class="product-price">$${item.price}</td>
                <td class="product-quantity"><input type="number" value="${item.quantity}" onchange="updateQuantity(${item.id}, this.value)"></td>
                <td class="product-total">$${item.total}</td>
            </tr>`;
    });
    displayTotal();
}

// عرض السلة في صفحة الـ Checkout
function renderDetailsCart() {
    const detailsBody = document.getElementById('order-details-body');
    if (!detailsBody) return;

    const cart = getCart();
    detailsBody.innerHTML = cart.length === 0
        ? '<tr><td colspan="2" class="text-center">No items in cart</td></tr>'
        : '';

    cart.forEach(item => {
        detailsBody.innerHTML += `<tr><td>${item.name}</td><td>$${item.total}</td></tr>`;
    });

    displayDetailsTotal();
    updateHiddenInputs(cart);
}

// --- 4. دوال عرض المبالغ (Totals) ---

function displayTotal() {
    const subtotal = document.getElementById('subtotal');
    const total = document.getElementById('total');
    const amount = getTotal();

    if (subtotal) subtotal.innerText = `$${amount}`;
    if (total) total.innerText = `$${amount + 10}`; // +10 شحن مثلاً
}

function displayDetailsTotal() {
    const amount = getTotal();
    const sub = document.getElementById('subtotal-checkout');
    const tot = document.getElementById('total-checkout');

    if (sub) sub.innerText = `$${amount}`;
    if (tot) tot.innerText = `$${amount + 10}`;
}

// تحديث الحقول المخفية لإرسالها للسيرفر
function updateHiddenInputs(cart) {
    const productsInput = document.getElementById('products');
    if (productsInput) {
        const simplifiedCart = cart.map(i => ({ id: i.id, quantity: i.quantity }));
        productsInput.value = JSON.stringify(simplifiedCart);
    }
}

function refreshCount(){
     const countItem = document.getElementById('count-item');
    countItem.innerText = getCart().length;
}

// تشغيل الدوال عند تحميل أي صفحة تلقائياً
window.addEventListener('load', () => {
    renderCart();
    renderDetailsCart();
    refreshCount();
});
