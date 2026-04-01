<style>
    .landing-wrap {
        max-width: 1280px;
        margin: 10px auto 0;
        padding: 0;
    }

    .portal-layout {
        display: grid;
        grid-template-columns: 42% 58%;
        min-height: calc(100vh - 90px);
        border-radius: 0 0 14px 14px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.16);
    }

    .left-hero {
        position: relative;
        color: #fff;
        padding: 40px 42px;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        background:
            linear-gradient(180deg, rgba(14,23,42,0.2) 0%, rgba(127,29,29,0.78) 65%, rgba(9,9,11,0.9) 100%),
            url('<?php echo base_url('assets/images/oneevsu.jpg'); ?>') center/cover no-repeat;
    }

    .hero-badge {
        font-size: 1.9rem;
        font-weight: 800;
        margin: 4px 0 10px;
        letter-spacing: 0.01em;
    }

    .hero-sub {
        max-width: 520px;
        line-height: 1.45;
        color: rgba(255,255,255,0.92);
        font-size: 1.03rem;
    }

    .contact-row {
        margin-top: 24px;
        display: grid;
        gap: 8px;
        font-weight: 600;
        color: rgba(255,255,255,0.95);
    }

    .right-board {
        background: #f7f7f8;
        padding: 36px 42px;
    }

    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin: 14px 0 22px;
    }

    .kpi {
        background: linear-gradient(145deg, #f8fafc 0%, #dfe5ec 45%, #f8fafc 100%);
        border: 1px solid #bec6d1;
        border-radius: 12px;
        padding: 14px 16px;
        box-shadow: inset 0 1px 3px rgba(255,255,255,.75), 0 8px 16px rgba(0,0,0,0.16);
    }

    .kpi .label { font-size: 0.78rem; color: #b42318; text-transform: uppercase; font-weight: 800; letter-spacing: .04em; }
    .kpi .value { font-size: 1.7rem; font-weight: 900; color: #111827; margin-top: 4px; }
    .updates-panel {
        background: #efeff1;
        border: 1px solid #d6dae2;
        border-radius: 14px;
        padding: 20px;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 8px 18px rgba(0,0,0,.08);
    }

    .updates-tabs {
        display: inline-flex;
        gap: 0;
        margin-bottom: 14px;
        padding: 4px;
        border-radius: 999px;
        background: linear-gradient(180deg, #f3f4f6 0%, #e5e7eb 100%);
        border: 1px solid #d4d4d8;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
    }

    .updates-tab {
        padding: 6px 16px;
        border-radius: 999px;
        border: none;
        background: transparent;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        color: #4b5563;
        transition: 0.2s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-width: 90px;
        justify-content: center;
    }

    .updates-tab.active {
        background: linear-gradient(135deg, #991b1b, #f97316);
        color: #fff;
        box-shadow: 0 6px 16px rgba(220,38,38,0.35);
    }

    .updates-tab:not(.active):hover {
        background: rgba(255,255,255,0.9);
        color: #111827;
    }

    .updates-timeline {
        border: 1px solid #e5e7eb;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: inset 0 1px 0 rgba(255,255,255,.9), 0 8px 18px rgba(0,0,0,.08);
    }

    .timeline-title {
        margin: 0;
        padding: 10px 12px;
        font-size: 0.88rem;
        color: #111827;
        background: linear-gradient(180deg, #f9fafb 0%, #eef2f7 100%);
        border-bottom: 1px solid #e5e7eb;
        font-weight: 700;
    }

    @media (max-width: 950px) {
        .portal-layout { grid-template-columns: 1fr; min-height: auto; }
        .left-hero { min-height: 320px; }
        .kpi-grid { grid-template-columns: 1fr; }
        .right-board { padding: 20px; }
    }
</style>

<section class="landing-wrap">
    <div class="portal-layout">
        <div class="left-hero">
            <div style="font-size:1.9rem;">WELCOME TO</div>
            <div class="hero-badge">EVSU DULAG</div>
            <p class="hero-sub">
                The Eastern Visayas State University - Dulag Campus is a center of excellence in technology and teacher education, fostering innovation and service in the heart of Leyte.
            </p>
            <div class="contact-row">
                <div>Brgy. Combis Dulag, Leyte</div>
                <div>dulag.campus@evsu.edu.ph</div>
                <div>(053) 832-XXXX</div>
            </div>
        </div>

        <div class="right-board">
            <h2 style="margin:0; color:#111827;">Campus Overview</h2>
            <div class="kpi-grid">
                <div class="kpi"><div class="label">Established</div><div class="value">1995</div></div>
                <div class="kpi"><div class="label">Total Programs</div><div class="value">1 Course</div></div>
                <div class="kpi"><div class="label">Status</div><div class="value" style="font-size:1.15rem;">CHED Recognized</div></div>
            </div>

            <h2 style="margin:0 0 12px; color:#111827;">Recent Campus Updates</h2>
            <div class="updates-panel">
                <div class="updates-tabs">
                    <button type="button" class="updates-tab active" data-feed="campus">Campus</button>
                    <button type="button" class="updates-tab" data-feed="ssg">SSG</button>
                    <button type="button" class="updates-tab" data-feed="intel">Intel</button>
                </div>

                <div class="updates-timeline" id="feed-campus">
                    <p class="timeline-title">EVSU Dulag Campus</p>
                    <iframe
                        src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FEVSUDC&tabs=timeline&width=680&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
                        width="100%"
                        height="500"
                        style="border:none;overflow:hidden"
                        scrolling="no"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                </div>

                <div class="updates-timeline" id="feed-ssg" style="display:none;">
                    <p class="timeline-title">EVSU DC SSG</p>
                    <iframe
                        src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fevsudcssg&tabs=timeline&width=680&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
                        width="100%"
                        height="500"
                        style="border:none;overflow:hidden"
                        scrolling="no"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                </div>

                <div class="updates-timeline" id="feed-intel" style="display:none;">
                    <p class="timeline-title">EVSU Intel Page</p>
                    <iframe
                        src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fprofile.php%3Fid%3D61566344713183&tabs=timeline&width=680&height=500&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId"
                        width="100%"
                        height="500"
                        style="border:none;overflow:hidden"
                        scrolling="no"
                        frameborder="0"
                        allowfullscreen="true"
                        allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    (function() {
        var tabs = document.querySelectorAll('.updates-tab');
        var feeds = {
            campus: document.getElementById('feed-campus'),
            ssg: document.getElementById('feed-ssg'),
            intel: document.getElementById('feed-intel')
        };

        tabs.forEach(function(tab) {
            tab.addEventListener('click', function() {
                var target = this.getAttribute('data-feed');

                tabs.forEach(function(t) { t.classList.remove('active'); });
                this.classList.add('active');

                Object.keys(feeds).forEach(function(key) {
                    feeds[key].style.display = (key === target) ? 'block' : 'none';
                });
            });
        });
    })();
</script>