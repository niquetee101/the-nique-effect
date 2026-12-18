<?php
require_once 'includes/auth.php';
include 'includes/header.php';
?>

<!-- SERVICES PAGE HEADER -->
<section class="service-intro">
    <div class="service-intro-content">
        <span class="pill-badge">THE NIQUE EFFECT COLLECTION</span>
        <h1>Find Your <span>Signature</span> Style.</h1>
        <p>
            From timeless braids to beautiful sew-ins,
            discover a style that makes you feel like you.
        </p>
        <div class="about-actions">
            <a href="contact.php" class="service-main-button">
                Enquire About a Style
            </a>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter hairstyles by category">
            <button type="button" class="filter-btn active" data-filter="all">All Styles</button>
            <button type="button" class="filter-btn" data-filter="braids">Braids &amp; Cornrows</button>
            <button type="button" class="filter-btn" data-filter="twists">Twists</button>
            <button type="button" class="filter-btn" data-filter="weaves">Sew-ins &amp; Weaves</button>
        </div>
    </div>

    <div class="service-intro-decoration" aria-hidden="true">
        <span>STYLE</span>
        <span>YOUR</span>
        <span>WAY.</span>
    </div>
</section>

<!-- HAIRSTYLE CATALOGUE -->
<section class="style-catalogue">

    <div class="catalogue-heading">
        <div>
            <span class="pill-badge">EXPLORE THE COLLECTION</span>
            <h2>Made for Your Next Look.</h2>
        </div>
        <p>
            Explore our hairstyle collection and
            find inspiration for your next appointment.

        </p>
    </div>

    <div class="style-grid">

        <!-- BOHO BRAIDS -->
        <article class="style-card" data-category="braids">
            <div class="style-photo">
                <img src="images/boho braids.jpg"
                     alt="Boho braids hairstyle">
                <span class="style-number">01</span>
            </div>
            <div class="style-info">
                <p class="style-category">BRAID COLLECTION</p>
                <h3>Boho Braids(With Curls) </h3>
                <p>
                    A beautiful braided style with soft,
                    flowing curls for a relaxed finish.
                </p>
                <a href="contact.php?style=Boho%20Braids" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

        <!-- KNOTLESS BRAIDS -->
        <article class="style-card" data-category="braids">
            <div class="style-photo">
                <img src="images/knotless-braids.jpg"
                     alt="Knotless braids hairstyle">
                <span class="style-number">02</span>
            </div>
            <div class="style-info">
                <p class="style-category">BRAID COLLECTION</p>
                <h3>Knotless Braids</h3>
                <p>
                    A versatile braided look with a smooth,
                    natural-looking finish.
                </p>
                <a href="contact.php?style=Knotless%20Braids" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

        <!-- BOX BRAIDS -->
        <article class="style-card" data-category="braids">
            <div class="style-photo">
                <img src="images/box braids.jpg"
                     alt="Classic box braids hairstyle">
                <span class="style-number">03</span>
            </div>
            <div class="style-info">
                <p class="style-category">BRAID COLLECTION</p>
                <h3>Box Braids</h3>
                <p>
                    A timeless protective hairstyle
                    that offers plenty of styling options.
                </p>
                <a href="contact.php?style=Box%20Braids" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

        <!-- TWISTS -->
        <article class="style-card" data-category="twists">
            <div class="style-photo">
                <img src="images/services twist.jpg"
                     alt="Protective twists hairstyle">
                <span class="style-number">04</span>
            </div>
            <div class="style-info">
                <p class="style-category">TWIST COLLECTION</p>
                <h3>Twists</h3>
                <p>
                    Stylish twists that create a beautiful
                    and versatile protective look.
                </p>
                <a href="contact.php?style=Twists" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

        <!-- SEW INS AND WEAVES -->
        <article class="style-card" data-category="weaves">
            <div class="style-photo">
                <img src="images/sew in.jpg"
                     alt="Sew-in weave hairstyle">
                <span class="style-number">05</span>
            </div>
            <div class="style-info">
                <p class="style-category">WEAVE COLLECTION</p>
                <h3>Sew-ins &amp; Weaves</h3>
                <p>
                    A range of sew-in styles for
                    different looks and occasions.
                </p>
                <a href="contact.php?style=Sew-ins%20%26%20Weaves" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

        <!-- STITCH BRAIDS -->
        <article class="style-card" data-category="braids">
            <div class="style-photo">
                <img src="images/stitch braids.jpg"
                     alt="Creative stitch braids hairstyle">
                <span class="style-number">06</span>
            </div>
            <div class="style-info">
                <p class="style-category">BRAID COLLECTION</p>
                <h3>Stitch Braids</h3>
                <p>
                    Neat, classic and creative braided
                    patterns with a stylish finish.
                </p>
                <a href="contact.php?style=Stitch%20Braids" class="style-link">Ask About This Style &rarr;</a>
            </div>
        </article>

    </div>
</section>

<!-- BOOKING SECTION -->
<section class="service-booking">
    <div>
        <span class="pill-badge pill-badge--light">LET'S CREATE YOUR LOOK</span>
        <h2>Your Next Hairstyle Starts Here.</h2>
        <p>
            Have a style in mind? Contact us to discuss
            your preferred look and appointment.
        </p>
    </div>

    <a href="contact.php" class="service-booking-button">
        Let's Talk Hair <span>&rarr;</span>
    </a>
</section>
<!-- LENGTH GUIDE & PRICE LIST SECTION -->
<section class="price-list-section" id="price-list">
    <div class="price-list-header">
        <span class="pill-badge">LENGTH &amp; PRICE GUIDE</span>
        <h2>Visual Length Chart &amp; Pricing</h2>
        <p>
            Use our length guide on the left to choose where you want your braids
            to fall, then check starting prices by style and length.
        </p>
    </div>

    <div class="length-price-layout">
        <!-- Visual Length Chart Card -->
        <div class="chart-card">
            <img src="images/chart.jpg" alt="Hair braid length guide from Neck to Calf">
            <p class="chart-caption">Braid Length Reference Guide</p>
        </div>

        <!-- Price Table -->
        <div class="price-table-wrapper">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Hairstyle</th>
                        <th>Shoulder / Armpit</th>
                        <th>Mid-Back</th>
                        <th>Waist / Hip</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>Boho Braids</strong>
                            <span class="price-sub">Includes curly pieces</span>
                        </td>
                        <td>$140</td>
                        <td>$170</td>
                        <td>$200</td>
                        <td><a href="contact.php?style=Boho%20Braids" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Knotless Braids</strong>
                            <span class="price-sub">Lightweight, tension-free</span>
                        </td>
                        <td>$120</td>
                        <td>$150</td>
                        <td>$180</td>
                        <td><a href="contact.php?style=Knotless%20Braids" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Box Braids</strong>
                            <span class="price-sub">Classic medium parting</span>
                        </td>
                        <td>$110</td>
                        <td>$140</td>
                        <td>$170</td>
                        <td><a href="contact.php?style=Box%20Braids" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Twists</strong>
                            <span class="price-sub">Protective twist styling</span>
                        </td>
                        <td>$115</td>
                        <td>$145</td>
                        <td>$175</td>
                        <td><a href="contact.php?style=Twists" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Sew-ins &amp; Weaves</strong>
                            <span class="price-sub">Leave-out or closure install</span>
                        </td>
                        <td>$100</td>
                        <td>$120</td>
                        <td>$140</td>
                        <td><a href="contact.php?style=Sew-ins%20%26%20Weaves" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                    <tr>
                        <td>
                            <strong>Cornrows</strong>
                            <span class="price-sub">Straight-backs or stitch designs</span>
                        </td>
                        <td>$65</td>
                        <td>$85</td>
                        <td>$105</td>
                        <td><a href="contact.php?style=Cornrows" class="table-enquire-btn">Enquire</a></td>
                    </tr>
                </tbody>
            </table>
            <p class="price-note">
                * Tailbone, Classic Butt, Mid-thigh, Knee &amp; Calf lengths available upon request.
            </p>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>