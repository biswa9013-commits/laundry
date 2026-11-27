<?php include '../includes/header.php'; ?>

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

    nav a:hover,
    nav a:nth-child(3) {
        color: #128b8d;
    }

    .heading {
        text-align: center;
        padding: 46px 15px 27px;
    }

    .heading h1 {
        font-size: 38px;
        letter-spacing: -1px;
        margin: 11px 0 8px;
    }

    .heading p {
        color: #398184;
        font-size: 15px;
    }

    .eyebrow {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        background: #e4f4ef;
        color: #128b8d;
        font-size: 11px;
        font-weight: bold;
        letter-spacing: .8px;
        text-transform: uppercase;
    }

    .about-wrap {
        max-width: 1000px;
        margin: auto;
        padding: 0 24px 45px;
    }

    .about-hero {
        min-height: 270px;
        border-radius: 22px;
        padding: 42px;
        display: flex;
        align-items: center;
        box-shadow: 0 15px 36px rgba(20, 45, 53, .1);
        background: linear-gradient(90deg, rgba(222, 243, 238, .98), rgba(222, 243, 238, .82)), url('https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=1200&q=80') center/cover;
    }

    .about-hero div {
        max-width: 600px;
    }

    .about-hero h2 {
        font-size: 32px;
        letter-spacing: -.7px;
        margin-bottom: 12px;
    }

    .about-hero p {
        color: #526266;
        line-height: 1.7;
        font-size: 14px;
    }

    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
        margin-top: 20px;
    }

    .about-card {
        background: white;
        border: 1px solid #e9e8e2;
        border-radius: 17px;
        padding: 25px;
        box-shadow: 0 8px 20px rgba(20, 45, 53, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .about-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(20, 45, 53, .1);
    }

    .about-card h3 {
        color: #128b8d;
        margin-bottom: 11px;
        font-size: 18px;
    }

    .about-card p {
        color: #626e71;
        font-size: 14px;
        line-height: 1.7;
    }

    .about-promise {
        margin-top: 18px;
        padding: 24px;
        border-radius: 17px;
        background: #e9f5f1;
        border-left: 4px solid #128b8d;
    }

    .about-promise h2 {
        font-size: 18px;
        margin-bottom: 9px;
    }

    .about-promise p {
        color: #626e71;
        font-size: 14px;
        line-height: 1.7;
    }

    .about-cta {
        margin-top: 18px;
        padding: 22px 24px;
        border-radius: 18px;
        background: #142d35;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .about-cta p {
        color: #d1dddd;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 6px;
    }

    .about-cta a {
        flex: 0 0 auto;
        background: #128b8d;
        color: white;
        text-decoration: none;
        border-radius: 20px;
        padding: 10px 16px;
        font-size: 13px;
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

    @media(max-width: 760px) {
        .nav-wrap {
            flex-direction: column;
        }

        nav {
            gap: 16px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .content-grid {
            grid-template-columns: 1fr;
        }

        .footer-inner {
            flex-direction: column;
        }

        .about-cta {
            align-items: flex-start;
            flex-direction: column;
        }

        .about-hero {
            padding: 28px;
        }

        .about-hero h2 {
            font-size: 27px;
        }

        .heading h1 {
            font-size: 32px;
        }
    }
</style>

<main>
    <section class="heading">
        <span class="eyebrow">The people behind the fresh</span>
        <h1>About FreshFold</h1>
        <p>Clean Clothes. Brighter Days.</p>
    </section>

    <section class="about-wrap">
        <div class="about-hero">
            <div>
                <h2>Laundry care made simple</h2>
                <p>FreshFold Laundry is here to make your regular laundry easier. From everyday washing to special
                    fabric care, we treat every item with attention.</p>
            </div>
        </div>

        <div class="content-grid">
            <div class="about-card">
                <h3>Who We Are</h3>
                <p>FreshFold is a local laundry service concept focused on clean clothes, helpful service and fair
                    prices. We want customers to spend less time worrying about laundry and more time doing what matters
                    to them.</p>
            </div>
            <div class="about-card">
                <h3>Our Mission</h3>
                <p>Our aim is to provide dependable laundry care with careful handling, clear communication and a
                    convenient experience for every customer.</p>
            </div>
            <div class="about-card">
                <h3>What We Do</h3>
                <p>We offer wash and fold, ironing, dry cleaning, stain removal and bedding care for different clothing
                    and household fabric needs.</p>
            </div>
            <div class="about-card">
                <h3>Why Choose Us</h3>
                <p>We value quality work, reasonable pricing, careful fabric handling and friendly customer support.
                    Every order matters to us.</p>
            </div>
        </div>

        <div class="about-promise">
            <h2>Our promise to every customer</h2>
            <p>We believe good laundry care starts with listening. We aim to handle your items thoughtfully, explain
                available options clearly, and keep you informed about the service and timing before your order is
                processed. If an item needs special attention, tell us when you get in touch.</p>
        </div>

        <div class="about-cta">
            <div>
                <h2>Let us take laundry off your list</h2>
                <p>Explore our services or contact us with questions about your clothes and fabrics.</p>
            </div>
            <a href="/laundry/pages/service.php">View Services &nbsp; &rarr;</a>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>