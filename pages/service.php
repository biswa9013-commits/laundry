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
    nav a:nth-child(2) {
        color: #128b8d;
    }

    .heading {
        text-align: center;
        padding: 46px 15px 24px;
    }

    .heading h1 {
        font-size: 38px;
        letter-spacing: -1px;
        margin: 11px 0 7px;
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

    .service-list {
        max-width: 850px;
        margin: 0 auto 50px;
        padding: 0 22px;
    }

    .service-intro {
        max-width: 760px;
        margin: 0 auto 20px;
        padding: 0 22px;
        color: #657175;
        font-size: 14px;
        line-height: 1.7;
        text-align: center;
    }

    .service-row {
        display: grid;
        grid-template-columns: 145px 1fr auto;
        align-items: center;
        gap: 18px;
        background: white;
        border: 1px solid #e8e7e1;
        border-radius: 16px;
        margin-bottom: 12px;
        padding: 11px 17px 11px 11px;
        box-shadow: 0 7px 20px rgba(25, 45, 50, .05);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .service-row:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(25, 45, 50, .1);
    }

    .service-row img {
        width: 145px;
        height: 92px;
        object-fit: cover;
        border-radius: 9px;
    }

    .service-text h2 {
        font-size: 16px;
        margin-bottom: 7px;
    }

    .service-text p {
        color: #657175;
        font-size: 12px;
        line-height: 1.5;
    }

    .price {
        white-space: nowrap;
        background: #128b8d;
        color: white;
        border-radius: 20px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: bold;
    }

    .service-note,
    .service-cta {
        border-radius: 17px;
        margin-top: 20px;
        padding: 22px;
    }

    .service-note {
        background: #e9f5f1;
        color: #526064;
        font-size: 13px;
        line-height: 1.7;
    }

    .service-note h2 {
        color: #172238;
        font-size: 17px;
        margin-bottom: 8px;
    }

    .service-cta {
        background: #142d35;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
    }

    .service-cta p {
        color: #d1dddd;
        font-size: 13px;
        line-height: 1.6;
        margin-top: 6px;
    }

    .service-cta a {
        flex: 0 0 auto;
        background: #128b8d;
        color: white;
        text-decoration: none;
        border-radius: 20px;
        padding: 10px 16px;
        font-size: 13px;
    }

    .service-guide {
        max-width: 850px;
        margin: 0 auto 50px;
        padding: 0 22px;
    }

    .guide-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
    }

    .guide-card {
        background: white;
        border: 1px solid #e8e7e1;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 7px 20px rgba(25, 45, 50, .04);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .guide-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(25, 45, 50, .09);
    }

    .guide-card h2 {
        color: #128b8d;
        font-size: 15px;
        margin-bottom: 8px;
    }

    .guide-card p {
        color: #657175;
        font-size: 12px;
        line-height: 1.6;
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

        .guide-grid {
            grid-template-columns: 1fr;
        }

        .service-row {
            grid-template-columns: 105px 1fr;
        }

        .service-cta {
            align-items: flex-start;
            flex-direction: column;
        }

        .service-row img {
            width: 105px;
            height: 80px;
        }

        .price {
            grid-column: 2;
            justify-self: start;
        }

        .footer-inner {
            flex-direction: column;
        }
    }

    @media(max-width: 430px) {
        .service-row {
            grid-template-columns: 1fr;
        }

        .service-row img {
            width: 100%;
            height: 150px;
        }

        .price {
            grid-column: 1;
        }
    }
</style>

<main>
    <section class="heading">
        <span class="eyebrow">Fresh care for every load</span>
        <h1>Our Services</h1>
        <p>Quality Care for Every Fabric</p>
    </section>

    <p class="service-intro">Choose the care that suits your clothes and household linens. We handle each order with
        attention and can help you select the right service if you are unsure.</p>

    <section class="service-list">
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1604335399105-a0c585fd81a1?auto=format&fit=crop&w=500&q=80"
                alt="Fresh folded laundry">
            <div class="service-text">
                <h2>Wash &amp; Fold</h2>
                <p>Everyday laundry, washed, dried and folded with care.</p>
            </div>
            <div class="price">From ₹50 / kg</div>
        </div>
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1582735689369-4fe89db7114c?auto=format&fit=crop&w=500&q=80"
                alt="Ironing clothes">
            <div class="service-text">
                <h2>Ironing</h2>
                <p>Crisp, wrinkle-free clothes for any occasion.</p>
            </div>
            <div class="price">From ₹15 / item</div>
        </div>
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1523381210434-271e8be1f52b?auto=format&fit=crop&w=500&q=80"
                alt="Formal clothes">
            <div class="service-text">
                <h2>Dry Cleaning</h2>
                <p>Special care for delicate and dry-clean-only fabrics.</p>
            </div>
            <div class="price">From ₹120 / item</div>
        </div>
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=500&q=80"
                alt="White shirt">
            <div class="service-text">
                <h2>Stain Removal</h2>
                <p>Effective stain treatment for even the toughest spots.</p>
            </div>
            <div class="price">From ₹40 / item</div>
        </div>
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1584100936595-c0654b55a2e2?auto=format&fit=crop&w=500&q=80"
                alt="Clean bedding and towels">
            <div class="service-text">
                <h2>Bedding &amp; Linens</h2>
                <p>Keep your home fresh with our bedding and linen service.</p>
            </div>
            <div class="price">From ₹150 / item</div>
        </div>
        <div class="service-row">
            <img src="https://images.unsplash.com/photo-1517673132405-a56a62b18caf?auto=format&fit=crop&w=500&q=80"
                alt="Laundry service">
            <div class="service-text">
                <h2>Pricing &amp; Turnaround</h2>
                <p>Clear pricing and estimated delivery time are confirmed when you contact us.</p>
            </div>
            <div class="price">Ask for price</div>
        </div>

        <div class="service-note">
            <h2>A little more about your order</h2>
            <p>Prices shown are starting estimates and can vary by garment, fabric, and care requirements. We will
                confirm the service and expected turnaround with you before proceeding. Please point out delicate
                fabrics or stains when you contact us.</p>
        </div>

        <div class="service-cta">
            <div>
                <h2>Need help choosing?</h2>
                <p>Tell us what you would like cleaned and we will help you find the right option.</p>
            </div>
            <a href="/laundry/pages/contact.php">Contact FreshFold &nbsp; &rarr;</a>
        </div>
    </section>

    <section class="service-guide">
        <div class="guide-grid">
            <article class="guide-card">
                <h2>Before you send items</h2>
                <p>Check garment care labels and let us know about delicate fabrics, missing buttons, or other
                    concerns.</p>
            </article>
            <article class="guide-card">
                <h2>For stubborn stains</h2>
                <p>Point out stains and, if known, what caused them. Early details help us discuss suitable treatment
                    options.</p>
            </article>
            <article class="guide-card">
                <h2>Plan your turnaround</h2>
                <p>Timing can depend on the item and service selected. Contact us ahead of time to discuss your
                    preferred schedule.</p>
            </article>
        </div>
    </section>
</main>

<?php include '../includes/footer.php'; ?>