<?php
require_once "access.php";
require_once "db.php";
$services = [
    [
        'id' => 'general',
        'name' => 'General Checkup',
        'icon' => '🩺',
        'image' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?w=900',
        'description' => 'Regular health checkups and medical consultation.'
    ],
    [
        'id' => 'cardiology',
        'name' => 'Heart Care',
        'icon' => '❤️',
        'image' => 'https://images.unsplash.com/photo-1628348068343-c6a848d2b6dd?w=900',
        'description' => 'Heart health examination and cardiovascular consultation.'
    ],
    [
        'id' => 'dental',
        'name' => 'Dental Care',
        'icon' => '🦷',
        'image' => 'https://images.unsplash.com/photo-1606811971618-4486d14f3f99?w=900',
        'description' => 'Dental examination and oral health care.'
    ],
    [
        'id' => 'pediatrics',
        'name' => 'Child Care',
        'icon' => '👶',
        'image' => 'https://images.unsplash.com/photo-1516627145497-ae6968895b74?w=900',
        'description' => 'Healthcare consultation and checkups for children.'
    ],
    [
        'id' => 'eye',
        'name' => 'Eye Care',
        'icon' => '👁️',
        'image' => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=900',
        'description' => 'Eye examination and vision consultation.'
    ],
    [
        'id' => 'orthopedic',
        'name' => 'Orthopedic Care',
        'icon' => '🦴',
        'image' => 'https://images.unsplash.com/photo-1530026405186-ed1f139313f8?w=900',
        'description' => 'Bone, joint and muscle health consultation.'
    ],
    [
        'id' => 'dermatology',
        'name' => 'Skin Care',
        'icon' => '✨',
        'image' => 'https://images.unsplash.com/photo-1616394584738-fc6e612e71b9?w=900',
        'description' => 'Skin examination and skincare consultation.'
    ],
    [
        'id' => 'emergency',
        'name' => 'Emergency Care',
        'icon' => '🚑',
        'image' => 'https://images.unsplash.com/photo-1584982751601-97dcc096659c?w=900',
        'description' => 'Urgent medical assessment and emergency care information.'
    ]
];

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Our Services | Healthcare Plus</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f6fafb;
    color: #172b4d;
}

a {
    text-decoration: none;
}

/* NAVBAR */

.navbar {
    background: #ffffff;
    padding: 18px 7%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    color: #172b4d;
}

.logo span {
    color: #12b89a;
}

.nav-links {
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}

.nav-links a {
    color: #52627a;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.nav-links a:hover,
.nav-links a.active {
    color: #12a98e;
}

/* HERO */

.hero {
    text-align: center;
    padding: 75px 20px;
    background: linear-gradient(120deg, #e5f8f4, #f0f4ff);
}

.hero-label {
    color: #12a98e;
    font-size: 13px;
    font-weight: bold;
    letter-spacing: 2px;
}

.hero h1 {
    font-size: 42px;
    margin: 17px 0;
}

.hero h1 span {
    color: #12b89a;
}

.hero p {
    color: #68788f;
    line-height: 1.8;
}

/* SERVICES */

.services-section {
    padding: 75px 7%;
}

.section-heading {
    text-align: center;
    margin-bottom: 45px;
}

.section-heading h2 {
    font-size: 32px;
    margin-bottom: 12px;
}

.section-heading h2 span {
    color: #12b89a;
}

.section-heading p {
    color: #78869a;
    font-size: 14px;
}

.services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}

.service-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid #eaf0f2;
    transition: 0.3s;
    color: #172b4d;
    display: block;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 14px 30px rgba(23,43,77,0.12);
}

.image-box {
    height: 190px;
    overflow: hidden;
}

.image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
    display: block;
}

.service-card:hover img {
    transform: scale(1.07);
}

.service-info {
    padding: 23px;
}

.service-icon {
    font-size: 28px;
    margin-bottom: 12px;
}

.service-info h3 {
    font-size: 19px;
    margin-bottom: 12px;
}

.service-info p {
    font-size: 13px;
    color: #78869a;
    line-height: 1.8;
    min-height: 48px;
}

.view-details {
    display: inline-block;
    margin-top: 18px;
    color: #12a98e;
    font-weight: bold;
    font-size: 13px;
}

/* CTA */

.cta {
    margin: 0 7% 70px;
    padding: 45px 25px;
    background: #e6f8f4;
    text-align: center;
    border-radius: 15px;
}

.cta h2 {
    margin-bottom: 12px;
}

.cta p {
    color: #68788f;
    margin-bottom: 22px;
}

.btn {
    display: inline-block;
    padding: 13px 25px;
    background: #12a98e;
    color: white;
    border-radius: 7px;
    font-weight: bold;
    transition: 0.3s;
}

.btn:hover {
    background: #087e70;
}

/* FOOTER */

.footer {
    background: #101f39;
    color: white;
    padding: 27px;
    text-align: center;
    font-size: 13px;
}

.footer span {
    color: #12b89a;
}

/* RESPONSIVE */

@media(max-width: 1050px) {
    .services-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media(max-width: 650px) {
    .navbar {
        flex-direction: column;
        gap: 18px;
    }

    .nav-links {
        justify-content: center;
        gap: 14px;
    }

    .services-grid {
        grid-template-columns: 1fr;
    }

    .hero h1 {
        font-size: 32px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->

<header class="navbar">

    <a href="index.php" class="logo">
        Healthcare <span>Plus.</span>
    </a>

    <nav class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php" class="active">Services</a>
        <a href="appointment.php">Appointment</a>
        <a href="contact.php">Contact</a>
        <a href="signup.php">Create Account</a>
        <a href="login.php">Login</a>
    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <span class="hero-label">OUR HEALTHCARE SERVICES</span>

    <h1>Explore Our <span>Services</span></h1>

    <p>
        We provide healthcare consultation and medical services
        to support your health and well-being.
    </p>

</section>

<!-- SERVICES -->

<section class="services-section">

    <div class="section-heading">
        <h2>Our Medical <span>Services</span></h2>
        <p>Choose a service to view complete information.</p>
    </div>

    <div class="services-grid">

        <?php foreach($services as $service): ?>

        <a class="service-card"
           href="service-details.php?service=<?php echo urlencode($service['id']); ?>">

            <div class="image-box">
                <img
                    src="<?php echo e($service['image']); ?>"
                    alt="<?php echo e($service['name']); ?>"
                    loading="lazy"
                >
            </div>

            <div class="service-info">

                <div class="service-icon">
                    <?php echo e($service['icon']); ?>
                </div>

                <h3><?php echo e($service['name']); ?></h3>

                <p><?php echo e($service['description']); ?></p>

                <span class="view-details">View Details →</span>

            </div>

        </a>

        <?php endforeach; ?>

    </div>

</section>

<!-- CTA -->

<section class="cta">

    <h2>Need a Medical Consultation?</h2>

    <p>Book an appointment with our healthcare team.</p>

    <a href="appointment.php" class="btn">
        Book Appointment →
    </a>

</section>

<!-- FOOTER -->

<footer class="footer">
    © 2026 Healthcare <span>Plus.</span> All Rights Reserved.
</footer>

<?php include_once __DIR__ . '/chatbot-widget.php'; ?>

</body>
</html>