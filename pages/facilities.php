<?php
$pageTitle = 'Park Community School | Facilities';
include('../partials/header.php');
?>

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
    /* Facilities page intro - centred, compact */
    .intro-section {
        padding: 4rem 0 1rem;
        background: linear-gradient(180deg, var(--light-gray) 0%, white 100%);
    }

    .intro-grid {
        grid-template-columns: 1fr;
        gap: 0;
        text-align: center;
    }

    .intro-content h2 {
        margin-bottom: 1.5rem;
    }

    .intro-content .cta-center {
        margin: 0;
    }

    .packages-section {
        padding-top: 3rem;
    }

    .section-header {
        margin-bottom: 3rem;
    }
</style>

<!-- INTRO SECTION -->
<section class="intro-section">
    <div class="grid-container">
        <div class="intro-grid">
            <div class="intro-content">
                <h2>Our Fantastic Facilities</h2>
                <div class="cta-center">
                    <a href="../assets/community/Facilities Leaflet.pdf" target="_blank" class="cta-button">
                        <i class="fas fa-download"></i>
                        Download Price List
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FACILITIES SECTION -->
<section class="packages-section">
    <div class="grid-container">
        <div class="section-header">
            <h2 class="section-title">Facilities to Hire</h2>
            <p class="section-subtitle">State-of-the-art venues and equipment to make your event unforgettable</p>
        </div>

        <div class="packages-grid">
            <!-- Theatre -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/kth.jpg" alt="Theatre">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Theatre</h3>
                    <p class="package-description">A fantastic venue for large clubs and rehearsals.</p>
                    <a class="package-cta" href="theatre.php">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Lecture Theatre -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/klt.jpg" alt="Lecture Theatre">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Lecture Theatre</h3>
                    <p class="package-description">Perfect for clubs and rehearsals.</p>
                    <a class="package-cta" data-open="fac-LectureTheatre">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Info Reveal Section for Lecture Theatre -->
            <div class="reveal large" id="fac-LectureTheatre" data-reveal>
                <h3>Lecture Theatre</h3>
                <p>The lecture theatre comprises up to 180 seats which can be set out in a variety of seating configurations allowing for a smaller audience and a larger floor area.</p>
                <p>Equipped with a surround sound system and projector which together deliver bright, crisp images and deep, immersive sound for that genuine cinematic experience.</p>
                <p>As a lecture theatre, the room is equipped with a bespoke lectern to which you can connect a wide variety of IT equipment.</p>
                <p>Perfect for clubs, cinema viewings, meeting room, lecture space, rehearsal room, and for live performance.</p>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Activity Studio -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/kas.jpg" alt="Activity Studio">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Activity Studio</h3>
                    <p class="package-description">Perfect for dance practice with a mirrored wall and soft rubber floor.</p>
                    <a class="package-cta" data-open="fac-ActivityStudio">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Info Reveal Section for Activity Studio -->
            <div class="reveal large" id="fac-ActivityStudio" data-reveal>
                <h3>Activity Studio</h3>
                <p>The Activity Studio features a cushioned floor, mirrors and a basic sound system. The dance floor is 12m wide by 10m deep and also has an extra 10m by 4m protective floor should you wish to have tap rehearsals/lessons in the space. An extra area behind the Dance Studio can extend the depth by a further 6m.</p>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Drama Studio -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/kds.jpg" alt="Drama Studio">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Drama Studio</h3>
                    <p class="package-description">Perfect for tap classes.</p>
                    <a class="package-cta" data-open="fac-DramaStudio">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Info Reveal Section for Drama Studio -->
            <div class="reveal large" id="fac-DramaStudio" data-reveal>
                <h3>Drama Studio</h3>
                <p>The Drama Studio is the stage area of the Main Theatre which is closed off by a semi-soundproof wall across the proscenium. Available as a class or rehearsal space the studio is equipped with lighting and sound equipment.</p>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- 3G Synthetic Turf Pitch -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/stp.jpg" alt="3G Synthetic Turf Pitch">
                </div>
                <div class="package-content">
                    <h3 class="package-title">3G Synthetic Turf Pitch</h3>
                    <p class="package-description">Suitable for all weathers and requirements.</p>
                    <a class="package-cta" data-open="fac-3GPitch">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Info Reveal Section for 3G Synthetic Turf Pitch -->
            <div class="reveal large" id="fac-3GPitch" data-reveal>
                <h3>3G Synthetic Turf Pitch</h3>
                <p>Whether it’s for regular training or a one-off match, our 3G pitch is suitable for all weather and requirements. The pitch is divided into thirds allowing for 7 and 11-a-side matches. Free car parking is provided just a 2-minute walk away from the pitch!</p>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Sports Hall -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/ksh.jpg" alt="Sports Hall">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Sports Hall</h3>
                    <p class="package-description">Perfect for any sports club.</p>
                    <a class="package-cta" data-open="fac-SportsHall">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            <!-- Info Reveal Section for Sports Hall -->
            <div class="reveal large" id="fac-SportsHall" data-reveal>
                <h3>Sports Hall</h3>
                <p>Our 4 Badminton court sized sports hall is perfect for any sports club from Football to Badminton. It Is line marked for Badminton, Basketball, Netball and 5-a side Football. </p>
                <button class="close-button" data-close aria-label="Close modal" type="button">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Media Suite -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/kms.jpg" alt="Media Suite">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Media Suite</h3>
                    <p class="package-description">A state-of-the-art recording facility and rehearsal room.</p>
                    <a class="package-cta" href="suite.php">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>

            <!-- Dickinson Centre -->
            <div class="package-card">
                <div class="package-image">
                    <img src="/images/community/facilities/dc.png" alt="Dickinson Centre">
                </div>
                <div class="package-content">
                    <h3 class="package-title">Dickinson Centre</h3>
                    <p class="package-description">A perfect conference and training venue.</p>
                    <a class="package-cta" href="dickinson-centre.php">Learn More <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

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

<script>
$(document).ready(function(){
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