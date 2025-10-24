// --- Theme Toggle ---
function setTheme(theme){
  if(theme === 'dark') document.documentElement.setAttribute('data-theme','dark');
  else document.documentElement.removeAttribute('data-theme');
  localStorage.setItem('sportghar-theme', theme);
  document.querySelectorAll('#theme-toggle').forEach(btn => {
    btn.textContent = theme === 'dark' ? '☀️' : '🌙';
  });
}

document.querySelectorAll('#theme-toggle').forEach(btn=>{
  btn.addEventListener('click', ()=>{
    const current = localStorage.getItem('sportghar-theme') === 'dark' ? 'dark' : 'light';
    setTheme(current === 'dark' ? 'light' : 'dark');
  });
});

document.addEventListener('DOMContentLoaded', ()=>{
  const saved = localStorage.getItem('sportghar-theme') || 'light';
  setTheme(saved);
});

// --- Cart Functions ---
function addToCart(name, price){
  let cart = JSON.parse(localStorage.getItem('sportghar-cart') || '[]');
  const exist = cart.find(item=>item.name===name);
  if(exist) exist.qty +=1;
  else cart.push({name, price, qty:1});
  localStorage.setItem('sportghar-cart', JSON.stringify(cart));
  alert(`${name} added to cart`);
}

function renderCart(){
  const container = document.getElementById('cart-container');
  if(!container) return;
  const cart = JSON.parse(localStorage.getItem('sportghar-cart')||'[]');
  if(cart.length===0){
    container.innerHTML='<p>Your cart is empty.</p>';
    return;
  }
  let html=`<table class="cart-table"><thead><tr><th>Item</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead><tbody>`;
  let total=0;
  cart.forEach(item=>{
    const subtotal = item.price*item.qty;
    total+=subtotal;
    html+=`<tr><td>${item.name}</td><td>₹${item.price}</td><td>${item.qty}</td><td>₹${subtotal}</td></tr>`;
  });
  html+=`</tbody></table><p style="text-align:right;font-weight:bold;margin-top:10px">Total: ₹${total}</p>`;
  container.innerHTML=html;
}

function clearCart(){
  if(confirm('Clear all items?')){
    localStorage.removeItem('sportghar-cart');
    renderCart();
  }
}

function checkout(){
  const cart = JSON.parse(localStorage.getItem('sportghar-cart')||'[]');
  if(cart.length===0) return alert('Cart empty');
  alert('Order placed successfully!');
  localStorage.removeItem('sportghar-cart');
  renderCart();
}

// --- Form Validation ---
function validateLogin(){
  const u=document.getElementById('username').value.trim();
  const p=document.getElementById('password').value.trim();
  if(!u||!p){ alert('Enter username and password'); return false; }
  return true;
}

function validateRegister(){
  const u=document.getElementById('r_username').value.trim();
  const e=document.getElementById('r_email').value.trim();
  const p=document.getElementById('r_password').value.trim();
  if(!u||!e||!p){ alert('All fields are required'); return false; }
  return true;
}

// --- Filter Products ---
function filterCategory(){
  const val=document.getElementById('category').value;
  document.querySelectorAll('.product-card').forEach(card=>{
    if(!val || card.dataset.category===val) card.style.display='block';
    else card.style.display='none';
  });
}

document.addEventListener('DOMContentLoaded', renderCart);
