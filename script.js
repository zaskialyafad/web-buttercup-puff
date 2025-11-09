
let cart = [];

// format rupiah
function formatRupiah(angka) {
  return 'Rp ' + new Intl.NumberFormat('id-ID').format(angka);
}

// Filter kategori produk
function filterKategori(kategori) {
  const buttons = document.querySelectorAll('.btn-filter');
  const clickedButton = event.currentTarget; 
  
  buttons.forEach(btn => btn.classList.remove('active'));
  if (clickedButton) {
      clickedButton.classList.add('active'); 
  }
  const products = document.querySelectorAll('.product-item');
  
  products.forEach(product => {
    const productKategori = product.dataset.category; 
    
    if (kategori === 'all') {
      product.style.display = 'block';
    } else {
      if (productKategori === kategori) {
        product.style.display = 'block';
      } else {
        product.style.display = 'none';
      }
    }
  });
}

// Tambah produk ke keranjang
function addToCart(product) {
  const existingProduct = cart.find(item => item.id === product.id);
  
  if (existingProduct) {
    Swal.fire({
      icon: 'error',
      title: 'Produk Sudah Ada!',
      text: 'Produk yang kamu pilih sudah ada dalam keranjang!',
      confirmButtonText: 'OK',
      confirmButtonColor: '#591427'
    });
  } else {
    cart.push({
      id: product.id,
      nama: product.nama,
      harga: product.harga,
      image: product.image,
      quantity: 1
    });
    
    updateCart();
    
    Swal.fire({
      icon: 'success',
      title: 'Berhasil!',
      text: product.nama + ' ditambahkan ke keranjang',
      confirmButtonText: 'OK',
      confirmButtonColor: '#591427',
      timer: 1500,
      timerProgressBar: true
    });
  }
}

// Remove product dari keranajang
function removeFromCart(productId) {
  Swal.fire({
    icon: 'warning',
    title: 'Apakah kamu yakin?',
    text: 'Apakah kamu yakin akan menghapus produk ini?',
    showCancelButton: true,
    confirmButtonText: 'Hapus',
    cancelButtonText: 'Batal',
    denyButtonText: 'Jangan Hapus',
    showDenyButton: true,
    confirmButtonColor: '#591427',
    cancelButtonColor: '#aaa',
    reverseButtons: true
  }).then((result) => {
    if (result.isConfirmed) {
      cart = cart.filter(item => item.id !== productId);

      updateCart();
      
      Swal.fire({
        icon: 'success',
        title: 'Terhapus!',
        text: 'Produk berhasil dihapus dari keranjang',
        confirmButtonText: 'OK',
        confirmButtonColor: '#591427',
        timer: 1500,
        timerProgressBar: true
      });
    } else if (result.isDenied) {
        Swal.fire('Penghapusan dibatalkan', '', 'info');
    }
  });
}

// Update cart display
function updateCart() {
  document.getElementById('cartCount').textContent = cart.length;
  
  const cartBody = document.getElementById('cartBody');
  const cartFooter = document.getElementById('cartFooter');
  
  if (cart.length === 0) {
    cartBody.innerHTML = `
      <div class="empty-cart">
        <i  class="bi  bi-cart3"></i>      
        <p class="mb-0">Keranjang masih kosong</p>
        <small class="text-muted">Yuk pilih produk favoritmu! </small>
      </div>
    `;
    cartFooter.style.display = 'none';
  } else {
    cartBody.innerHTML = '';
    let total = 0;
    cart.forEach(item => {
      total += item.harga * item.quantity;
      
      const cartItemDiv = document.createElement('div');
      cartItemDiv.className = 'cart-item d-flex justify-content-between align-items-center';
      cartItemDiv.innerHTML = `
        <div>
          <h6 class="mb-1">${item.nama}</h6>
          <p class="price mb-0">${formatRupiah(item.harga)}</p>
        </div>
        <button class="btn btn-remove" onclick="removeFromCart(${item.id})">
          <i class="bi bi-trash"></i>
        </button>
      `;
      
      cartBody.appendChild(cartItemDiv);
    });
    
    document.getElementById('totalItems').textContent = cart.length;
    document.getElementById('cartTotal').textContent = formatRupiah(total);
    cartFooter.style.display = 'block';
  }
}

function toggleCart() {
  const cartElement = document.getElementById('floatingCart');
  cartElement.classList.toggle('show');
}

// Close cart
document.addEventListener('click', function(event) {
  const cartEl = document.getElementById('floatingCart');
  const cartButton = document.querySelector('[onclick="toggleCart()"]');
  
  if (cartEl && cartEl.classList.contains('show') && 
      !cartEl.contains(event.target) && 
      event.target !== cartButton && 
      !cartButton.contains(event.target)) {
    cartEl.classList.remove('show');
  }
});

