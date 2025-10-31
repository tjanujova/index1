<?= $this->extend("layout/template"); ?>
<?= $this->section("content"); ?>  

<h1 class="display-3 fw-bold text-shadow text-center mt-4">Hostětín – Ekologická vesnice</h1>

<!-- Úvodní sekce -->
<section id="uvod" class="container py-5">
    <h2>Vítejte v Hostětíně</h2>
    <p>Hostětín je malá ekologická vesnice, která se nachází ve Zlínském kraji. Je známá svými inovativními ekologickými projekty, které spojují udržitelnost s moderními technologiemi. Naším cílem je vytvářet prostor, kde je příroda a technologie v harmonii.</p>
    <p>Obec je domovem mnoha zajímavých projektů, jako jsou solární panely, ekologické centrum Veronica, moštárna a mnoho dalších iniciativ zaměřených na ochranu přírody a udržitelnost.</p>
    <p>Navštivte nás a objevte, jak žít v souladu s přírodou!</p>
</section>

<!-- Zajímavosti - klikací karty -->
<section id="zajimavosti" class="container py-5 bg-light">
    <h2 class="text-center mb-4">Co dělá Hostětín jedinečným?</h2>
    <div class="row">
        <!-- Karta: Ekologické centrum -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <a href="centrum.html">
                    <img src="<?= base_url('images/hostetin1.webp') ?>" class="card-img-top" alt="Ekologické centrum Veronica">
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Ekologické centrum Veronica</h5>
                    <p class="card-text">Veronica je ekologické centrum zaměřené na udržitelnost.</p>
                    <a href="centrum.html" class="btn btn-success">Více informací</a>
                </div>
            </div>
        </div>

        <!-- Karta: Solární panely -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <a href="solarni-panely.html">
                    <img src="<?= base_url('images/solarnipanely.webp') ?>" class="card-img-top" alt="Solární panely">
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Solární panely</h5>
                    <p class="card-text">Hostětín efektivně využívá obnovitelné zdroje energie.</p>
                    <a href="solarni-panely.html" class="btn btn-success">Více informací</a>
                </div>
            </div>
        </div>

        <!-- Karta: Moštárna -->
        <div class="col-12 col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <a href="mostarna.html">
                    <img src="<?= base_url('images/mo.webp') ?>" class="card-img-top" alt="Moštárna">
                </a>
                <div class="card-body text-center">
                    <h5 class="card-title">Moštárna</h5>
                    <p class="card-text">Tradiční domácí moštárna vyrábí kvalitní jablečný mošt.</p>
                    <a href="mostarna.html" class="btn btn-success">Více informací</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Karta pro Centrum udržitelného rozvoje -->
<section class="container py-5">
    <div class="card mb-4 shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="<?= base_url('images/stahnout.jpeg') ?>" class="img-fluid rounded-start" alt="Centrum udržitelného rozvoje">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title">Centrum udržitelného rozvoje</h5>
                    <p class="card-text">Hostětín se zaměřuje na podporu udržitelného rozvoje a vytváření modelových projektů pro ekologicky šetrnou budoucnost.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Závěrečná sekce -->
<section class="container py-5 text-center">
    <h2>Navštivte nás a zjistěte více</h2>
    <p>Hostětín je místem, které byste měli navštívit, pokud hledáte inspiraci pro ekologický životní styl. Přijďte a uvidíte na vlastní oči, jak se příroda a technologie mohou spojit v dokonalé harmonii!</p>
    <a href="http://www.hostetin.cz/fotogalerie%2Droku%2D2019/gs-1118/p1=1718" class="btn btn-success btn-lg">Kontaktujte nás</a>
</section>

<!-- Footer -->
<footer class="text-center p-4 bg-dark text-white">
    <p>&copy; 2025 Hostětín – Všechna práva vyhrazena.</p>
    <a href="<?= base_url('dokumentace_WEB_zaverniProjekt.pdf') ?>" class="text-white">Dokumentace</a>
</footer>

<?= $this->endSection(); ?>
