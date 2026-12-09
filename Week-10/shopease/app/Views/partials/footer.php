<footer class="footer py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h5 class="text-white fw-bold"><i class="bi bi-bag-check-fill text-brand"></i> ShopEase</h5>
                <p class="small mb-0">Belanja mudah, harga ramah. Ribuan produk pilihan dikirim ke seluruh Indonesia.</p>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="text-white">Jelajahi</h6>
                <ul class="list-unstyled small">
                    <li><a href="<?= url_to('products') ?>">Semua Produk</a></li>
                    <li><a href="<?= url_to('about') ?>">Tentang Kami</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="text-white">Hubungi Kami</h6>
                <ul class="list-unstyled small">
                    <li><i class="bi bi-envelope"></i> halo@shopease.id</li>
                    <li><i class="bi bi-whatsapp"></i> 0812-3456-7890</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary">
        <p class="small mb-0 text-center">&copy; <?= date('Y') ?> ShopEase. Dibuat dengan CodeIgniter 4.</p>
    </div>
</footer>
