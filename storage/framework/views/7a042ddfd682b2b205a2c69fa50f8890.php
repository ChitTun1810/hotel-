<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us — LuxeStay Hotel</title>
    <meta name="description" content="Learn about LuxeStay Hotel's story, our commitment to excellence, and what makes us the premier destination for luxury accommodations.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --gold: #c9a84c;
            --gold-light: #e8c97e;
            --dark: #0d0d0d;
            --dark-2: #1a1a1a;
            --dark-3: #222;
            --text: #e8e8e8;
            --text-muted: #999;
            --white: #fff;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            color: var(--text);
            overflow-x: hidden;
        }

        nav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 999;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.2rem 5%;
            background: linear-gradient(to bottom, rgba(0,0,0,.85), transparent);
            backdrop-filter: blur(2px);
            transition: background .3s;
        }
        nav.scrolled { background: rgba(10,10,10,.95); }
        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700;
            color: var(--gold); letter-spacing: 1px;
            text-decoration: none;
        }
        .logo span { color: var(--white); }
        .nav-links { display: flex; align-items: center; gap: 1.8rem; }
        .nav-links a {
            color: var(--text); text-decoration: none;
            font-size: .9rem; font-weight: 500;
            letter-spacing: .5px; transition: color .2s;
        }
        .nav-links a:hover { color: var(--gold); }
        .btn-nav {
            background: var(--gold); color: var(--dark) !important;
            padding: .5rem 1.4rem; border-radius: 2px;
            font-weight: 600 !important; transition: background .2s, transform .1s !important;
        }
        .btn-nav:hover { background: var(--gold-light) !important; transform: translateY(-1px); }

        .hero {
            min-height: 60vh;
            background: linear-gradient(135deg, #0d0d0d 0%, #1a1208 50%, #0d0d0d 100%);
            display: flex; align-items: center; justify-content: center;
            text-align: center; position: relative;
            padding: 6rem 2rem 3rem;
        }
        .hero-content { max-width: 760px; }
        .hero-tag {
            display: inline-flex; align-items: center; gap: .5rem;
            color: var(--gold); font-size: .8rem; letter-spacing: 3px;
            text-transform: uppercase; font-weight: 600; margin-bottom: 1.5rem;
        }
        .hero-tag::before, .hero-tag::after {
            content: ''; display: block; width: 30px; height: 1px; background: var(--gold);
        }
        h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.5rem, 6vw, 4rem);
            font-weight: 700; line-height: 1.1;
            margin-bottom: 1.5rem; color: var(--white);
        }
        h1 em { color: var(--gold); font-style: normal; }
        .hero-sub {
            font-size: 1.1rem; color: var(--text-muted); max-width: 520px;
            margin: 0 auto 2rem; line-height: 1.7;
        }

        .section { padding: 5rem 5%; max-width: 1200px; margin: 0 auto; }
        .section-tag {
            display: block; text-align: center;
            color: var(--gold); font-size: .78rem;
            letter-spacing: 3px; text-transform: uppercase;
            font-weight: 600; margin-bottom: .75rem;
        }
        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 700; text-align: center;
            color: var(--white); margin-bottom: 1rem;
        }
        .section-sub {
            text-align: center; color: var(--text-muted);
            max-width: 520px; margin: 0 auto 3.5rem; line-height: 1.7;
        }

        .story-content {
            display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center;
        }
        @media (max-width: 768px) {
            .story-content { grid-template-columns: 1fr; }
        }
        .story-text h3 {
            font-family: 'Playfair Display', serif; font-size: 1.8rem;
            color: var(--white); margin-bottom: 1rem;
        }
        .story-text p {
            color: var(--text-muted); line-height: 1.8; margin-bottom: 1rem;
        }

        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem; margin-top: 4rem;
        }
        .stat-card {
            text-align: center; padding: 2rem; background: var(--dark-2);
            border: 1px solid rgba(255,255,255,.06); border-radius: 8px;
        }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem; font-weight: 700; color: var(--gold);
        }
        .stat-label { font-size: .85rem; color: var(--text-muted); margin-top: .5rem; }

        .values-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem; margin-top: 3rem;
        }
        .value-card {
            background: var(--dark-2); border: 1px solid rgba(255,255,255,.06);
            border-radius: 8px; padding: 2rem; text-align: center;
            transition: border-color .3s, transform .3s;
        }
        .value-card:hover { border-color: var(--gold); transform: translateY(-4px); }
        .value-icon {
            width: 60px; height: 60px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(201,168,76,.15), rgba(201,168,76,.05));
            border: 1px solid rgba(201,168,76,.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 1.4rem; color: var(--gold);
        }
        .value-name { font-weight: 600; font-size: 1.1rem; color: var(--white); margin-bottom: .5rem; }
        .value-desc { font-size: .9rem; color: var(--text-muted); line-height: 1.6; }

        footer {
            background: #080808; padding: 3rem 5% 2rem;
            border-top: 1px solid rgba(255,255,255,.06);
        }
        .footer-inner {
            max-width: 1200px; margin: 0 auto;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 1.5rem;
        }
        .footer-logo { font-family: 'Playfair Display', serif; font-size: 1.4rem; color: var(--gold); }
        .footer-copy { font-size: .82rem; color: var(--text-muted); }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links a { color: var(--text-muted); text-decoration: none; font-size: .82rem; transition: color .2s; }
        .footer-links a:hover { color: var(--gold); }

        @media (max-width: 640px) {
            .nav-links { gap: 1rem; }
        }
    </style>
</head>
<body>

<nav id="navbar">
    <a href="<?php echo e(route('home')); ?>" class="logo">Luxe<span>Stay</span></a>
    <div class="nav-links">
        <a href="<?php echo e(route('home')); ?>">Home</a>
        <a href="#story">Our Story</a>
        <a href="#values">Our Values</a>
        <?php if(auth()->guard()->check()): ?>
            <a href="<?php echo e(route('bookings.index')); ?>">My Bookings</a>
            <?php if(auth()->user()->isAdmin()): ?>
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-nav" style="background:#e74c3c">Admin</a>
            <?php endif; ?>
            <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
                <?php echo csrf_field(); ?>
                <button type="submit" style="background:none;border:none;color:#999;cursor:pointer;font-size:.9rem;font-weight:500;">Logout</button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">Log In</a>
            <a href="<?php echo e(route('register')); ?>" class="btn-nav">Register</a>
        <?php endif; ?>
    </div>
</nav>

<section class="hero">
    <div class="hero-content">
        <div class="hero-tag">Our Story</div>
        <h1>Since <em>1998</em><br>Creating Memories</h1>
        <p class="hero-sub">
            For over two decades, LuxeStay Hotel has been the premier destination for travelers
            seeking exceptional experiences and unparalleled hospitality.
        </p>
    </div>
</section>

<section class="section" id="story">
    <span class="section-tag">Who We Are</span>
    <h2 class="section-title">Our Story</h2>
    <p class="section-sub">A legacy of excellence in hospitality and service.</p>

    <div class="story-content">
        <div class="story-text">
            <h3>The Beginning</h3>
            <p>Founded in 1998 by the Martinez family, LuxeStay Hotel began as a boutique establishment with just 25 rooms. Our founders envisioned creating a sanctuary where travelers could experience the perfect blend of luxury and comfort.</p>
            <p>Over the years, we've grown into a renowned destination with over 150 rooms, while maintaining the intimate, personalized service that started it all.</p>
            <p>Today, we continue to uphold our founding principles: exceptional service, attention to detail, and creating unforgettable experiences for every guest.</p>
        </div>
        <div>
            <img src="data:image/svg+xml,%3Csvg width='500' height='350' xmlns='http://www.w3.org/2000/svg'%3E%3Crect fill='%231a1a1a' width='500' height='350'/%3E%3Ctext x='50%25' y='50%25' dominant-baseline='middle' text-anchor='middle' fill='%23c9a84c' font-family='serif' font-size='24'%3EHotel Exterior%3C/text%3E%3C/svg%3E" alt="Hotel" style="width:100%; border-radius:8px; border:1px solid rgba(255,255,255,.1);">
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-num">25+</div>
            <div class="stat-label">Years of Excellence</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">150+</div>
            <div class="stat-label">Luxury Rooms</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">50k+</div>
            <div class="stat-label">Happy Guests</div>
        </div>
        <div class="stat-card">
            <div class="stat-num">50+</div>
            <div class="stat-label">Awards Won</div>
        </div>
    </div>
</section>

<section class="section" id="values" style="background:var(--dark-2);">
    <span class="section-tag">What Drives Us</span>
    <h2 class="section-title">Our Values</h2>
    <p class="section-sub">The principles that guide every decision we make.</p>

    <div class="values-grid">
        <div class="value-card">
            <div class="value-icon"><i class="fas fa-heart"></i></div>
            <div class="value-name">Passion</div>
            <div class="value-desc">We are passionate about hospitality and dedicated to creating memorable experiences for every guest.</div>
        </div>
        <div class="value-card">
            <div class="value-icon"><i class="fas fa-shield-alt"></i></div>
            <div class="value-name">Integrity</div>
            <div class="value-desc">Honesty and transparency in all our dealings, building trust with guests and partners alike.</div>
        </div>
        <div class="value-card">
            <div class="value-icon"><i class="fas fa-star"></i></div>
            <div class="value-name">Excellence</div>
            <div class="value-desc">Striving for perfection in every detail, from room service to guest interactions.</div>
        </div>
    </div>
</section>

<footer>
    <div class="footer-inner">
        <div class="footer-logo">LuxeStay</div>
        <div class="footer-copy">© <?php echo e(date('Y')); ?> LuxeStay Hotel. All rights reserved.</div>
        <div class="footer-links">
            <a href="<?php echo e(route('home')); ?>">Home</a>
            <a href="<?php echo e(route('about')); ?>">About</a>
            <a href="#">Contact</a>
        </div>
    </div>
</footer>

<script>
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    });
</script>
</body>
</html><?php /**PATH /var/www/resources/views/about.blade.php ENDPATH**/ ?>