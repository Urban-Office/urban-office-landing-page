<?php
/**
 * Urban Office - Pendirian PT Perorangan + Virtual Office Landing Page
 */

$page_slug = 'pendirian-perorangan-plus-virtual-office';
require_once dirname(dirname(__FILE__)) . '/inc/header.php';
?>

<!-- Custom Styles for Landing Page -->
<style>
/* Hero Section styling overrides */
.bundle-hero {
    padding: 100px 0 60px 0;
    background-color: #FFFFFF;
}
.hero-grid {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 40px;
    align-items: center;
}
.hero-ctas {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 15px;
}
.hero-ctas .btn-primary:hover,
.hero-ctas .btn-primary:active {
    background-color: #FFFFFF !important;
    color: #FF6B00 !important;
    border-color: #FF6B00 !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 0, 0.15) !important;
}
.hero-ctas .btn-outline:hover,
.hero-ctas .btn-outline:active {
    background-color: #FF6B00 !important;
    color: #FFFFFF !important;
    border-color: #FF6B00 !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(255, 107, 0, 0.3) !important;
}
.hero-content {
    text-align: left;
}
.hero-content h1 {
    margin-bottom: 20px;
    font-weight: 800;
    font-size: clamp(2rem, 4vw, 2.5rem);
    line-height: 1.15;
}
.hero-content p {
    font-size: 15px;
    color: #444444;
    margin-bottom: 20px;
    line-height: 1.6;
}
.hero-img-wrap-desktop {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    border: 1px solid #EAEAEA;
}
.hero-img-wrap-desktop img {
    width: 100%;
    height: auto;
    object-fit: cover;
    aspect-ratio: 16/10;
    display: block;
}
.hero-img-wrap-mobile {
    display: none;
}
.hero-floating-card {
    position: absolute;
    bottom: 15px;
    right: 15px;
    left: auto;
    width: 70%;
    max-width: 240px;
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(8px);
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.4);
    text-align: left;
    transition: all 0.3s ease;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}
.hero-floating-card .floating-card-title {
    margin: 0 0 3px 0 !important;
    font-weight: 800;
    color: #FF6B00;
    font-size: 10px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.hero-floating-card .floating-card-desc {
    margin: 0 !important;
    font-size: 9px;
    color: #444444;
    line-height: 1.35;
}
@media (max-width: 991px) {
    .hero-grid {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }
    .hero-grid .hero-ctas {
        justify-content: center;
    }
    .hero-img-wrap-desktop {
        display: none !important;
    }
    .hero-img-wrap-mobile {
        display: block !important;
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
        border: 1px solid #EAEAEA;
        max-width: 420px !important;
        width: 100% !important;
        margin: 15px auto !important;
    }
    .hero-img-wrap-mobile img {
        width: 100% !important;
        height: auto !important;
        aspect-ratio: 16/10 !important;
        object-fit: cover !important;
        display: block !important;
    }
    .hero-floating-card {
        bottom: 12px !important;
        right: 12px !important;
        left: auto !important;
        width: 65% !important;
        max-width: 200px !important;
        padding: 9px 10px !important;
        border-radius: 7px !important;
    }
    .hero-floating-card .floating-card-title {
        font-size: 8.5px !important;
        margin-bottom: 2px !important;
    }
    .hero-floating-card .floating-card-desc {
        font-size: 8px !important;
        line-height: 1.3 !important;
    }
}

/* Steps workflow section styling */
.steps-section {
    background-color: hsl(var(--clr-bg-secondary));
    border-top: 1px solid hsl(var(--clr-border));
    border-bottom: 1px solid hsl(var(--clr-border));
    padding: 70px 0;
}
.steps-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 40px;
}
.step-card {
    background-color: #FFFFFF;
    border-radius: var(--radius-md);
    border: 1px solid hsl(var(--clr-border));
    padding: 30px 24px;
    box-shadow: var(--shadow-sm);
    text-align: center;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.step-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
    border-color: hsl(var(--clr-primary));
}
.step-number-circle {
    width: 50px;
    height: 50px;
    background-color: hsl(var(--clr-primary-light));
    color: hsl(var(--clr-primary));
    font-size: 1.3rem;
    font-weight: 800;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px auto;
    border: 2px solid hsl(var(--clr-primary));
}

/* Advantages Split layout styling */
.adv-split-grid {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 60px;
    align-items: center;
    padding: 70px 0;
}
@media (max-width: 991px) {
    .adv-split-grid {
        grid-template-columns: 1fr;
        gap: 40px;
    }
}
.adv-list {
    list-style: none;
    margin-top: 25px;
}
.adv-list li {
    position: relative;
    padding-left: 32px;
    margin-bottom: 20px;
    text-align: left;
}
.adv-list li::before {
    content: '✓';
    position: absolute;
    left: 0;
    top: 0;
    width: 22px;
    height: 22px;
    background-color: hsl(var(--clr-primary-light));
    color: hsl(var(--clr-primary));
    font-weight: 800;
    font-size: 0.85rem;
    border-radius: var(--radius-full);
    display: flex;
    align-items: center;
    justify-content: center;
}
.adv-list h4 {
    margin-bottom: 4px;
    font-size: 1.1rem;
    font-weight: 700;
    color: #111111;
}
.adv-list p {
    font-size: 0.9rem;
    margin: 0;
    color: hsl(var(--clr-text-muted));
}

/* Facility columns section */
.facility-cols-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 30px;
    margin-top: 40px;
}
.facility-col-card {
    background-color: #FFFFFF;
    border-radius: var(--radius-md);
    border: 1px solid hsl(var(--clr-border));
    padding: 40px 30px;
    box-shadow: var(--shadow-sm);
    text-align: left;
    transition: box-shadow 0.3s ease, border-color 0.3s ease;
}
.facility-col-card:hover {
    box-shadow: var(--shadow-md);
    border-color: hsl(var(--clr-primary));
}
.facility-col-header {
    display: flex;
    align-items: center;
    gap: 15px;
    border-bottom: 2px solid hsl(var(--clr-border));
    padding-bottom: 20px;
    margin-bottom: 25px;
}
.facility-col-icon {
    font-size: 2rem;
    color: hsl(var(--clr-primary));
    background-color: hsl(var(--clr-primary-light));
    width: 60px;
    height: 60px;
    border-radius: var(--radius-md);
    display: flex;
    align-items: center;
    justify-content: center;
}
.facility-col-header h3 {
    margin: 0;
    font-size: 1.35rem;
    font-weight: 800;
}
.facility-list {
    list-style: none;
}
.facility-list li {
    position: relative;
    padding-left: 28px;
    margin-bottom: 14px;
    font-size: 0.95rem;
    color: hsl(var(--clr-text-muted));
}
.facility-list li::before {
    content: "•";
    position: absolute;
    left: 8px;
    color: hsl(var(--clr-primary));
    font-size: 1.5rem;
    line-height: 1;
    top: -2px;
}

/* Pricing Grid Custom CSS */
.pricing-sec {
    background-color: hsl(var(--clr-bg-secondary));
    border-top: 1px solid hsl(var(--clr-border));
    border-bottom: 1px solid hsl(var(--clr-border));
    padding: 80px 0;
}
.pricing-grid-custom {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
    max-width: 1200px;
    margin-left: auto;
    margin-right: auto;
    align-items: start !important;
}
@media (max-width: 991px) {
    .pricing-grid-custom {
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    }
}
.pricing-card-custom {
    background-color: #FFFFFF;
    border-radius: var(--radius-md);
    border: 2px solid hsl(var(--clr-border));
    width: 100%;
    max-width: 100%;
    padding: 30px 20px;
    box-shadow: var(--shadow-sm);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    min-height: 350px;
}
.pricing-card-custom:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
    border-color: hsl(var(--clr-primary));
}
.pricing-card-custom.popular-card {
    border-color: hsl(var(--clr-primary));
}
.pricing-badge-popular {
    position: absolute;
    top: -12px;
    right: -8px;
    background-color: hsl(var(--clr-accent));
    color: #111111;
    font-size: 0.72rem;
    font-weight: 800;
    padding: 5px 14px;
    border-radius: var(--radius-full);
    text-transform: uppercase;
    letter-spacing: 0.05em;
    box-shadow: 0 4px 10px rgba(255, 107, 0, 0.2);
    z-index: 10;
    white-space: nowrap;
}
.pricing-card-header h3 {
    font-size: 1.15rem;
    font-weight: 800;
    color: hsl(var(--clr-primary));
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 0.02em;
}
.pricing-card-price {
    font-size: 1.85rem;
    font-weight: 800;
    color: #111111;
    margin: 10px 0;
}
.pricing-card-price span {
    font-size: 0.9rem;
    font-weight: 400;
    color: hsl(var(--clr-text-muted));
}
.pricing-card-desc {
    font-size: 0.8rem;
    color: hsl(var(--clr-text-muted));
    line-height: 1.4;
    margin-bottom: 20px;
    border-bottom: 1px solid hsl(var(--clr-border));
    padding-bottom: 12px;
}
.pricing-features-list {
    list-style: none;
    margin-bottom: 25px;
}
.pricing-features-list li {
    position: relative;
    padding-left: 22px;
    margin-bottom: 8px;
    font-size: 0.82rem;
    color: hsl(var(--clr-text-muted));
    text-align: left;
}
.pricing-features-list li::before {
    content: "✓";
    position: absolute;
    left: 0;
    color: hsl(var(--clr-primary));
    font-weight: 800;
    font-size: 1rem;
}
.pricing-features-list li.sub-item {
    font-weight: 600;
    color: #111111;
}



/* Pricing list card details toggle styling */
.pricing-features-collapse {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
}
.btn-toggle-features {
    background: none;
    border: none;
    color: hsl(var(--clr-primary));
    font-weight: 700;
    font-size: 0.82rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 4px;
    margin: 15px 0 10px auto;
    padding: 0;
    width: auto;
    transition: color 0.2s ease;
}
.btn-toggle-features:hover {
    color: hsl(var(--clr-primary-dark, var(--clr-primary)));
    text-decoration: underline;
    background: none;
}
.btn-toggle-features i {
    transition: transform 0.2s ease;
    display: inline-block;
}
.btn-toggle-features.active i {
    transform: rotate(180deg);
}

.btn-wa-icon {
    width: 48px !important;
    height: 48px !important;
    min-width: 48px !important;
    padding: 0 !important;
    display: inline-flex !important;
    align-items: center;
    justify-content: center;
    border-radius: var(--radius-md) !important;
    font-size: 1.25rem !important;
    transition: all 0.2s ease !important;
}
.btn-wa-icon:hover {
    border-color: #25d366 !important;
    background-color: #25d366 !important;
    color: #FFFFFF !important;
    box-shadow: 0 8px 20px rgba(37, 211, 102, 0.2) !important;
    transform: translateY(-2px) !important;
}

/* ===== Mobile Responsive Fixes ===== */
@media (max-width: 768px) {
    .bundle-hero { padding: 70px 0 30px 0 !important; margin-top: 60px !important; }
    .hero-grid { grid-template-columns: 1fr; gap: 24px !important; text-align: center !important; }

    .hero-content .badge { font-size: 0.7rem !important; padding: 4px 10px !important; display: block !important; width: fit-content !important; margin: 0 auto 15px 0 !important; }
    .hero-content h1 { font-size: 1.6rem !important; margin-bottom: 12px !important; }
    .hero-content p { font-size: 0.9rem !important; line-height: 1.6 !important; margin-bottom: 20px !important; }
    .hero-ctas { justify-content: flex-start !important; gap: 8px !important; margin-top: 15px !important; }
    .hero-ctas .btn {
        padding: 6px 10px !important;
        font-size: 0.7rem !important;
        width: auto !important;
    }
    
    .hero-img-wrap-mobile {
        max-width: 360px !important;
        margin: 15px auto !important;
    }
    .hero-floating-card {
        bottom: 10px !important;
        right: 10px !important;
        width: 60% !important;
        max-width: 170px !important;
        padding: 8px !important;
        border-radius: 6px !important;
    }
    .hero-floating-card .floating-card-title { font-size: 7.5px !important; }
    .hero-floating-card .floating-card-desc { font-size: 7px !important; line-height: 1.25 !important; }

    .steps-grid { grid-template-columns: 1fr; gap: 20px; }
    .step-card { padding: 20px; }
    .adv-split-grid { grid-template-columns: 1fr; gap: 30px; }
    .facility-cols-grid { grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .pricing-sec { padding: 50px 0; }
    .pricing-grid-custom { grid-template-columns: 1fr; gap: 24px; }
    .pricing-card-custom { padding: 24px; }
    .pricing-card-custom h3 { font-size: 1.3rem; }
    .pricing-card-custom .price-tag { font-size: 1.8rem; }
    .loc-card { flex-direction: column; }
}

@media (max-width: 576px) {
    .bundle-hero { padding: 50px 0 20px 0 !important; }
    .hero-grid { text-align: center !important; }
    .hero-content .badge { font-size: 0.65rem !important; padding: 3px 8px !important; }
    .hero-content h1 { font-size: 1.4rem !important; }
    .hero-content p { font-size: 0.85rem !important; line-height: 1.5 !important; }
    .hero-ctas { justify-content: flex-start !important; gap: 6px !important; flex-wrap: nowrap !important; }
    .hero-ctas .btn {
        padding: 5px 8px !important;
        font-size: 0.65rem !important;
        width: auto !important;
    }
    .hero-img-wrap-mobile { max-width: 300px !important; margin: 15px auto !important; }
    .hero-floating-card {
        bottom: 8px !important;
        right: 8px !important;
        width: 58% !important;
        max-width: 150px !important;
        padding: 6px 8px !important;
    }
    .hero-floating-card .floating-card-title { font-size: 7px !important; }
    .hero-floating-card .floating-card-desc { font-size: 6.5px !important; }
    .steps-section { padding: 40px 0; }
    .step-card { padding: 16px; }
    .step-card h4 { font-size: 1rem; }
    .facility-cols-grid { grid-template-columns: 1fr; gap: 14px; }
    .pricing-sec { padding: 40px 0; }
    
    /* Mobile responsive pricing card slider improvements */
    .pricing-grid-custom {
        display: flex !important;
        flex-direction: row !important;
        flex-wrap: nowrap !important;
        justify-content: flex-start !important;
        align-items: stretch !important;
        overflow-x: auto !important;
        scroll-snap-type: x mandatory !important;
        -webkit-overflow-scrolling: touch !important;
        gap: 16px !important;
        padding-bottom: 24px !important;
        margin-left: -16px !important;
        margin-right: -16px !important;
        padding-left: 10% !important;
        padding-right: 10% !important;
        scrollbar-width: none !important;
    }
    .pricing-grid-custom.has-expanded {
        align-items: flex-start !important;
    }
    .pricing-grid-custom::-webkit-scrollbar {
        display: none !important;
    }
    .pricing-card-custom {
        flex: 0 0 80% !important;
        max-width: 80% !important;
        min-width: 80% !important;
        scroll-snap-align: center !important;
        padding: 28px 22px !important;
        min-height: auto !important;
        height: auto !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important; /* Ensure CTA content aligns nicely when stretched */
    }
    
    /* Price and text size enhancements on mobile */
    .pricing-card-custom .pricing-card-header h3 {
        font-size: 1.2rem !important;
        margin-bottom: 12px !important;
    }
    .pricing-card-custom .pricing-card-price {
        font-size: 1.5rem !important;
        font-weight: 800 !important;
        margin: 12px 0 !important;
        color: #111111 !important;
    }
    .pricing-card-custom .pricing-card-price span {
        font-size: 0.85rem !important;
        color: hsl(var(--clr-text-muted)) !important;
    }
    .pricing-card-custom .pricing-card-desc {
        font-size: 0.82rem !important;
        line-height: 1.5 !important;
        margin-bottom: 20px !important;
        padding-bottom: 16px !important;
    }
    .pricing-card-custom .pricing-features-list li {
        font-size: 0.82rem !important;
        line-height: 1.5 !important;
    }
    .pricing-card-custom .pricing-features-list li.sub-item {
        font-size: 0.85rem !important;
        margin-top: 18px !important;
    }
    .pricing-card-custom .btn-toggle-features {
        font-size: 0.82rem !important;
        padding: 6px 12px !important;
        margin-top: 15px !important;
    }
    .pricing-card-custom .btn {
        font-size: 0.85rem !important;
        padding: 12px 16px !important;
    }
    .pricing-card-custom .btn-wa-icon {
        padding: 12px !important;
    }
    .loc-card { padding: 0 !important; }
}
</style>

<!-- Hero Section -->
<section class="bundle-hero">
    <div class="container">
        <div class="hero-grid">
            <!-- Left Text Box -->
            <div class="hero-content">
                <span class="badge" style="background-color: hsl(var(--clr-primary-light)); color: hsl(var(--clr-primary)); border: 1px solid hsl(var(--clr-primary));">
                    Bundling Hemat Legalitas + Domisili
                </span>
                <h1>Pendirian PT Perorangan + Virtual Office</h1>
                
                <!-- Mobile Hero Image -->
                <div class="hero-img-wrap-mobile">
                    <img src="<?php echo BASE_URL; ?>assets/images/privateoffice/private-office-corporate.webp" alt="Urban Office Interior">
                    <div class="hero-floating-card">
                        <p class="floating-card-title">Layanan Cepat & 100% Legal</p>
                        <p class="floating-card-desc">Proses legalitas terjamin sesuai regulasi Kemenkumham dengan dukungan kantor fisik representatif.</p>
                    </div>
                </div>

                <p>
                    Mulai bisnis impian Anda sekarang! Dapatkan paket bundling legalitas terlengkap untuk mendirikan badan usaha perorangan sekaligus alamat kantor virtual premium untuk domisili hukum dan operasional bisnis resmi Anda.
                </p>
                <div class="hero-ctas">
                    <a href="#pricing" class="btn btn-primary">Lihat Pilihan Paket</a>
                    <a href="https://api.whatsapp.com/send?phone=6285107620100&text=Halo%20Urban%20Office%2C%20saya%20tertarik%20dengan%20paket%20Bundling%20PT%20Perorangan%20%2B%20Virtual%20Office.%20Mohon%20info%20selengkapnya." 
                       target="_blank" class="btn btn-outline" style="background-color: #FFFFFF;">
                        <i class="bi bi-whatsapp" style="margin-right: 5px;"></i> Hubungi Kami
                    </a>
                </div>
            </div>
            
            <!-- Right Office Image Representation -->
            <div class="hero-img-wrap-desktop">
                <img src="<?php echo BASE_URL; ?>assets/images/privateoffice/private-office-corporate.webp" alt="Urban Office Interior">
                <div class="hero-floating-card">
                    <p class="floating-card-title">Layanan Cepat & 100% Legal</p>
                    <p class="floating-card-desc">Proses legalitas terjamin sesuai regulasi Kemenkumham dengan dukungan kantor fisik representatif.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- App Promo Section -->
<?php include DIR_ROOT . 'inc/components/app_section.php'; ?>


<!-- Steps Workflow Section -->
<section class="steps-section">
    <div class="container text-center">
        <h2 class="section-title">Langkah Mudah Pendirian Usaha</h2>
        <p class="section-subtitle">Dapatkan badan hukum PT Perorangan resmi beserta alamat Virtual Office dalam 3 langkah praktis.</p>
        
        <div class="steps-grid">
            <!-- Step 1 -->
            <div class="step-card">
                <div class="step-number-circle">1</div>
                <h3 style="font-size: 1.15rem; margin-bottom: 10px; font-weight: 700;">Konsultasi & Pilih Paket</h3>
                <p style="font-size: 0.85rem; color: hsl(var(--clr-text-muted)); line-height: 1.6; margin: 0;">
                    Hubungi tim legal kami via WhatsApp, konsultasikan bidang usaha (KBLI) Anda, dan pilih paket Virtual Office yang sesuai.
                </p>
            </div>
            
            <!-- Step 2 -->
            <div class="step-card">
                <div class="step-number-circle">2</div>
                <h3 style="font-size: 1.15rem; margin-bottom: 10px; font-weight: 700;">Lengkapi Dokumen</h3>
                <p style="font-size: 0.85rem; color: hsl(var(--clr-text-muted)); line-height: 1.6; margin: 0;">
                    Kirimkan foto KTP & NPWP pendiri secara online. Staf ahli kami langsung memproses surat pernyataan pendirian mandiri Anda.
                </p>
            </div>
            
            <!-- Step 3 -->
            <div class="step-card">
                <div class="step-number-circle">3</div>
                <h3 style="font-size: 1.15rem; margin-bottom: 10px; font-weight: 700;">Legalitas Terbit & Aktif</h3>
                <p style="font-size: 0.85rem; color: hsl(var(--clr-text-muted)); line-height: 1.6; margin: 0;">
                    SK Kemenkumham, NPWP Usaha, NIB, & surat sewa VO selesai diterbitkan. Bisnis legal Anda siap beroperasi penuh!
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Advantages / Keuntungan Section -->
<section class="section" style="background-color: #FFFFFF;">
    <div class="container">
        <div class="adv-split-grid">
            <!-- Left Hand side visual representation -->
            <div style="border-radius: var(--radius-lg); overflow: hidden; box-shadow: var(--shadow-md); border: 1px solid hsl(var(--clr-border));">
                <img src="<?php echo BASE_URL; ?>assets/images/privateoffice/serviced-office-desk.png" alt="Mengapa Memilih PT Perorangan" style="width: 100%; height: auto; display: block; object-fit: cover; aspect-ratio: 4/3;">
            </div>
            
            <!-- Right Hand list of details -->
            <div style="text-align: left;">
                <span class="badge" style="background-color: hsl(var(--clr-primary-light)); color: hsl(var(--clr-primary));">Kenapa PT Perorangan?</span>
                <h2 style="font-weight: 800; font-size: 2rem; margin-bottom: 15px;">Mengapa Memilih PT Perorangan?</h2>
                <p style="color: hsl(var(--clr-text-muted)); font-size: 0.95rem; line-height: 1.6;">
                    PT Perorangan merupakan badan hukum resmi baru yang diakui pemerintah Indonesia, didesain khusus agar memudahkan pelaku bisnis skala mikro & kecil untuk naik kelas dengan legalitas sah.
                </p>
                
                <ul class="adv-list">
                    <li>
                        <h4>Tanggung Jawab Terbatas</h4>
                        <p>Harta kekayaan pribadi Anda terpisah dari aset dan utang-piutang perusahaan, menjadikannya jauh lebih aman.</p>
                    </li>
                    <li>
                        <h4>Tanpa Modal Minimum</h4>
                        <p>Tidak ada syarat modal minimal untuk mendirikan PT Perorangan. Bebas menentukan besaran modal dasar sesuai kesiapan.</p>
                    </li>
                    <li>
                        <h4>Proses Pendirian Cepat</h4>
                        <p>Pendirian tidak memerlukan Akta Notaris yang rumit, cukup dengan pendaftaran online sehingga menghemat waktu.</p>
                    </li>
                    <li>
                        <h4>Cukup 1 Orang Pendiri</h4>
                        <p>Sesuai namanya, Anda dapat menjadi direktur sekaligus pemegang saham tunggal tanpa perlu mencari partner kedua.</p>
                    </li>
                </ul>
                
                <!-- Highlight Banner -->
                <div style="background-color: hsl(var(--clr-primary-light)); border-left: 4px solid hsl(var(--clr-primary)); padding: 20px; border-radius: var(--radius-sm); margin-top: 30px;">
                    <p style="margin: 0; font-weight: 700; color: #111111; font-size: 0.95rem; line-height: 1.5;">
                        Dapatkan legalitas usaha resmi dan alamat kantor prestisius di lokasi strategis hanya dalam satu paket hemat.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Included Facilities Section -->
<section class="section" style="background-color: hsl(var(--clr-bg-secondary)); border-top: 1px solid hsl(var(--clr-border)); border-bottom: 1px solid hsl(var(--clr-border));">
    <div class="container text-center">
        <h2 class="section-title">Persyaratan & Kelengkapan Legalitas</h2>
        <p class="section-subtitle">Dokumen yang perlu disiapkan dan kelengkapan legalitas resmi yang akan Anda dapatkan.</p>
        
        <div class="facility-cols-grid">
            <!-- Document Requirements Card -->
            <div class="facility-col-card">
                <div class="facility-col-header">
                    <div class="facility-col-icon">📋</div>
                    <div>
                        <h3>Dokumen Persyaratan</h3>
                        <p style="font-size: 0.8rem; color: hsl(var(--clr-text-muted)); margin: 0;">Dokumen yang Perlu Disiapkan</p>
                    </div>
                </div>
                <ul class="facility-list">
                    <li>KTP Pemilik PT (Kartu Tanda Penduduk)</li>
                    <li>NPWP Pemilik PT (Nomor Pokok Wajib Pajak)</li>
                    <li>Kartu Keluarga (KK) Pemilik PT</li>
                    <li>Modal Dasar & Modal Disetor PT</li>
                    <li>Pilihan Bidang Usaha (KBLI)</li>
                    <li>Nomor Telepon Aktif (WhatsApp)</li>
                    <li>Alamat Email & Password Terdaftar</li>
                    <li>Alamat Lengkap PT (Domisili Usaha)</li>
                </ul>
            </div>
            
            <!-- PT Perorangan Features Card -->
            <div class="facility-col-card">
                <div class="facility-col-header">
                    <div class="facility-col-icon">📄</div>
                    <div>
                        <h3>PT Perorangan</h3>
                        <p style="font-size: 0.8rem; color: hsl(var(--clr-text-muted)); margin: 0;">Dokumen Legalitas Resmi Yang Didapatkan</p>
                    </div>
                </div>
                <ul class="facility-list">
                    <li>SK Kemenkumham (Surat Keputusan Pengesahan Kemenkumham RI)</li>
                    <li>Dokumen Fisik (Pernyataan Pendirian Mandiri fisik)</li>
                    <li>NPWP Perusahaan (Nomor Pokok Wajib Pajak Badan Usaha)</li>
                    <li>SKT Perusahaan (Surat Keterangan Terdaftar DJP)</li>
                    <li>NIB Perusahaan (Nomor Induk Berusaha via OSS RBA)</li>
                    <li>Sertifikat Standar (KBLI Tertentu / Risiko Rendah-Menengah)</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Bundle Cards -->
<section class="pricing-sec" id="pricing">
    <div class="container text-center">
        <h2 class="section-title">Pilihan Paket Harga Terbaik</h2>
        <p class="section-subtitle">Pilih layanan murni jasa atau paket bundling hemat lengkap dengan alamat Virtual Office.</p>
        
        <?php
        $pt_perorangan_packages = [
            // PT Perorangan & Akta Pernyataan
            [
                'name' => 'Jasa PT Perorangan & Akta',
                'price' => '2.200.000',
                'desc' => 'Hanya jasa pendirian PT Perorangan & Akta Pernyataan, tanpa Virtual Office.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'Dokumen Fisik (Pernyataan Mandiri)', 'NPWP Perusahaan / Badan Usaha', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => [],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Jasa PT Perorangan & Akta seharga 2.2 Juta.'
            ],
            [
                'name' => 'PT Perorangan & Akta + VO Starter',
                'price' => '6.820.000',
                'desc' => 'Solusi ekonomis untuk mendirikan PT Perorangan lengkap dengan alamat Virtual Office Starter 1 tahun.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'Dokumen Fisik (Pernyataan Mandiri)', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket Masuk', 'Notifikasi Instan via WA/Email', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 2 Jam / Bulan'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan & Akta + VO Starter seharga 6.82 Juta.'
            ],
            [
                'name' => 'PT Perorangan & Akta + VO Luxury',
                'price' => '9.640.000',
                'desc' => 'Paket ideal operasional aktif, dilengkapi kuota ruang rapat bulanan dan nomor telepon kantor bersama.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'Dokumen Fisik (Pernyataan Mandiri)', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 3 Jam / Bulan', 'Nomor Telepon Kantor Bersama'],
                'popular' => true,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan & Akta + VO Luxury seharga 9.64 Juta.'
            ],
            [
                'name' => 'PT Perorangan & Akta + VO Priority',
                'price' => '11.440.000',
                'desc' => 'Paket prioritas lengkap untuk bisnis berkembang, gratis konsultasi pajak/layanan ekstra.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'Dokumen Fisik (Pernyataan Mandiri)', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Meeting Room: 2 x 4 Jam / Bulan', 'Nomor Telepon Kantor Bersama', 'Bonus: Tax Starter Kit / Lainnya'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan & Akta + VO Priority seharga 11.44 Juta.'
            ],
            // PT Perorangan Tanpa Akta
            [
                'name' => 'Jasa PT Perorangan Tanpa Akta',
                'price' => '1.000.000',
                'desc' => 'Hanya jasa pendirian PT Perorangan Tanpa Akta, tanpa Virtual Office.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'NPWP Perusahaan / Badan Usaha', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => [],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Jasa PT Perorangan Tanpa Akta seharga 1 Juta.'
            ],
            [
                'name' => 'PT Perorangan (Tanpa Akta) + VO Starter',
                'price' => '5.620.000',
                'desc' => 'Pendirian PT Perorangan Tanpa Akta lengkap dengan alamat Virtual Office Starter 1 tahun.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket Masuk', 'Notifikasi Instan via WA/Email', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 2 Jam / Bulan'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan (Tanpa Akta) + VO Starter seharga 5.62 Juta.'
            ],
            [
                'name' => 'PT Perorangan (Tanpa Akta) + VO Luxury',
                'price' => '8.440.000',
                'desc' => 'Paket ideal operasional aktif, dilengkapi kuota ruang rapat bulanan dan nomor telepon kantor bersama.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 3 Jam / Bulan', 'Nomor Telepon Kantor Bersama'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan (Tanpa Akta) + VO Luxury seharga 8.44 Juta.'
            ],
            [
                'name' => 'PT Perorangan (Tanpa Akta) + VO Priority',
                'price' => '10.240.000',
                'desc' => 'Paket prioritas lengkap untuk bisnis berkembang, gratis konsultasi pajak/layanan ekstra.',
                'features_legal' => ['SK Kemenkumham RI Resmi', 'NPWP Perusahaan', 'SKT Perusahaan', 'NIB Perusahaan & Sertifikat Standar'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Meeting Room: 2 x 4 Jam / Bulan', 'Nomor Telepon Kantor Bersama', 'Bonus: Tax Starter Kit / Lainnya'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket PT Perorangan (Tanpa Akta) + VO Priority seharga 10.24 Juta.'
            ],
            // Perubahan PT Perorangan
            [
                'name' => 'Jasa Perubahan PT Perorangan',
                'price' => '1.000.000',
                'desc' => 'Hanya jasa Perubahan PT Perorangan, tanpa Virtual Office.',
                'features_legal' => ['SK Kemenkumham RI Resmi (Perubahan)', 'Dokumen Fisik Perubahan', 'NIB Perusahaan Update'],
                'features_vo' => [],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Jasa Perubahan PT Perorangan seharga 1 Juta.'
            ],
            [
                'name' => 'Perubahan PT Perorangan + VO Starter',
                'price' => '5.620.000',
                'desc' => 'Perubahan PT Perorangan lengkap dengan alamat Virtual Office Starter 1 tahun.',
                'features_legal' => ['SK Kemenkumham RI Resmi (Perubahan)', 'Dokumen Fisik Perubahan', 'NIB Perusahaan Update'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket Masuk', 'Notifikasi Instan via WA/Email', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 2 Jam / Bulan'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Perubahan PT Perorangan + VO Starter seharga 5.62 Juta.'
            ],
            [
                'name' => 'Perubahan PT Perorangan + VO Luxury',
                'price' => '8.440.000',
                'desc' => 'Paket ideal operasional aktif, dilengkapi kuota ruang rapat bulanan dan nomor telepon kantor bersama.',
                'features_legal' => ['SK Kemenkumham RI Resmi (Perubahan)', 'Dokumen Fisik Perubahan', 'NIB Perusahaan Update'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Surat Keterangan Domisili', 'Meeting Room: 2 x 3 Jam / Bulan', 'Nomor Telepon Kantor Bersama'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Perubahan PT Perorangan + VO Luxury seharga 8.44 Juta.'
            ],
            [
                'name' => 'Perubahan PT Perorangan + VO Priority',
                'price' => '10.240.000',
                'desc' => 'Paket prioritas lengkap untuk bisnis berkembang, gratis konsultasi pajak/layanan ekstra.',
                'features_legal' => ['SK Kemenkumham RI Resmi (Perubahan)', 'Dokumen Fisik Perubahan', 'NIB Perusahaan Update'],
                'features_vo' => ['Alamat Bisnis Prestisius', 'Penanganan Surat & Paket', 'Meeting Room: 2 x 4 Jam / Bulan', 'Nomor Telepon Kantor Bersama', 'Bonus: Tax Starter Kit / Lainnya'],
                'popular' => false,
                'wa_text' => 'Halo Urban Office, saya tertarik paket Perubahan PT Perorangan + VO Priority seharga 10.24 Juta.'
            ]
        ];
        
        $jasa_packages = array_filter($pt_perorangan_packages, function($p) { return empty($p['features_vo']); });
        $bundling_packages = array_filter($pt_perorangan_packages, function($p) { return !empty($p['features_vo']); });
        
        // Define a function to render card to avoid duplicating large HTML block
        if (!function_exists('render_card_legalitas')) {
            function render_card_legalitas($pkg, $type_label) {
                ?>
                <div class="pricing-card-custom <?php echo $pkg['popular'] ? 'popular-card' : ''; ?>">
                    <?php if ($pkg['popular']): ?>
                    <span class="pricing-badge-popular">Populer</span>
                    <?php endif; ?>
                    <div>
                        <div class="pricing-card-header">
                            <h3 style="font-size:1.05rem;"><?php echo $pkg['name']; ?></h3>
                        </div>
                        
                        <div class="pricing-card-price" style="font-size:1.6rem;">
                            IDR <?php echo $pkg['price']; ?>
                            <?php if(!empty($pkg['features_vo'])): ?><span>/ Tahun</span><?php endif; ?>
                        </div>
                        
                        <p class="pricing-card-desc">
                            <?php echo $pkg['desc']; ?>
                        </p>
                        
                        <button class="btn-toggle-features" onclick="togglePricingFeatures(this)">
                            <span>Lihat Detail</span> <i class="bi bi-chevron-down"></i>
                        </button>
                        
                        <div class="pricing-features-collapse">
                            <ul class="pricing-features-list">
                                <li class="sub-item"><?php echo $type_label; ?>:</li>
                                <?php foreach($pkg['features_legal'] as $f): ?>
                                <li><?php echo $f; ?></li>
                                <?php endforeach; ?>
                                
                                <?php if(!empty($pkg['features_vo'])): ?>
                                <li class="sub-item" style="margin-top: 15px;">Fasilitas Virtual Office:</li>
                                <?php foreach($pkg['features_vo'] as $f): ?>
                                <li><?php echo $f; ?></li>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 10px; width: 100%; align-items: center; margin-top:20px;">
                        <a href="#contact" class="btn btn-primary" style="flex: 1; text-align: center; justify-content: center; font-size:0.85rem; padding:10px;" onclick="activateOfferMode('<?php echo sanitize($pkg['name']); ?>', 'Pendirian Legalitas')">
                            Pilih Paket
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=6285107620100&text=<?php echo urlencode($pkg['wa_text']); ?>" 
                           target="_blank" class="btn btn-outline btn-wa-icon" title="Tanya via WhatsApp" style="width:40px !important; height:40px !important; min-width:40px !important;">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <?php
            }
        }
        ?>

        <!-- Bagian Bundling VO -->
        <h3 class="section-title" style="font-size: 1.5rem; margin-top: 30px; margin-bottom: 20px; color: hsl(var(--clr-primary));">Paket Bundling (Termasuk Virtual Office 1 Tahun)</h3>
        <div class="pricing-grid-custom" style="margin-bottom: 40px;">
            <?php 
            foreach ($bundling_packages as $pkg) {
                render_card_legalitas($pkg, 'Legalitas PT Perorangan');
            }
            ?>
        </div>

        <hr style="border-top: 1px solid #eaeaea; margin: 40px 0;">

        <!-- Bagian Jasa Saja -->
        <h3 class="section-title" style="font-size: 1.5rem; margin-top: 20px; margin-bottom: 20px; color: hsl(var(--clr-primary));">Pilihan Layanan Jasa (Tanpa Virtual Office)</h3>
        <div class="pricing-grid-custom" style="justify-content: center;">
            <?php 
            foreach ($jasa_packages as $pkg) {
                render_card_legalitas($pkg, 'Legalitas PT Perorangan');
            }
            ?>
        </div>

        <!-- Collapsible GEO Comparison Table: Pendirian PT Perorangan + Virtual Office -->
        <details class="seo-compare-details">
            <summary class="seo-compare-summary">
                <span class="seo-compare-summary-left">
                    <span class="seo-compare-summary-icon" aria-hidden="true"><i class="bi bi-table"></i></span>
                    <span>
                        <span class="seo-compare-summary-title">Ringkasan Tarif Pendirian PT Perorangan &amp; Bundling VO</span>
                        <span class="seo-compare-summary-sub">Bandingkan paket jasa PT Perorangan (UMK) &amp; bundling Virtual Office 1 tahun</span>
                    </span>
                </span>
                <span class="seo-compare-summary-cta">
                    <span class="seo-compare-cta-txt">Lihat Tabel</span>
                    <i class="bi bi-chevron-down seo-compare-chevron" aria-hidden="true"></i>
                </span>
            </summary>
            <div class="seo-compare-body">
                <div class="seo-compare-scroll">
                    <table class="seo-compare-table">
                        <thead>
                            <tr>
                                <th>Paket PT Perorangan</th>
                                <th>Tarif</th>
                                <th>Virtual Office (1 Thn)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (array_merge($bundling_packages, $jasa_packages) as $gpkg): ?>
                            <tr>
                                <td><strong><?php echo sanitize((string)($gpkg['name'] ?? '')); ?></strong></td>
                                <td class="seo-compare-price">Rp <?php echo sanitize((string)($gpkg['price'] ?? '')); ?></td>
                                <td><?php echo stripos((string)($gpkg['name'] ?? ''), 'VO') !== false ? 'Termasuk Virtual Office 1 Tahun' : 'Jasa Legalitas Saja'; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </details>
    </div>
</section>

<!-- Locations Showcase Section -->
<?php
$package_name = 'PT Perorangan';
include DIR_ROOT . 'inc/components/locations_showcase.php';
?>

<?php
$faqs = get_pendirian_faqs('pendirian-perorangan-plus-virtual-office');
include dirname(dirname(__FILE__)) . '/inc/components/faq.php';
?>

<!-- Lead & Contact Form component -->
<?php include dirname(dirname(__FILE__)) . '/inc/components/contact_form.php'; ?>

<?php require_once dirname(dirname(__FILE__)) . '/inc/footer.php'; ?>
