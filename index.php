<!-- Note: gambar yang dipakai menggunakan link address gambardari pinterest-->
<?php  
$products  =  [
        [
                'id'  =>  1,
                'nama'  =>  'Croissant  Butter',
                'kategori'  =>  'Pastry',
                'harga'  =>  25000,
                'deskripsi'  =>  'Croissant  berlapis  mentega  premium  yang  renyah  di  luar,  lembut  di  dalam',
                'image'  =>  'https://i.pinimg.com/736x/c9/ca/a2/c9caa2b453305e0d0be411684b414b36.jpg'
       ],
       [
                 'id'        => 2,
                'nama'      => 'Pain aux Chocolat',
                'kategori'  => 'Pastry',
                'harga'     => 18000,
                'deskripsi' => 'Pastry croissant berlapis isi cokelat lezat yang dipanggang hingga keemasan.', 
                'image'     => 'https://i.pinimg.com/736x/ba/18/c6/ba18c6554999efb66aa1386b7179a207.jpg'
       ],
       [
               'id'  =>  3,
               'nama'  =>  'Cinnamon  Roll',
               'kategori'  =>  'Roti',
                'harga'  =>  22000,
                'deskripsi'  =>  'Roti  gulung  kayu  manis  dengan  frosting  cream  cheese',
                'image'  =>  'https://i.pinimg.com/1200x/f5/11/fc/f511fc091946c0818d53f37dc58a6180.jpg'
        ],
        [
                'id'  =>  4,
                'nama'  =>  'Tiramisu  Cake',
                'kategori'  =>  'Kue',
                'harga'  =>  45000,
                'deskripsi'  =>  'Kue  tiramisu  klasik  dengan  lapisan  mascarpone  yang  lembut',
                'image'  =>  'https://i.pinimg.com/1200x/f8/9e/2e/f89e2e402c292e66f5196a7c49667925.jpg'
        ],
        [
                'id'  =>  5,
                'nama'  =>  'Sourdough  Bread',
                'kategori'  =>  'Roti',
                'harga'  =>  35000,
                'deskripsi'  =>  'Roti  sourdough  artisan  dengan  tekstur  kenyal  dan  aroma  asam  khas',
                'image'  =>  'https://i.pinimg.com/1200x/70/13/95/7013954bd4538e115e4bfe8878d3d6e1.jpg'
        ],
        [
                'id'  =>  6,
                'nama'  =>  'Strawberry  Tart',
                'kategori'  =>  'Kue',
                'harga'  =>  28000,
                'deskripsi'  =>  'Tart  dengan  custard  vanilla  dan  strawberry  segar',
                'image'  =>  'https://i.pinimg.com/1200x/1e/0f/bb/1e0fbb88f3f054b4d6b30d54c4e8078c.jpg'
        ],
        [
                'id'  =>  7,
                'nama'  =>  'Iced  Latte',
                'kategori'  =>  'Minuman',
                'harga'  =>  20000,
                'deskripsi'  =>  'Espresso  dengan  susu  dingin  yang  creamy',
                'image'  =>  'https://i.pinimg.com/1200x/38/4e/60/384e6075849ba6118d07f523a75814ca.jpg'
        ],
        [
                'id'  =>  8,
                'nama'  =>  'Hot  Chocolate',
                'kategori'  =>  'Minuman',
                'harga'  =>  18000,
                'deskripsi'  =>  'Cokelat  panas  premium  dengan  marshmallow',
                'image'  =>  'https://i.pinimg.com/1200x/c2/0d/01/c20d011d9b744706e8b26a3ed9495b45.jpg'
        ],
        [
                'id'        => 9,
                'nama'      => 'Milktea',
                'kategori'  => 'Minuman',
                'harga'     => 15000,
                'deskripsi' => 'Perpaduan teh hitam dengan susu krim yang menyegarkan.',
                'image'     => 'https://i.pinimg.com/1200x/c8/04/5f/c8045f858d463e88c55d0bfd34bb3966.jpg'
        ],
        [
                'id'        => 10,
                'nama'      => 'Milkshake',
                'kategori'  => 'Minuman',
                'harga'     => 22000,
                'deskripsi' => 'Minuman dingin kental dari es krim dan susu, tersedia rasa cokelat dan vanila.',
                'image'     => 'https://i.pinimg.com/1200x/b9/03/51/b903516a65a6fea7b00c2f61f3886cca.jpg'
        ],
        [
                'id'        => 11,
                'nama'      => 'Cappuccino',
                'kategori'  => 'Minuman',
                'harga'     => 18000,
                'deskripsi' => 'Kopi espresso dengan susu dan busa tebal di atasnya.',
                'image'     => 'https://i.pinimg.com/1200x/30/a3/2e/30a32eb156c0a1c95239a40ea802182b.jpg'
        ],
        [
                'id'        => 12,
                'nama'      => 'Iced Americano',
                'kategori'  => 'Minuman',
                'harga'     => 16000,
                'deskripsi' => 'Kopi espresso yang diencerkan dengan air panas, kuat dan klasik.',
                'image'     => 'https://i.pinimg.com/736x/cb/48/db/cb48db04009801523739569e0f33cfc3.jpg'
        ],
        [
                'id'        => 13,
                'nama'      => 'Strawberry Shortcake',
                'kategori'  => 'Kue',
                'harga'     => 35000,
                'deskripsi' => 'Lapisan kue sponge ringan dengan krim segar dan potongan stroberi.',
                'image'     => 'https://i.pinimg.com/1200x/d8/5d/19/d85d195719b4c0cca08f8024c2410511.jpg'
        ],
        [
                'id'        => 14,
                'nama'      => 'Blueberry Cheesecake',
                'kategori'  => 'Kue',
                'harga'     => 40000,
                'deskripsi' => 'Kue keju lembut dengan *topping* selai *blueberry* asam manis.',
                'image'     => 'https://i.pinimg.com/736x/87/05/75/870575947590e60131caa340e0a66487.jpg'
        ],
        [
                'id'        => 15,
                'nama'      => 'Opera Cake', 
                'kategori'  => 'Kue',
                'harga'     => 45000,
                'deskripsi' => 'Kue Prancis berlapis dengan *ganache* cokelat dan *buttercream* kopi.',
                'image'     => 'https://i.pinimg.com/1200x/17/e5/de/17e5de9b2836af87622b3535dca9bf0a.jpg'
        ],
        [
                'id'        => 16,
                'nama'      => 'Almond Bread',
                'kategori'  => 'Roti',
                'harga'     => 14000,
                'deskripsi' => 'Roti manis dengan taburan irisan almond renyah.',
                'image'     => 'https://i.pinimg.com/1200x/11/a1/7b/11a17b31652b89de80726b5d85190a78.jpg'
        ],
        [
                'id'        => 17,
                'nama'      => 'Melon Bread',
                'kategori'  => 'Roti',
                'harga'     => 13000,
                'deskripsi' => 'Roti Jepang dengan *topping* kulit biskuit manis berbentuk seperti melon.',
                'image'     => 'https://i.pinimg.com/1200x/bf/c2/de/bfc2de3991f08a4546a13cd5fc71647f.jpg'
        ],
        [
                'id'        => 18,
                'nama'      => 'Milk Bread',
                'kategori'  => 'Roti',
                'harga'     => 12000,
                'deskripsi' => 'Roti susu yang lembut dan empuk, cocok untuk sarapan.',
                'image'     => 'https://i.pinimg.com/736x/f6/93/b6/f693b6454757e36327ec20ff5a34554b.jpg'
        ],
        [
                'id'        => 19,
                'nama'      => 'Tuna Puff',
                'kategori'  => 'Pastry',
                'harga'     => 17000,
                'deskripsi' => 'Pastry renyah dengan isian tuna pedas gurih.',
                'image'     => 'https://i.pinimg.com/736x/9c/88/2d/9c882dd195bc729d4b505853beaeecf8.jpg'
        ],
        [
                'id'        => 20,
                'nama'      => 'Danish Pastry',
                'kategori'  => 'Pastry',
                'harga'     => 19000,
                'deskripsi' => 'Pastry manis dari Denmark dengan tekstur berlapis mentega, biasanya diisi buah.',
                'image'     => 'https://i.pinimg.com/736x/f7/ce/0b/f7ce0b8838a1b51efe536bcf1bdf234f.jpg'
        ],
        [
                'id'        => 21,
                'nama'      => 'Sausage Roll',
                'kategori'  => 'Pastry',
                'harga'     => 21000,
                'deskripsi' => 'Sosis ayam/sapi yang dibungkus dengan adonan puff pastry.',
                'image'     => 'https://i.pinimg.com/1200x/9a/2d/b5/9a2db5a1529eae4e5cd8afd004cd2b88.jpg'
        ],
        [
                'id'        => 22,
                'nama'      => 'Choco Chip Muffin',
                'kategori'  => 'Kue',
                'harga'     => 15000,
                'deskripsi' => 'Muffin lembut dengan potongan cokelat chip yang melimpah.',
                'image'     => 'https://i.pinimg.com/1200x/08/49/45/084945b2dc29521ddd516d10f976ab31.jpg'
        ]
];

function  rupiah($number)  {
        return  "Rp  "  .  number_format($number,  0,  ',',  '.');
}
?>

<!DOCTYPE  html>
<html lang="en">
<head>
        <meta  charset="UTF-8">
        <meta  name="viewport"  content="width=device-width,  initial-scale=1.0">
        <title>The  Buttercup  Puff  -  Bakery  Shop</title>
        
        <!--  Bootstrap  CSS  -->
        <link  href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"  rel="stylesheet">
        
        <!--  Bootstrap  Icons  -->
        <link  rel="stylesheet"  href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        
        <!--  Google  Fonts  -->
        <link  rel="preconnect"  href="https://fonts.googleapis.com">
        <link  rel="preconnect"  href="https://fonts.gstatic.com"  crossorigin>
        <link  href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Lato:wght@400;700&display=swap"  rel="stylesheet">
        
        <!--  SweetAlert2  -->
        <script  src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
        <!--  Custom  CSS  -->
        <link  rel="stylesheet"  href="style.css">
</head>
<body>

<!--  NAVBAR  START  -->
  <nav class="navbar  navbar-custom  sticky-top">
                <div  class="container">
                        <a  class="navbar-brand"  href="#hero">
                                <img class="me-1" src="img/logo.png">
                                <span class="d-none d-sm-inline">The Buttercup Puff</span>
                        </a>
                        <button  class="btn  btn-cart"  onclick="toggleCart()">
                                <i  class="bi  bi-cart3"></i>  Keranjang  (<span  id="cartCount">0</span>)
                        </button>
                </div>
        </nav>
<!--  NAVBAR  END  -->

<!--  HERO  SECTION  START  -->
<section id="hero" class="p-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-4 text-center">
                <img src="img/puff.png" class="img-fluid" alt="Puff the Baker">
            </div>
            <div class="col-md-8">
                <h2 class="hero-judul mb-3">Selamat Datang di The Buttercup Puff</h2>
                <p class="hero-deskripsi">Nikmati berbagai pilihan roti, kue, dan minuman premium yang dibuat penuh cinta</p>
            </div>
        </div>
    </div>
</section>
<!--  HERO  SECTION  END  -->

<!--  KATALOG  START  -->
<section  id="katalog"  class="p-5">
    <div  class="container">
        <h2  class="mb-4  text-center  col-12">Menu  Kami</h2>
            <div  class="row">
                <div  class="col-12  text-center  mb-5">
                    <button  class="btn  btn-filter  active"  onclick="filterKategori('all')">Tampilkan  Semua</button>
                    <button  class="btn  btn-filter"  onclick="filterKategori('roti')">Roti</button>
                    <button  class="btn  btn-filter"  onclick="filterKategori('kue')">Kue</button>
                    <button  class="btn  btn-filter"  onclick="filterKategori('pastry')">Pastry</button>
                    <button  class="btn  btn-filter"  onclick="filterKategori('minuman')">Minuman</button>
                </div>
            </div> 
                <div  class="row  g-4"  id="productGrid">
                    <?php  foreach  ($products  as  $product): ?>
                    <div  class="col-lg-3  col-md-4  col-sm-6  product-item"  data-category="<?php  echo  strtolower($product['kategori']);  ?>">
                        <div  class="card  product-card">
                            <img src="<?php echo $product['image']; ?>" class="card-img-top">
                            <div  class="card-body">
                                <span  class="badge  card-kategori mb-2"><?php  echo  $product['kategori'];  ?></span>
                                <h5  class="card-title">  <?php  echo  $product['nama'];  ?></h5>
                                <p  class="card-text">  <?php  echo  $product['deskripsi'];  ?></p>
                                <div  class="d-flex  justify-content-between  align-items-center">
                                    <span  class="product-price">
                                        <?php  echo  rupiah($product['harga']);  ?></span>  
                                        <button  class="btn  btn-add" onclick='addToCart(<?php  echo  json_encode($product);  ?>)'>
                                            <i  class="bi  bi-plus-lg"></i>  Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;  ?>  
    </div>

</section>
<!--  KATALOG  END  -->

<!-- KERAJANG START -->
        <div  class="floating-cart"  id="floatingCart">
                <div  class="cart-header  d-flex  justify-content-between  align-items-center">
                        <h5>Keranjang  Belanja</h5>
                        <button  class="btn-close  btn-close-white"  onclick="toggleCart()"></button>
                </div>
                
                <div  class="cart-body"  id="cartBody">
                        <div  class="empty-cart">
                                <i  class="bi  bi-cart3"></i>
                                <p  class="mb-0">Keranjang  masih  kosong</p>
                                <small  class="text-muted">Yuk  pilih  produk  favoritmu! </small>
                        </div>
                </div>
                
                <div  class="cart-footer"  id="cartFooter"  style="display:  none;">
                        <div  class="d-flex  justify-content-between  align-items-center  mb-3">
                                <div>
                                        <small  class="text-muted">Total  (<span  id="totalItems">0</span>  item)</small>
                                        <div  class="cart-total"  id="cartTotal">Rp  0</div>
                                </div>
                        </div>
                        <button  class="btn  btn-checkout">Checkout  Sekarang</button>
                </div>
        </div>

</body>
<!-- KERANJANG END -->

<!--  FOOTER  START  -->
<footer  class="p-5  text-center">
    <h2  class="p-2">FIND  US</h2>
    <iframe  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.865984405633!2d107.44470090000003!3d-6.538603299999991!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e690e68a1406c01%3A0xa66f34eb29c41198!2sUniversitas%20Pendidikan%20Indonesia%2C%20Kampus%20Purwakarta!5e0!3m2!1sid!2sid!4v1762612696009!5m2!1sid!2sid"  width="600"  height="450"  style="border:0;"  allowfullscreen=""  loading="lazy"  referrerpolicy="no-referrer-when-downgrade"></iframe>
    <div  class="sosmed  p-2">
        <i  class="h4  bi  bi-instagram"></i>
        <i  class="h4  bi  bi-facebook"></i>
        <i  class="h4  bi  bi-whatsapp"></i>
    </div>
        <p  class="text-center">&copy;  2025  The  Buttercup  Puff  |  UTS  Pemrograman  Internet</p>
</footer>
    <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
        <script  src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script  src="script.js"></script>
</html>