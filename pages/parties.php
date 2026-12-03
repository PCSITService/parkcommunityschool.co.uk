<?php
$pageTitle = 'Park Community School | Community and Services';
include('../partials/header.php');
?>

<link rel="stylesheet" type="text/css" href="slick/slick.css"/>
<link rel="stylesheet" type="text/css" href="slick/slick-theme.css"/>

<style>
    /* Modern CSS Variables */
    :root {
        --primary-green: #a3cd41;
        --primary-orange: #f08a24;
        --primary-blue: #38bdf8;
        --dark-bg: #1e293b;
        --light-gray: #f8fafc;
        --text-dark: #1e293b;
        --text-light: #64748b;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        --border-radius: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Intro section */
    .intro-section {
        background: white;
        padding: 4rem 0;
    }

    .intro-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .intro-content h2 {
        font-size: 2.5rem;
        color: var(--text-dark);
        margin-bottom: 2rem;
        font-weight: 700;
    }

    .intro-content p {
        font-size: 1.1rem;
        color: var(--text-light);
        margin-bottom: 1.5rem;
        line-height: 1.7;
    }

    .intro-video {
        position: relative;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .intro-video iframe {
        width: 100%;
        height: 300px;
    }

    /* Section headers */
    .section-header {
        text-align: center;
        margin-bottom: 4rem;
    }

    .section-title {
        font-size: 2.8rem;
        color: var(--text-dark);
        margin-bottom: 1rem;
        font-weight: 700;
        position: relative;
        display: inline-block;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--primary-green), var(--primary-orange));
        border-radius: 2px;
    }

    .section-subtitle {
        font-size: 1.2rem;
        color: var(--text-light);
        max-width: 600px;
        margin: 1.5rem auto 0;
    }

    /* Facilities section */
    .facilities-section {
        background: var(--light-gray);
        padding: 5rem 0;
    }

    .facilities-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
        align-items: center;
    }

    .facilities-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .facilities-list li {
        padding: 1rem 0;
        border-bottom: 1px solid #e2e8f0;
        position: relative;
        padding-left: 3rem;
        font-size: 1.1rem;
        color: var(--text-dark);
    }

    .facilities-list li::before {
        content: '✓';
        position: absolute;
        left: 0;
        top: 1rem;
        color: var(--primary-green);
        font-weight: bold;
        font-size: 1.5rem;
    }

    .facilities-list li a {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 600;
    }

    .facilities-list li a:hover {
        text-decoration: underline;
    }

    .facilities-image {
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-lg);
    }

    .facilities-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .facilities-image:hover img {
        transform: scale(1.05);
    }

    /* Party packages grid */
    .packages-section {
        background: white;
        padding: 5rem 0;
    }

    .packages-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
    }

    .package-card {
        background: white;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
        cursor: pointer;
        text-decoration: none;
        color: inherit;
        border: 2px solid transparent;
    }

    .package-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-xl);
        border-color: var(--primary-green);
        text-decoration: none;
        color: inherit;
    }

    .package-image {
        width: 100%;
        height: 200px;
        overflow: hidden;
    }

    .package-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .package-card:hover .package-image img {
        transform: scale(1.1);
    }

    .package-content {
        padding: 1.5rem;
    }

    .package-title {
        font-size: 1.3rem;
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 0.5rem;
    }

    .package-description {
        color: var(--text-light);
        font-size: 0.9rem;
        margin-bottom: 1rem;
    }

    .package-cta {
        display: inline-flex;
        align-items: center;
        color: var(--primary-blue);
        font-weight: 600;
        text-decoration: none;
    }

    .package-cta i {
        margin-left: 0.5rem;
        transition: var(--transition);
    }

    .package-card:hover .package-cta i {
        transform: translateX(5px);
    }

    /* Info reveal boxes */
    .reveal {
        border-radius: var(--border-radius);
    }

    /* Wedding section */
    .wedding-section {
        background: var(--light-gray);
        padding: 5rem 0;
    }

    .wedding-intro {
        text-align: center;
        margin-bottom: 3rem;
    }

    .wedding-intro p {
        font-size: 1.1rem;
        color: var(--text-light);
        max-width: 800px;
        margin: 0 auto 1.5rem;
        line-height: 1.7;
    }

    .wedding-slider {
        margin: 3rem 0;
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--shadow-xl);
    }

    .wedding-slider img {
        width: 100%;
        height: 400px;
        object-fit: cover;
    }

    /* Contact section */
    .contact-section {
        background: var(--dark-bg);
        color: white;
        padding: 5rem 0;
    }

    .contact-section .section-title {
        color: white;
    }

    .contact-section .section-subtitle {
        color: rgba(255,255,255,0.8);
    }

    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 4rem;
    }

    .contact-card {
        background: rgba(255, 255, 255, 0.1);
        padding: 2rem;
        border-radius: var(--border-radius);
        backdrop-filter: blur(10px);
    }

    .contact-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1.5rem;
        color: white;
    }

    .contact-hours {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .hours-block h5 {
        color: var(--primary-green);
        font-weight: 600;
        margin-bottom: 0.5rem;
    }

    .hours-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .hours-list li {
        color: rgba(255, 255, 255, 0.8);
        margin-bottom: 0.25rem;
    }

    .contact-info {
        margin-top: 2rem;
    }

    .contact-item {
        display: flex;
        align-items: center;
        margin-bottom: 1rem;
    }

    .contact-item i {
        color: var(--primary-green);
        margin-right: 1rem;
        width: 20px;
    }

    .contact-item a {
        color: white;
        text-decoration: none;
    }

    .contact-item a:hover {
        color: var(--primary-green);
    }

    /* CTA Buttons */
    .cta-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, var(--primary-green), var(--primary-orange));
        color: white;
        padding: 1rem 2rem;
        border-radius: 50px;
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: var(--shadow-md);
        margin: 0.5rem;
    }

    .cta-button:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
        text-decoration: none;
        color: white;
    }

    .cta-button.secondary {
        background: white;
        color: var(--text-dark);
    }

    .cta-button.secondary:hover {
        color: var(--text-dark);
    }

    .cta-center {
        text-align: center;
        margin: 3rem 0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .intro-grid,
        .facilities-grid,
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .packages-grid {
            grid-template-columns: 1fr;
        }

        .section-title {
            font-size: 2.2rem;
        }

        .contact-hours {
            grid-template-columns: 1fr;
        }

        .intro-content h2 {
            font-size: 2rem;
        }
    }

    /* Animation keyframes */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-in {
        animation: fadeInUp 0.6s ease-out;
    }

    /* Custom slick slider styles */
    .slick-dots {
        bottom: -50px;
    }

    .slick-dots li button:before {
        color: var(--primary-green);
        font-size: 12px;
    }

    .slick-dots li.slick-active button:before {
        color: var(--primary-orange);
    }
</style>

<!-- Change page name to "Parties at Park" --> 


<!-- INTRO SECTION -->

<section class="intro-section">
    <div class="grid-container">
        <div class="intro-grid">
            <div class="intro-content">
                <h2>Parties at Park Community School</h2>
                <p>Our community department provides a range of party package options to suit every child. Our set party packages are available to book on either a Saturday or Sunday for a set 2-hour time slot.</p>
                <p>We also have a range of facilities on offer as spaces which allows you to hire in your own entertainment to bring your vision to life. </p>
                <div class="cta-center">
                    <a href="../assets/community/Party Leaflet October 26.pdf" target="_blank" class="cta-button">
                        <i class="fas fa-download"></i>
                        Download Price List
                    </a>
                </div>
            </div>
            <div class="intro-video">
                <iframe src="https://player.vimeo.com/video/299177303" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>

<!-- Use on the New Faciliies page --> 

<!--<section class="intro-section">
    <div class="grid-container">
        <div class="intro-grid">
            <div class="intro-content">
                <h2>Exceptional Facilities, Outstanding Service</h2>
                <p>Our Community & Services Department provides a comprehensive range of activities and facilities for students and the wider community.</p>
                <p>From intimate gatherings to large celebrations, we're open evenings until 10pm, weekends, and holidays to accommodate your needs.</p>
                <div class="cta-center">
                    <a href="../assets/community/Facilities Leaflet.pdf" target="_blank" class="cta-button">
                        <i class="fas fa-download"></i>
                        Download Price List
                    </a>
                </div>
            </div>
            <div class="intro-video">
                <iframe src="https://player.vimeo.com/video/299177303" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
            </div>
        </div>
    </div>
</section>-->

<!-- FACILITIES SECTION -->
<!--<section class="facilities-section">
    <div class="grid-container">
        <div class="section-header">
            <h2 class="section-title">World-Class Facilities</h2>
            <p class="section-subtitle">State-of-the-art venues and equipment to make your event unforgettable</p>
        </div>
        <div class="facilities-grid">
            <div>
                <ul class="facilities-list">
                    <li>Theatre - seating 245 guests</li>
                    <li>Lecture Theatre - seating 180 guests</li>
                    <li>3G FIFA accredited Synthetic Turf Pitch (STP)</li>
                    <li>4 Badminton court sized Sports Hall</li>
                    <li><a href="suite.php">Professional Media Suite</a></li>
                    <li><a href="dickinson-centre.php">Dickinson Centre</a> - conference and training venue</li>
                    <li><a href="nursery.php">On-site Nursery and Pre-school</a></li>
                    <li>Variety of room sizes and outdoor spaces available</li>
                </ul>
            </div>
            <div class="facilities-image">
                <img src="/images/community/community-03.jpg" alt="Park Community School Facilities">
            </div>
        </div>
    </div>
</section>-->

<!-- PARTY PACKAGES SECTION -->
<section class="packages-section">
    <div class="grid-container">
        <div class="section-header">
            <h2 class="section-title">Children's Party Packages</h2>
            <p class="section-subtitle">Magical celebrations that create lasting memories for your little ones</p>
        </div>

        <!-- Inflatable Play zone Section -->

        <div class="packages-grid">
            <div class="package-card" data-open="pty-BouncyCastle">
                <div class="package-image">
                    <img src="/images/community/PlayZone.jpg" alt="Inflatable Play zone">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Inflatable Play zone</h3>
                    <p class="package-description">Perfect combination for younger children to play safely</p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <!-- Info Reveal Section for Inflatable Play zone -->
            <div class="reveal large" id="pty-BouncyCastle" data-reveal>
                <h3>Inflatable Play zone & Soft Play</h3>
                <p>This party takes place in our Activity Studio close to reception. We supply a matted area for children to play with our toys and an inflatable playzone. This party is recommended for young children between 0-2.</p>
                <p></p>
                <h3>Includes</h3>
                <ul>
                    <li>Inflatable Playzone </li>
                    <li>A soft matted area with an assortment of soft toys for children to play with</li>
                    <li>We supply a variety of background music</li>
                    <li>2 tables covered with party coverings to sit 24 children</li>
                    <li>Hot water pots and water jugs available on request </li>
                </ul>
                <p></p>
                <h3>Limitations</h3>
                <ul>
                    <li>Children need to wear socks at all times and to remove glasses and jewellery for everyone's safety </li>
                    <li>Package is not recommended for children above the age of 2</li>
                    <li>No popcorn or candy floss machines</li>
                </ul>
                <p></p>
                <h3>Available Days & Times</h3>
                <ul>
                    <li>Saturdays Sundays 10:00 - 12:00 & 13:00 - 15:00</li>
                </ul>
                <p><b>Two hours includes setting up and clearing away.</b></p>

                <img src="/images/community/PlayZone.jpg" alt="Inflatable Play zone">

                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Bouncy Castle & Soft Play Section -->

            <div class="package-card" data-open="pty-SoftPlay">
                <div class="package-image">
                    <img src="/images/community/softplay.jpg" alt="Bouncy Castle & Soft Play">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Bouncy Castle & Soft Play</h3>
                    <p class="package-description">Perfect combination for younger children to play safely</p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <!-- Info Reveal Section for Bouncy Castle & Soft Play -->
            <div class="reveal large" id="pty-SoftPlay" data-reveal>
                <h3>Bouncy Castle & Soft Play</h3>
                <p>This party takes place in our Activity Studio close to reception. We supply a matted area for children to play with our toys and bouncy castle. This party is recommended for young children aged between 0-4.</p>
                <p></p>
                <h3>Includes</h3>
                <ul>
                    <li>Bouncy Castle</li>
                    <li>A soft matted area with an assortment of soft toys for children to play with</li>
                    <li>We supply a variety of background music</li>
                    <li>2 tables covered with party coverings to sit 24 children</li>
                    <li>Hot water pots and water jugs available on request </li>
                </ul>
                <p></p>
                <h3>Limitations</h3>
                <ul>
                    <li>Children need to wear socks at all times and to remove glasses and jewellery for everyone's safety </li>
                    <li>Children above the age of 4 are not permitted on the bouncy castle due to safety restrictions</li>
                    <li>No popcorn or candy floss machines</li>
                </ul>
                <p></p>
                <h3>Available Days & Times</h3>
                <ul>
                    <li>Saturdays Sundays 10:00 - 12:00 & 13:00 - 15:00</li>
                </ul>
                <p><b>Two hours includes setting up and clearing away.</b></p>

                <img src="/images/community/BouncyCastle_SoftPlay.png" alt="Bouncy Castle & Soft Play">

                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Assault Course & Bouncy Castle Section -->

            <div class="package-card" data-open="pty-AssaultCourse">
                <div class="package-image">
                    <img src="/images/community/assultcoursefview.jpg" alt="Assault Course & Bouncy Castle">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Assault Course & Bouncy Castle</h3>
                    <p class="package-description">Action-packed adventure for energetic party-goers</p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <!-- Info Reveal Section for Assault Course & Bouncy Castle -->
            <div class="reveal large" id="pty-AssaultCourse" data-reveal>
                <h3>Assault Course & Bouncy Castle</h3>
                <p>Assault Course and Bouncy Castle Party Package is held in the Sports Hall. This is amazing value with a 2 piece assault course and a large bouncy castle.</p>
                <p></p>
                <h3>Includes</h3>
                <ul>
                    <li>Assault Course</li>
                    <li>1 Bouncy Castle</li>
                    <li>We supply a variety of background music</li>
                    <li>2 tables covered with party coverings to sit 24 children</li>
                    <li>Hot water pots and water jugs available on request </li>
                    <li>Party host can bring their own food and it can be eaten in the sports hall</li>
                </ul>
                <p></p>
                <h3>Limitations</h3>
                <ul>
                    <li>Minimum age of 6 years</li>
                    <li>Maximum attending of 20 children</li>
                    <li>Children need to wear socks at all times and to remove glasses and jewellery for everyone's safety</li>
                    <li>Bouncy castle can have 8 children at a time up to the height of 1.65metres</li>
                    <li>No popcorn or candy floss machines</li>
                </ul>
                <p></p>
                <h3>Available Days & Times</h3>
                <ul>
                    <li>Saturdays Sundays 10:30 - 12:30 & 13:30 - 15:30</li>
                </ul>
                <p><b>Two hours includes setting up and clearing away.</b></p>

                <img src="/images/community/AssaltCorurse.jpg" alt="Bouncy Castle & Soft Play">

                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Treasure Hunt Play n' Slide Section -->

            <div class="package-card" data-open="pty-TreasureHunt">
                <div class="package-image">
                    <img src="/images/community/treasurehunt.jpg" alt="Treasure Hunt Play">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Treasure Hunt Play n' Slide</h3>
                    <p class="package-description">Interactive treasure hunt with slides and bouncy castle fun</p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <!-- Info Reveal Section for Treasure Hunt Play n' Slide -->
            <div class="reveal large" id="pty-TreasureHunt" data-reveal>
                <h3>Treasure Hunt Play n' Slide</h3>
                <p>This party takes place in our theatre and includes an inflatable with a huge variety of obstacles, objects and a fantastic slide. It is incredibly safe vibrantly coloured in a pirate theme with a matching bouncy castle.</p>
                <p></p>
                <h3>Includes</h3>
                <ul>
                    <li>1 Inflatable Obstacle/Assault Course with slide.</li>
                    <li>1 Bouncy Castle</li>
                    <li>We supply a variety of background music</li>
                    <li>2 tables covered with party coverings to sit 24 children</li>
                    <li>Hot water pots and water jugs available on request </li>
                    <li>Party host can bring their own food.</li>
                </ul>
                <p></p>
                <h3>Limitations</h3>
                <ul>
                    <li>Minimum age of 3 years</li>
                    <li>Maximum age of 8 years</li>
                    <li>Maximum attending of 20 children</li>
                    <li>Children need to wear socks at all times and to remove glasses and jewellery for everyone's safety</li>
                    <li>No popcorn or candy floss machines</li>
                </ul>
                <p></p>
                <h3>Available Days & Times</h3>
                <ul>
                    <li>Saturdays Sundays 10:00 - 12:00 & 13:00 - 15:00</li>
                </ul>
                <p><b>Two hours includes setting up and clearing away.</b></p>

                <img src="/images/community/tressureslide.jpg" alt="Bouncy Castle & Soft Play">

                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Party Venue Space Section -->

            <div class="package-card" data-open="pty-PartySpace">
                <div class="package-image">
                    <img src="/images/community/venuespace.jpg" alt="Party Venue Space">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Party Venue Space</h3>
                    <p class="package-description">Flexible indoor spaces perfect for any celebration</p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
            <!-- Info Reveal Section for Venue SpaceSection -->
            <div class="reveal large" id="pty-PartySpace" data-reveal>
                <ul>
                    <p></p>
                    <li><b>Please contact us for further details on the spaces we are able to offer.</b></li>
                </ul>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Party Food Section -->

            <div class="package-card" data-open="pty-Extras">
                <div class="package-image">
                    <img src="/images/community/optionalextras.jpg" alt="Optional Extras">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Party Food (Optional)</h3>
                    <p class="package-description"></p>
                    <span class="package-cta">Learn More <i class="fas fa-arrow-right"></i></span>
                </div>
            </div>
        </div>
            <!-- Info Reveal Section for Part Food Section -->
            <div class="reveal large" id="pty-Extras" data-reveal>
                <h3>Children's Cold Party Box</h3>
                <ul>
                    <li>For a minimum of 20 children. Food options can be selected from our menu.</li>
                </ul>
                <h3>Children's Hot Party Box</h3>
                <ul>
                    <li>For a minimum of 20 children. Food options can be selected from our menu.</li>
                </ul>
                <h3>Adult's Buffet Platter</h3>
                <ul>
                    <li>Mixed Selection buffet for 10 adults.</li>
                </ul>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
    </div>
</section>

<!-- WEDDING SECTION -->
<!-- Section Archived -->
<!--<section class="wedding-section">
    <div class="grid-container">
        <div class="section-header">
            <h2 class="section-title">Weddings at Park Community School</h2>
            <p class="section-subtitle">Unique, affordable wedding venue with exceptional flexibility</p>
        </div>
        
        <div class="wedding-intro">
            <p>We hold weddings at Park Community School to support our local community while raising essential funds for our students' benefit.</p>
            <p>Celebrating your wedding here gives you the affordability and flexibility to select rooms and facilities exactly how you want them.</p>
            <p>Choose from two stunning venues depending on your party size, with our largest space seating 250 guests, plus various optional extras to ensure you have the wedding of your dreams.</p>
        </div>

        <div class="wedding-slider homepage-slider">
            <div><img src="/images/community/wedding/weddings_at_park_table_2.jpg" alt="Elegant Wedding Table Setting"></div>
            <div><img src="/images/community/wedding/weddings_at_park_table_1.jpg" alt="Beautiful Wedding Reception"></div>
            <div><img src="/images/community/wedding/weddings_at_park_food_1.jpg" alt="Exquisite Wedding Catering"></div>
            <div><img src="/images/community/wedding/weddings_at_park_food_2.jpg" alt="Wedding Food Presentation"></div>
            <div><img src="/images/community/wedding/weddings_at_park_thrones.jpg" alt="Wedding Ceremony Setup"></div>
        </div>

        <div class="wedding-intro">
            <p>Our award-winning head chef will help plan your perfect menu - from intimate cold buffets to elegant three-course meals, from casual hog roasts to sophisticated barbecues. We provide everything from disposable service to full silver service with linen, cutlery, and glassware.</p>
            <p>We can even design and create your wedding cake! Our excellent bar serves wines, beers, ciders, soft drinks, and spirits, and we'll consult with you to ensure perfect refreshments for your guests.</p>
            <p>We highly recommend visiting Park Community School to experience our unique wedding venue firsthand - it truly has to be seen to be believed!</p>
        </div>

        <div class="cta-center">
            <a href="../assets/community/wedding_brochure.pdf" target="_blank" class="cta-button">
                <i class="fas fa-heart"></i>
                Wedding Brochure
            </a>
        </div>
    </div>
</section>-->

<!-- CONTACT SECTION -->
<section class="contact-section" id="contact">
    <div class="grid-container">
        <div class="section-header">
            <h2 class="section-title">Get In Touch</h2>
            <p></p>
        </div>
        <div class="contact-grid">
            <div class="contact-card">
                <h3 class="contact-title">Opening Hours</h3>
                <div class="contact-hours">
                    <div class="hours-block">
                        <h5>Office Hours</h5>
                        <ul class="hours-list">
                            <li>Monday - Friday: 8:30am - 5pm</li>
                        </ul>
                    </div>
                    <div class="hours-block">
                        <h5>Site Hours</h5>
                        <ul class="hours-list">
                            <li>Monday - Friday: 9am - 10pm</li>
                            <li>Saturday: 9am - 4pm</li>
                            <li>Sunday: 9am - 4pm</li>
                        </ul>
                    </div>
                </div>
                <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem;">* Closed Bank Holidays - please contact us for information</p>
            </div>

            <div class="contact-card">
                <h3 class="contact-title">Contact Information</h3>
                <div class="contact-info">
                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <span>02392 489 811</span>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <a href="mailto:bookings@pcs.hants.sch.uk">bookings@pcs.hants.sch.uk</a>
                    </div>
                    <div class="contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Park Community School<br>Leigh Park, Hampshire</span>
                    </div>
                </div>
                <div class="cta-center" style="margin-top: 2rem;">
                    <a href="tel:02392489811" class="cta-button secondary">
                        <i class="fas fa-phone"></i>
                        Call Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript" src="slick/slick.min.js"></script>
<script>
$(document).ready(function(){
    // Initialize slider
    $('.homepage-slider').slick({
        autoplay: true,
        autoplaySpeed: 4000,
        dots: true,
        fade: true,
        adaptiveHeight: true,
        pauseOnHover: true
    });

    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if(target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });

    // Intersection Observer for animations
    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        });

        document.querySelectorAll('.package-card').forEach(el => {
            observer.observe(el);
        });
    }
});
</script>

<?php include('../partials/footer.php'); ?>