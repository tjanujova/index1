<?= $this->extend("layout/template");?> 
<?=$this->section("content");?> 


<!-- Hero Section -->
<section class="text-center py-5 bg-light">
    <h2>Kontaktujte nás</h2>
    <p>Jsme tu pro vás, rádi odpovíme na všechny vaše dotazy.</p>
</section>

<!-- Kontaktní informace -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>Kontaktní údaje</h5>
                </div>
                <div class="card-body">
                    <p><strong>Adresa:</strong> Hostětín 123, 687 52, Česká republika</p>
                    <p><strong>Telefon:</strong> +420 123 456 789</p>
                    <p><strong>Email:</strong> info@hostetin.cz</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5>Kontaktní formulář</h5>
                </div>
                <div class="card-body">
                    <form>
                        <div class="mb-3">
                            <label for="name" class="form-label">Jméno</label>
                            <input type="text" class="form-control" id="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Zpráva</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Odeslat zprávu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="text-center p-4 bg-dark text-white">
    <p>&copy; 2025 Hostětín - Všechna práva vyhrazena.</p>
</footer>

<?=$this->endsection();?>  

</body>
</html>
