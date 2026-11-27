<?php include 'includes/header.php'; ?>

<style>
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, sans-serif;
        color: #172238;
        background: #f5f8f6;
    }

    .site-header {
        background: #fff;
        border-bottom: 1px solid #e8e8e4;
    }

    .nav-wrap {
        max-width: 1120px;
        margin: auto;
        padding: 15px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #172238;
        text-decoration: none;
        font-weight: bold;
        font-size: 20px;
    }

    .brand-mark {
        color: #128b8d;
        font-size: 25px;
    }

    .brand small {
        display: block;
        color: #7b8587;
        font-size: 9px;
        font-weight: normal;
        margin-top: 3px;
    }

    nav {
        display: flex;
        gap: 28px;
    }

    nav a {
        color: #253044;
        text-decoration: none;
        font-size: 14px;
    }

    /* nav a:hover,
    nav a:last-child {
        color: #128b8d;
    } */

    .hero {
        max-width: 1120px;
        margin: 42px auto 30px;
        padding: 0 24px;
    }

    .page-heading {
        text-align: center;
        margin-bottom: 24px;
    }

    .page-heading h1 {
        font-size: 40px;
        letter-spacing: -1.4px;
        margin: 10px 0 7px;
    }

    .page-heading p {
        color: #398184;
        font-size: 15px;
    }

    .eyebrow,
    .hero-label {
        display: inline-block;
        color: #128b8d;
        background: #e4f4ef;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .hero-banner {
        min-height: 330px;
        border-radius: 24px;
        overflow: hidden;
        display: flex;
        align-items: center;
        padding: 48px;
        box-shadow: 0 18px 45px rgba(20, 45, 53, .12);
        background: linear-gradient(90deg, rgba(221, 244, 239, .98) 0%, rgba(221, 244, 239, .91) 46%, rgba(221, 244, 239, .12) 100%), url('https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1400&q=85') center/cover;
    }

    .hero-copy {
        max-width: 470px;
    }

    .hero-copy h2 {
        font-size: 42px;
        line-height: 1.15;
        letter-spacing: -1px;
        margin: 15px 0 12px;
    }

    .hero-copy p {
        color: #46565a;
        line-height: 1.6;
        margin-bottom: 22px;
        font-size: 14px;
    }

    .btnnn {
        display: inline-block;
        background: #128b8d;
        color: white;
        text-decoration: none;
        padding: 12px 21px;
        border-radius: 22px;
        font-size: 13px;
        font-weight: bold;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .btnnn:hover {
        background: #0c7274;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 7px 16px rgba(18, 139, 141, .22);
    }

    .section {
        max-width: 1120px;
        margin: 30px auto;
        padding: 0 24px;
    }

    .section-title {
        font-size: 24px;
        margin-bottom: 15px;
        letter-spacing: -.4px;
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }

    .service-card {
        background: white;
        border: 1px solid #e3ebe7;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 8px 20px rgba(20, 45, 53, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .service-card:hover,
    .highlight-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(20, 45, 53, .1);
    }

    .service-card .symbol {
        display: grid;
        width: 46px;
        height: 46px;
        place-items: center;
        color: #128b8d;
        background: #e4f4ef;
        border-radius: 14px;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .service-card h3 {
        font-size: 16px;
        margin-bottom: 7px;
    }

    .service-card p {
        color: #687477;
        font-size: 12px;
        line-height: 1.5;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-top: 18px;
    }

    .info-card {
        background: white;
        border: 1px solid #e9e8e2;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 8px 20px rgba(20, 45, 53, .04);
    }

    .care-note {
        margin-top: 18px;
        padding: 20px;
        border-radius: 12px;
        background: #e9f5f1;
        color: #526064;
        font-size: 13px;
        line-height: 1.7;
    }

    .care-note h3 {
        color: #172238;
        font-size: 16px;
        margin-bottom: 7px;
    }

    .home-cta {
        margin-top: 18px;
        padding: 24px;
        border-radius: 18px;
        background: #142d35;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .home-cta p {
        color: #d1dddd;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 6px;
    }

    .home-cta a {
        flex: 0 0 auto;
    }

    .home-highlights {
        max-width: 1120px;
        margin: 30px auto;
        padding: 0 24px;
    }

    .highlight-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .highlight-card {
        background: white;
        border: 1px solid #e9e8e2;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 8px 20px rgba(20, 45, 53, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .highlight-card h3 {
        color: #128b8d;
        font-size: 16px;
        margin-bottom: 8px;
    }

    .highlight-card p {
        color: #687477;
        font-size: 13px;
        line-height: 1.6;
    }

    .info-card h3 {
        margin-bottom: 14px;
        font-size: 17px;
    }

    .steps {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        color: #526064;
        font-size: 13px;
    }

    .steps div {
        flex: 1;
    }

    .steps b {
        display: block;
        color: #128b8d;
        margin-bottom: 6px;
    }

    .site-footer {
        background: #142d35;
        color: white;
        margin-top: 45px;
        padding: 32px 24px 15px;
    }

    .footer-inner {
        max-width: 1072px;
        margin: auto;
        display: flex;
        justify-content: space-between;
        gap: 25px;
    }

    .footer-inner h2 {
        font-size: 19px;
        margin-bottom: 9px;
    }

    .footer-inner p {
        color: #d1dddd;
        font-size: 13px;
        line-height: 1.8;
    }

    .footer-bottom {
        max-width: 1072px;
        margin: 22px auto 0;
        border-top: 1px solid #456068;
        padding-top: 14px;
        text-align: center;
        color: #c5d1d2;
        font-size: 12px;
    }
    .show_btn{
        display: block;
        width: fit-content;
        padding: 10px;
        margin: 30px auto 0;
        background-color: #32828f;
        border-radius: 10px;
        color: #c5d1d2;
        text-decoration: none;
    }

    @media(max-width: 760px) {
        .nav-wrap {
            flex-direction: column;
        }

        nav {
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .hero-banner {
            min-height: 290px;
            padding: 28px;
            background-position: center;
        }

        .hero-copy h2 {
            font-size: 32px;
        }

        .page-heading h1 {
            font-size: 34px;
        }

        .service-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .highlight-grid {
            grid-template-columns: 1fr;
        }

        .footer-inner {
            flex-direction: column;
        }

        .home-cta {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media(max-width: 430px) {
        .service-grid {
            grid-template-columns: 1fr;
        }

        .page-heading h1 {
            font-size: 27px;
        }
    }
</style>

<main>
    <section class="hero">
        <div class="page-heading">
            <span class="eyebrow">FreshFold Laundry · Kolkata</span>
            <h1>FreshFold Laundry</h1>
            <p>Fresh Clothes. A Brighter You.</p>
        </div>
        <div class="hero-banner">
            <div class="hero-copy">
                <span class="hero-label">Laundry day, made easier</span>
                <h2>Fresh Clothes<br>Happier Days</h2>
                <p>Thoughtful laundry care for the clothes you live in, so you can spend less time sorting and more
                    time doing what matters.</p>
                <a href="/laundry/pages/contact.php" class="btnnn">Contact Us &nbsp; &rarr;</a>
            </div>
        </div>
    </section>

    <section class="section">
        <h2 class="section-title">Popular Services</h2>
        <div class="service-grid">
            <div class="service-card">
                <div class="symbol">♧</div>
                <h3>Wash &amp; Fold</h3>
                <p>Everyday laundry, fresh and clean.</p>
            </div>
            <div class="service-card">
                <div class="symbol">♨</div>
                <h3>Ironing</h3>
                <p>Crisp and wrinkle-free clothes.</p>
            </div>
            <div class="service-card">
                <div class="symbol">♙</div>
                <h3>Dry Cleaning</h3>
                <p>Special care for your best fabrics.</p>
            </div>
            <div class="service-card">
                <div class="symbol">✦</div>
                <h3>Stain Removal</h3>
                <p>Stubborn stains, gone for good.</p>
            </div>
        </div>

        <div class="info-grid">
            <div class="info-card">
                <h3>How It Works</h3>
                <div class="steps">
                    <div><b>1. Contact</b>Tell us what you need.</div>
                    <div><b>2. We Clean</b>We take care of your clothes.</div>
                    <div><b>3. Collect</b>Get your fresh laundry back.</div>
                </div>
            </div>
            <div class="info-card">
                <h3>Why Choose Us</h3>
                <div class="steps">
                    <div><b>✓</b>Quality service</div>
                    <div><b>✓</b>Fair pricing</div>
                    <div><b>✓</b>Careful handling</div>
                </div>
            </div>
        </div>

        <div class="care-note">
            <h3>Care that fits your routine</h3>
            <p>From daily essentials to delicate garments, we take time to understand the care each item needs. Let us
                know about special instructions when you get in touch, and we will help you choose the right service.</p>
        </div>

        <div class="home-cta">
            <div>
                <h3>Ready for a little more free time?</h3>
                <p>Explore our laundry options or send us a message to discuss your next order.</p>
            </div>
            <a href="/laundry/pages/service.php" class="btnnn">Explore Services &nbsp; &rarr;</a>
        </div>
    </section>

    <section class="home-highlights">
        <h2 class="section-title">Laundry care, made thoughtful</h2>
        <div class="highlight-grid">
            <article class="highlight-card">
                <h3>Everyday essentials</h3>
                <p>Keep shirts, daily outfits, and household basics ready for the week with convenient wash-and-fold
                    care.</p>
            </article>
            <article class="highlight-card">
                <h3>Attention to fabric</h3>
                <p>Share care-label guidance and special instructions so we can help match your items with an
                    appropriate service.</p>
            </article>
            <article class="highlight-card">
                <h3>Clear communication</h3>
                <p>Ask us about service options, estimated pricing, and turnaround before deciding what works for you.</p>
            </article>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>