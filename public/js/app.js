let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
let cart_items_count = document.getElementById('cart_item_count');
let navbar = document.getElementById('navbar');
let logged_user = [];

document.addEventListener("DOMContentLoaded", function () {
    //save user session data
    const sessioninfo = document.querySelector('textarea#session-info');
    localStorage.setItem('user_session', sessioninfo ? sessioninfo.innerHTML : null);

    logged_user = JSON.parse( localStorage.getItem('user_session') );
    if (logged_user == null){
        return;
    }

    let rawCart = localStorage.getItem('cartItems');

    // If cartItems doesn't exist or is invalid JSON, reset it
    if (!rawCart || rawCart.trim() === "") {
        localStorage.setItem('cartItems', JSON.stringify([]));
        rawCart = "[]";
    }

    let cartItems;
    try {
        cartItems = JSON.parse(rawCart);
    } catch (e) {
        // If parsing fails, reset and avoid breaking the script
        localStorage.setItem('cartItems', JSON.stringify([]));
        cartItems = [];
    }

    console.log(cartItems);
    populateCart();
});

function show_user_popup() {
    console.log('show_user_popup called');
    const userPopup = document.getElementById('user_popup');
    const isHidden = userPopup.classList.contains('hidden');

    if (isHidden) {
        userPopup.classList.remove('hidden');
        userPopup.classList.add('block');
    } else {
        userPopup.classList.remove('block');
        userPopup.classList.add('hidden');
    }
}

function addToCart(itemID) {

    if (logged_user == null){
        alert('Please login to place your orders and more..')
        return;
    }

    // Check if item already exists in the cart
    let existingItem = cartItems.find(item => item.id === itemID.id);

    if (existingItem) {
        // Increment amount if it exists
        existingItem.amount += 1;
        alert("Item quantity increased.");
    } else {
        // Add new item
        cartItems.push({ id: itemID.id, name: itemID.name, price: itemID.price, amount: 1 });
        alert("Item added to cart!");
    }

    // Save updated cart to localStorage
    localStorage.setItem('cartItems', JSON.stringify(cartItems));

    const totalItems = cartItems.reduce((sum, item) => sum + item.amount, 0);
    cart_items_count.textContent = totalItems;
    populateCart();
}

function clearCart() {
    if (confirm("Are you sure you want to proceed?")) {
        cartItems = [];
        localStorage.cartItems = "[]";
        populateCart();
        populateTable();
        alert("Cleared!");
    } else {

    }
}

function populateCart() {
    let cartContainer = document.getElementById('cart');

    // Clear the cart container
    cartContainer.innerHTML = '';
    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];


    if (cartItems && cartItems.length > 0) {
        let cart_total = document.getElementById('cart_total');
        cart_total.innerHTML = 0+"LKR";

        // Update total items count
        const totalItems = cartItems.reduce((sum, item) => sum + item.amount, 0);
        cart_items_count.textContent = totalItems;
        total = 0;
        // Loop through each item
        cartItems.forEach(function(item) {
            
            let cartItem = document.createElement('div');
            cartItem.classList.add('flex', 'justify-between', 'border-b-2', 'p-2');
            total += item.price * item.amount;
            cartItem.innerHTML = `
                <button class="w-5 h-5" onclick="remove_item(${item.id})">
                    <svg viewBox="0 -0.5 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="si-glyph si-glyph-button-remove" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>972</title> <defs> </defs> <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g fill="#434343"> <path d="M8.021,0.114 C3.627,0.114 0.052,3.668 0.052,8.036 C0.052,12.404 3.627,15.958 8.021,15.958 C12.416,15.958 15.99,12.404 15.99,8.036 C15.99,3.668 12.415,0.114 8.021,0.114 L8.021,0.114 Z M8.013,14.07 C4.684,14.07 1.973,11.346 1.973,7.999 C1.973,4.652 4.684,1.928 8.013,1.928 C11.342,1.928 14.052,4.653 14.052,7.999 C14.052,11.347 11.342,14.07 8.013,14.07 L8.013,14.07 Z" class="si-glyph-fill"> </path> <path d="M4.813,8.982 C4.548,8.982 4.031,8.684 4.031,7.996 C4.031,7.342 4.469,7.037 4.763,7.037 L11.216,7.035 C11.481,7.035 11.999,7.334 11.999,8.022 C11.999,8.675 11.561,8.98 11.267,8.98 L4.813,8.982 L4.813,8.982 Z" class="si-glyph-fill"> </path> </g> </g> </g></svg>
                </button>
                <div>${item.name}</div>
                <div> ${item.price} x ${item.amount}</div>
                <div>${(item.price * item.amount).toFixed(2)}LKR</div>
            `;
            cart_total.innerHTML = (total).toFixed(2)+"LKR";
            cartContainer.appendChild(cartItem);
        });

    } else {
        // If the cart is empty
        let emptyMessage = document.createElement('div');
        emptyMessage.classList.add('w-full', 'h-[100px]', 'flex', 'justify-center', 'items-center');
        emptyMessage.textContent = 'Your cart is empty.';
        cartContainer.appendChild(emptyMessage);
        cart_items_count.textContent = '0';
        cart_total.innerHTML = "";
    }
}

function populateTable() {
    let cartContainer = document.getElementById('proceed_table');
    cartContainer.innerHTML = ''; // Clear existing rows

    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];

    const cart_total_el = document.getElementById('total_proceed');
    const cart_qty_el = document.getElementById('total_qty_proceed');
    const cart_items_count = document.getElementById('cart_items_count'); // make sure this element exists

    if (cartItems.length > 0) {
        let total = 0;
        let totalQty = 0;

        cartItems.forEach(function(item) {
            const row = document.createElement('tr');
            const amount = item.price * item.amount;
            total += amount;
            totalQty += item.amount;

            row.innerHTML = `
                <td class="border p-5">${item.name}</td>
                <td class="border p-5">${item.price}</td>
                <td class="border p-5">${item.amount}</td>
                <td class="border p-5">${amount.toFixed(2)} LKR</td>
                <td class="border text-center">
                    <button class="w-5 h-5" onclick="remove_item(${item.id})">
                        <svg viewBox="0 -0.5 17 17" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" class="si-glyph si-glyph-button-remove" fill="#000000"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <title>972</title> <defs> </defs> <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd"> <g fill="#434343"> <path d="M8.021,0.114 C3.627,0.114 0.052,3.668 0.052,8.036 C0.052,12.404 3.627,15.958 8.021,15.958 C12.416,15.958 15.99,12.404 15.99,8.036 C15.99,3.668 12.415,0.114 8.021,0.114 L8.021,0.114 Z M8.013,14.07 C4.684,14.07 1.973,11.346 1.973,7.999 C1.973,4.652 4.684,1.928 8.013,1.928 C11.342,1.928 14.052,4.653 14.052,7.999 C14.052,11.347 11.342,14.07 8.013,14.07 L8.013,14.07 Z" class="si-glyph-fill"> </path> <path d="M4.813,8.982 C4.548,8.982 4.031,8.684 4.031,7.996 C4.031,7.342 4.469,7.037 4.763,7.037 L11.216,7.035 C11.481,7.035 11.999,7.334 11.999,8.022 C11.999,8.675 11.561,8.98 11.267,8.98 L4.813,8.982 L4.813,8.982 Z" class="si-glyph-fill"> </path> </g> </g> </g></svg>
                    </button>
                </td>
                `;
            cartContainer.appendChild(row);
        });

        cart_total_el.textContent = total.toFixed(2) + ' LKR';
        cart_qty_el.textContent = totalQty;
        if (cart_items_count) cart_items_count.textContent = totalQty;

    } else {
        const row = document.createElement('tr');
        row.innerHTML = `<td colspan="5" class="p-5 text-center border">Your cart is empty.</td>`;
        cartContainer.appendChild(row);

        cart_total_el.textContent = 0;
        cart_qty_el.textContent = '';
        if (cart_items_count) cart_items_count.textContent = '0';
    }
}

function open_purchase_view(){
    populateTable();
    const purchase_view = document.getElementById("purchase_view");
    purchase_view.classList.remove("hidden");
    purchase_view.classList.add("block");
}

function close_purchase_view(){
    const purchase_view = document.getElementById("purchase_view");
    purchase_view.classList.remove("block");
    purchase_view.classList.add("hidden");
}

function remove_item(itemid) {
    let cartItems = JSON.parse(localStorage.getItem('cartItems')) || [];
    cartItems = cartItems.filter(item => item.id != itemid);
    localStorage.setItem('cartItems', JSON.stringify(cartItems));
    populateCart();
    populateTable();
}

function show_nav(){
    navbar.classList.remove('hidden');
}

navbar.addEventListener('mouseleave', function () {

    if(window.innerWidth < 768){
        navbar.classList.add('hidden');
    }
});

function makePurchaseOrder() {
    if (cartItems.length > 0) {
        fetch('/order/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `cartItems=${encodeURIComponent(localStorage.getItem('cartItems'))}`
        })
        .then(response => response.text())
        .then(text => {
            const data = JSON.parse(text);
            console.log('Parsed:', data);
            window.location.href = `/order-confirmation?id=${data.order.id}`;
        })
        .catch(error => {
            console.error('Fetch or JSON error:', error);
            alert(error);
        });
        
    } else {
        alert('Your cart is empty.');
    }
}
function closeError(){
    const msg = document.getElementById("message");
    msg.classList.add("hidden");
}
