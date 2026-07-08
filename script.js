// Order Management
let orders = [];

// Get product name from card
function getProductName(button) {
  const card = button.closest('.card');
  const productId = card.getAttribute('data-product-id');
  const productName = card.querySelector('h3').textContent;
  const priceText = card.querySelector('p').textContent;
  // Extract price value (handle both Rp and $)
  let price = 0;
  if (priceText.includes('Rp')) {
    price = parseInt(priceText.replace(/Rp\s*/g, '').replace(/\./g, '').split(' ')[0]);
  } else {
    price = parseFloat(priceText.replace('$', '').split(' ')[0]);
  }
  return { productId, productName, price };
}

// Quantity Control Script
document.addEventListener('DOMContentLoaded', function() {
  // Handle plus button
  const plusBtns = document.querySelectorAll('.plus-btn');
  plusBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      const qtyInput = this.closest('.quantity-control').querySelector('.qty-input');
      const currentQty = parseInt(qtyInput.value);
      qtyInput.value = currentQty + 1;

      // Add to order if quantity >= 1
      if (currentQty + 1 >= 1) {
        const product = getProductName(this);
        addToOrder(product.productId, product.productName, product.price, currentQty + 1);
      }
    });
  });

  // Handle minus button
  const minusBtns = document.querySelectorAll('.minus-btn');
  minusBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      const qtyInput = this.closest('.quantity-control').querySelector('.qty-input');
      if (parseInt(qtyInput.value) > 1) {
        const newQty = parseInt(qtyInput.value) - 1;
        qtyInput.value = newQty;
        
        // Update order
        const product = getProductName(this);
        addToOrder(product.productId, product.productName, product.price, newQty);
      }
    });
  });

  // Handle direct input
  const qtyInputs = document.querySelectorAll('.qty-input');
  qtyInputs.forEach(input => {
    input.addEventListener('change', function() {
      if (parseInt(this.value) < 0 || isNaN(this.value)) {
        this.value = 0;
      } else {
        const product = getProductName(this);
        const qty = parseInt(this.value);
        addToOrder(product.productId, product.productName, product.price, qty);
      }
    });
  });

  // Handle delete/reset button
  const deleteBtns = document.querySelectorAll('.delete-btn');
  deleteBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      // Reset quantity to 0
      const qtyInput = this.closest('.card-body').querySelector('.qty-input');
      if (qtyInput) {
        qtyInput.value = 0;
        const product = getProductName(this);
        removeFromOrder(product.productId);
        updateCartDisplay();
      }
    });
  });

  // Cart modal functionality
  const floatingCart = document.getElementById('floatingCart');
  const orderModal = document.getElementById('orderModal');
  const closeModal = document.getElementById('closeModal');

  floatingCart.addEventListener('click', function() {
    orderModal.classList.add('show');
  });

  closeModal.addEventListener('click', function() {
    orderModal.classList.remove('show');
  });

  orderModal.addEventListener('click', function(e) {
    if (e.target === orderModal) {
      orderModal.classList.remove('show');
    }
  });

  // Checkout button: send orders to server to generate PDF
  const checkoutBtn = document.getElementById('checkoutBtn');
  checkoutBtn.addEventListener('click', function() {
    if (orders.length === 0) {
      alert('Belum ada pesanan.');
      return;
    }

    // Get username from DOM
    const usernameElem = document.getElementById('usernameDisplay');
    const customerName = usernameElem ? usernameElem.textContent.trim() : '';

    // Prepare payload
    const payload = {
      name: customerName,
      orders: orders
    };

    // Create a form to POST data and open PDF in new tab
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'generate_pdf.php';
    form.target = '_blank';

    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'data';
    input.value = JSON.stringify(payload);
    form.appendChild(input);

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
  });

  updateCartDisplay();

  // Show/hide floating cart based on scroll position
  const floatingCartDiv = document.getElementById('floatingCart');
  const menuSection = document.getElementById('menu');
  const productSection = document.getElementById('product');

  window.addEventListener('scroll', function() {
    const menuRect = menuSection.getBoundingClientRect();
    const productRect = productSection.getBoundingClientRect();
    
    // Show cart if either menu or product section is visible in viewport
    const isMenuVisible = menuRect.bottom > 0 && menuRect.top < window.innerHeight;
    const isProductVisible = productRect.bottom > 0 && productRect.top < window.innerHeight;
    
    if (isMenuVisible || isProductVisible) {
      floatingCartDiv.style.display = 'block';
    } else {
      floatingCartDiv.style.display = 'none';
    }
  });
});

// Add or update order
function addToOrder(productId, productName, price, quantity) {
  const existingOrder = orders.find(order => order.productId === productId);
  
  if (existingOrder) {
    if (quantity >= 1) {
      existingOrder.quantity = quantity;
    } else {
      removeFromOrder(productId);
      return;
    }
  } else {
    if (quantity >= 1) {
      orders.push({
        productId,
        productName,
        price,
        quantity
      });
    }
  }
  
  updateCartDisplay();
}

// Remove from order
function removeFromOrder(productId) {
  orders = orders.filter(order => order.productId !== productId);
  updateCartDisplay();
}

// Update cart display
function updateCartDisplay() {
  const cartCount = document.getElementById('cartCount');
  const orderList = document.getElementById('orderList');
  
  // Update count
  const totalItems = orders.reduce((sum, order) => sum + order.quantity, 0);
  cartCount.textContent = totalItems;

  // Update order list
  if (orders.length === 0) {
    orderList.innerHTML = '<p class="empty-order">Belum ada pesanan</p>';
    return;
  }

  let html = '<div class="orders-container">';
  let grandTotal = 0;

  orders.forEach((order, index) => {
    // Ensure price is a number
    let priceNum = 0;
    if (typeof order.price === 'string') {
      if (order.price.includes('Rp')) {
        priceNum = parseInt(order.price.replace(/Rp\s*/g, '').replace(/\./g, ''));
      } else {
        priceNum = parseFloat(order.price.replace('$', ''));
      }
    } else {
      priceNum = Number(order.price);
    }
    
    // Validate priceNum
    if (isNaN(priceNum)) {
      priceNum = 0;
    }
    
    const itemTotal = priceNum * order.quantity;
    grandTotal += itemTotal;

    // Format display based on currency type
    let displayPrice = order.price;
    let displayTotal = `Rp${Math.round(itemTotal).toLocaleString('id-ID')}`;

    html += `
      <div class="order-item">
        <div class="order-item-info">
          <h4>${order.productName}</h4>
          <p>Harga: ${displayPrice}</p>
          <p>Jumlah: <strong>${order.quantity}</strong></p>
          <p>Subtotal: <strong>${displayTotal}</strong></p>
        </div>
        <button class="remove-order-btn" onclick="removeFromOrder('${order.productId}'); updateCartDisplay();">Hapus</button>
      </div>
    `;
  });

  html += `
    <div class="order-total">
      <h3>Total: <strong>Rp${Math.round(grandTotal).toLocaleString('id-ID')}</strong></h3>
    </div>
    </div>
  `;

  orderList.innerHTML = html;
}

// Dark Mode / Light Mode Toggle
document.addEventListener('DOMContentLoaded', function() {
  // Check if dark mode preference exists in localStorage
  const isDarkMode = localStorage.getItem('darkMode') === 'true';
  const body = document.body;
  
  // Apply saved preference on page load
  if (isDarkMode) {
    body.classList.add('dark-mode');
  }
  
  // Create and add toggle button to navbar
  const navbar = document.getElementById('navbar');
  if (navbar) {
    // Find the collapse div to add button before it
    const navbarContent = navbar.querySelector('.navbar-collapse');
    
    const toggleBtn = document.createElement('button');
    toggleBtn.className = 'theme-toggle-btn';
    toggleBtn.type = 'button';
    toggleBtn.innerHTML = isDarkMode ? '☀️' : '🌙';
    toggleBtn.style.marginRight = '20px';
    toggleBtn.title = isDarkMode ? 'Light Mode' : 'Dark Mode';
    
    // Insert button before the collapse content
    navbar.insertBefore(toggleBtn, navbarContent);
    
    // Toggle dark mode on button click
    toggleBtn.addEventListener('click', function(e) {
      e.preventDefault();
      body.classList.toggle('dark-mode');
      
      // Update localStorage
      const isNowDark = body.classList.contains('dark-mode');
      localStorage.setItem('darkMode', isNowDark);
      
      // Update button icon and title
      toggleBtn.innerHTML = isNowDark ? '☀️' : '🌙';
      toggleBtn.title = isNowDark ? 'Light Mode' : 'Dark Mode';
    });
  }
});

