<style>
    /* 1. LAYOUT EVOLUTION */
    body {
        background-color: var(--evsu-black);
        min-height: 100vh;
        width: 100vw;
        display: flex;
        flex-direction: column;
        overflow-x: hidden;
        margin: 0;
    }

    .full-page-container {
        display: flex;
        flex: 1;
        position: relative;
        z-index: 5;
    }

    /* LEFT SIDE: Permanent Branding */
    .hero-side {
        flex: 1;
        background: linear-gradient(135deg, rgba(204, 0, 0, 0.95), rgba(255, 136, 0, 0.85)), 
                    url('https://www.transparenttextures.com/patterns/carbon-fibre.png');
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px;
        color: var(--white);
        position: sticky;
        top: 0;
        height: 100vh;
    }

    .hero-side h1 { font-size: 3rem; font-weight: 900; text-transform: uppercase; margin-bottom: 15px; }
    .hero-side .tagline { font-size: 1.1rem; opacity: 0.9; margin-bottom: 30px; line-height: 1.6; }

    /* RIGHT SIDE: Information & Social Hub */
    .content-side {
        flex: 1.5;
        background: var(--white);
        padding: 60px;
        overflow-y: auto;
    }

    /* CAMPUS INFO CARDS */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 50px;
    }

    .info-card {
        padding: 25px;
        background: #f9f9f9;
        border-radius: 15px;
        border-bottom: 4px solid var(--evsu-red);
        transition: transform 0.3s ease;
    }

    .info-card:hover { transform: translateY(-5px); }
    .info-card h3 { font-size: 0.9rem; color: var(--evsu-red); margin-bottom: 10px; text-transform: uppercase; }
    .info-card p { font-size: 1.1rem; font-weight: 700; color: var(--evsu-black); }

    /* FACEBOOK FEED SECTION */
    .social-section {
        margin-top: 40px;
    }

    .section-title {
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--evsu-black);
    }

    .fb-container {
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #eee;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    }

    /* CUSTOM CANVAS */
    #bg-canvas { position: absolute; top: 0; left: 0; z-index: 1; opacity: 0.2; }

    @media (max-width: 1100px) {
        .full-page-container { flex-direction: column; }
        .hero-side { height: auto; position: relative; padding: 40px; }
        .content-side { padding: 30px; }
    }
</style>

<div class="full-page-container">
    <canvas id="bg-canvas"></canvas>

    <div class="hero-side">
        <div style="margin-bottom: 20px; font-weight: 800; letter-spacing: 2px;">WELCOME TO</div>
        <h1>EVSU DULAG</h1>
        <p class="tagline">The Eastern Visayas State University - Dulag Campus is a center of excellence in technology and teacher education, fostering innovation and service in the heart of Leyte.</p>
        
        <div class="quick-stats">
            <div style="margin-bottom: 15px;">📍 Brgy. Combis Dulag, Leyte</div>
            <div style="margin-bottom: 15px;">✉️ dulag.campus@evsu.edu.ph</div>
            <div>📞 (053) 832-XXXX</div>
        </div>
    </div>

    <div class="content-side">
        <div class="section-title">Campus Overview</div>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>Established</h3>
                <p>1995</p>
            </div>
            <div class="info-card">
                <h3>Total Programs</h3>
                <p>1 Academic Course</p>
            </div>
            <div class="info-card">
                <h3>Status</h3>
                <p>CHED Recognized</p>
            </div>
        </div>

        <div class="social-section">
            <div class="section-title">
                <span style="color: #1877F2;">f</span> Recent Campus Updates
            </div>
            
            <div class="fb-container">
                <iframe 
                    src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fevsudulagcampus&tabs=timeline&width=500&height=700&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId" 
                    width="100%" 
                    height="700" 
                    style="border:none;overflow:hidden" 
                    scrolling="no" 
                    frameborder="0" 
                    allowfullscreen="true" 
                    allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                </iframe>
            </div>
        </div>

        <footer style="margin-top: 50px; border-top: 1px solid #eee; padding-top: 20px; color: #bbb; font-size: 0.8rem; text-align: center;">
            Official Portal of Eastern Visayas State University - Dulag Campus © 2026
        </footer>
    </div>
</div>

<script>
    // You can re-initiate your BackgroundController here to keep the 
    // animated canvas moving behind the white content.
</script>