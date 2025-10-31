<?= $this->extend("layout/template");?> 
<?=$this->section("content");?> 

<!-- Header -->
<header class="position-relative text-white text-center" style="background-image: url(<?= base_url('images/destkyden.webp') ?>); background-size: cover; background-position: center; padding: 80px 0;">
    <div class="overlay position-absolute top-0 start-0 w-100 h-100" style="background-color: rgba(0, 0, 0, 0.4);"></div>
    <div class="container position-relative">
        <h1 class="display-3 fw-bold">Galerie</h1>
    </div>
</header>

<!-- Galerie -->
<section id="zajimavosti" class="container py-5 bg-light">
    <h2 class="text-center mb-5">Co dělá Hostětín jedinečným?</h2>
    <div class="row row-cols-1 row-cols-md-2 g-4">

        <!-- Karta 1: Dětský den -->
        <div class="col">
            <div class="card shadow-sm h-100 rounded">
                <a href="galerie_detsky_den.html" class="text-decoration-none">
                    <div class="ratio ratio-16x9">
                        <img src="<?= base_url('images/destkyden.webp') ?>" class="w-100 object-fit-cover rounded-top" alt="Dětský den">
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Dětský den</h5>
                    <p class="card-text">Zábavný den pro děti v Hostětíně.</p>
                    <a href="galerie_detsky_den.html" class="btn btn-success">Zobrazit fotky</a>
                </div>
            </div>
        </div>

        <!-- Karta 2: Advent -->
        <div class="col">
            <div class="card shadow-sm h-100 rounded">
                <a href="galerie_advent.html" class="text-decoration-none">
                    <div class="ratio ratio-16x9">
                        <img src="<?= base_url('images/advent.webp') ?>" class="w-100 object-fit-cover rounded-top" alt="Advent">
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Advent</h5>
                    <p class="card-text">Vítejte na Adventní besídce.</p>
                    <a href="galerie_advent.html" class="btn btn-success">Zobrazit fotky</a>
                </div>
            </div>
        </div>

        <!-- Karta 3: Hody -->
        <div class="col">
            <div class="card shadow-sm h-100 rounded">
                <a href="galerie_hody.html" class="text-decoration-none">
                    <div class="ratio ratio-16x9">
                        <img src="<?= base_url('images/hody.webp') ?>" class="w-100 object-fit-cover rounded-top" alt="Hody">
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Hody</h5>
                    <p class="card-text">Tradiční vesnické hody v Hostětíně.</p>
                    <a href="galerie_hody.html" class="btn btn-success">Zobrazit fotky</a>
                </div>
            </div>
        </div>

        <!-- Karta 4: Stavění máje -->
        <div class="col">
            <div class="card shadow-sm h-100 rounded">
                <a href="galerie_staveni_maje.html" class="text-decoration-none">
                    <div class="ratio ratio-16x9">
                        <img src="<?= base_url('images/ctvrty.webp') ?>" class="w-100 object-fit-cover rounded-top" alt="Stavění máje">
                    </div>
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Stavění máje</h5>
                    <p class="card-text">Tradiční stavění máje ve vesnici.</p>
                    <a href="galerie_staveni_maje.html" class="btn btn-success">Zobrazit fotky</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="text-center p-4 bg-dark text-white">
    <p>&copy; 2025 Hostětín - Všechna práva vyhrazena.</p>
</footer>

<?=$this->endSection();?>  
</body>
</html>
