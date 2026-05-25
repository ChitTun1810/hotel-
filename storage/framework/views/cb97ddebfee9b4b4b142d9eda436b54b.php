<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxeStay Hotel — Premium Accommodations</title>
    <meta name="description" content="Experience luxury like never before. Book your perfect room at LuxeStay Hotel with stunning views, world-class amenities, and unmatched hospitality.">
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

        /* ── NAVBAR ── */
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

        /* ── HERO ── */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #0d0d0d 0%, #1a1208 50%, #0d0d0d 100%);
            display: flex; align-items: center; justify-content: center;
            text-align: center; position: relative; overflow: hidden;
            padding: 2rem;
        }
        .hero::before {
            content: '';
            position: absolute; inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23c9a84c' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .hero-glow {
            position: absolute; width: 600px; height: 600px; border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,.12) 0%, transparent 70%);
            top: 50%; left: 50%; transform: translate(-50%, -50%);
            animation: pulse 4s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100%{transform:translate(-50%,-50%) scale(1);} 50%{transform:translate(-50%,-50%) scale(1.1);} }

        .hero-content { position: relative; z-index: 1; max-width: 760px; }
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
            font-size: clamp(2.8rem, 7vw, 5rem);
            font-weight: 700; line-height: 1.1;
            margin-bottom: 1.5rem; color: var(--white);
        }
        h1 em { color: var(--gold); font-style: normal; }
        .hero-sub {
            font-size: 1.1rem; color: var(--text-muted); max-width: 520px;
            margin: 0 auto 2.5rem; line-height: 1.7;
        }
        .hero-cta { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; }
        .btn-primary {
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--dark); padding: .9rem 2.5rem;
            border-radius: 2px; font-weight: 600; font-size: 1rem;
            text-decoration: none; border: none; cursor: pointer;
            transition: transform .2s, box-shadow .2s;
            box-shadow: 0 4px 20px rgba(201,168,76,.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(201,168,76,.5); }
        .btn-outline {
            background: transparent;
            color: var(--white); padding: .9rem 2.5rem;
            border-radius: 2px; font-weight: 500; font-size: 1rem;
            text-decoration: none; border: 1px solid rgba(255,255,255,.25);
            transition: border-color .2s, color .2s;
        }
        .btn-outline:hover { border-color: var(--gold); color: var(--gold); }

        /* hero stats */
        .hero-stats {
            display: flex; gap: 3rem; justify-content: center;
            margin-top: 4rem; padding-top: 3rem;
            border-top: 1px solid rgba(255,255,255,.08);
            flex-wrap: wrap;
        }
        .stat-item { text-align: center; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem; font-weight: 700; color: var(--gold);
        }
        .stat-label { font-size: .78rem; color: var(--text-muted); letter-spacing: 1.5px; text-transform: uppercase; margin-top: .25rem; }

        /* ── AMENITIES ── */
        .section { padding: 5rem 5%; }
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

        .amenities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem; max-width: 1100px; margin: 0 auto;
        }
        .amenity-card {
            background: var(--dark-2); border: 1px solid rgba(255,255,255,.06);
            border-radius: 8px; padding: 2rem 1.5rem;
            text-align: center; transition: border-color .3s, transform .3s;
        }
        .amenity-card:hover { border-color: var(--gold); transform: translateY(-4px); }
        .amenity-icon {
            width: 56px; height: 56px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(201,168,76,.15), rgba(201,168,76,.05));
            border: 1px solid rgba(201,168,76,.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem; font-size: 1.4rem; color: var(--gold);
        }
        .amenity-name { font-weight: 600; font-size: .95rem; color: var(--white); margin-bottom: .3rem; }
        .amenity-desc { font-size: .82rem; color: var(--text-muted); line-height: 1.5; }

        /* ── ROOMS ── */
        .rooms-section { background: var(--dark-2); padding: 5rem 5%; }
        .rooms-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem; max-width: 1200px; margin: 0 auto;
        }
        .room-card {
            background: var(--dark-3); border-radius: 10px; overflow: hidden;
            border: 1px solid rgba(255,255,255,.06);
            transition: transform .3s, box-shadow .3s, border-color .3s;
        }
        .room-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 50px rgba(0,0,0,.5);
            border-color: rgba(201,168,76,.3);
        }
        .room-image {
            height: 220px; position: relative; overflow: hidden;
            background: linear-gradient(135deg, #1a1208, #2a1f0a);
        }
        .room-image-placeholder {
            width: 100%; height: 100%;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            gap: .5rem;
        }
        .room-image-placeholder i { font-size: 3rem; color: var(--gold); opacity: .6; }
        .room-badge {
            position: absolute; top: 1rem; left: 1rem;
            background: var(--gold); color: var(--dark);
            font-size: .7rem; font-weight: 700;
            letter-spacing: 1px; text-transform: uppercase;
            padding: .3rem .8rem; border-radius: 2px;
        }
        .room-body { padding: 1.5rem; }
        .room-name {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem; font-weight: 600;
            color: var(--white); margin-bottom: .5rem;
        }
        .room-desc {
            font-size: .85rem; color: var(--text-muted);
            line-height: 1.6; margin-bottom: 1.2rem;
        }
        .room-meta {
            display: flex; gap: 1.2rem; margin-bottom: 1.5rem;
            font-size: .8rem; color: var(--text-muted);
        }
        .room-meta span { display: flex; align-items: center; gap: .4rem; }
        .room-meta i { color: var(--gold); }
        .room-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding-top: 1.2rem; border-top: 1px solid rgba(255,255,255,.06);
        }
        .room-price .amount {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem; font-weight: 700; color: var(--gold);
        }
        .room-price .per { font-size: .78rem; color: var(--text-muted); }
        .btn-book {
            background: transparent; color: var(--gold);
            border: 1px solid var(--gold); padding: .55rem 1.4rem;
            border-radius: 2px; font-size: .85rem; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: background .2s, color .2s;
        }
        .btn-book:hover { background: var(--gold); color: var(--dark); }

        /* Modal */
        .modal-overlay {
            display: none; position: fixed; inset: 0; z-index: 9999;
            background: rgba(0,0,0,.8); backdrop-filter: blur(4px);
            align-items: center; justify-content: center; padding: 1rem;
        }
        .modal-overlay.active { display: flex; }
        .modal {
            background: var(--dark-2); border: 1px solid rgba(201,168,76,.2);
            border-radius: 10px; width: 100%; max-width: 500px;
            max-height: 90vh; overflow-y: auto; animation: slideUp .3s ease;
        }
        @keyframes slideUp { from{transform:translateY(30px);opacity:0} to{transform:translateY(0);opacity:1} }
        .modal-header {
            padding: 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,.08);
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-header h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.4rem; color: var(--white);
        }
        .modal-close {
            background: none; border: none; color: var(--text-muted);
            font-size: 1.4rem; cursor: pointer; transition: color .2s;
        }
        .modal-close:hover { color: var(--white); }
        .modal-body { padding: 2rem; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label {
            display: block; font-size: .82rem; color: var(--text-muted);
            letter-spacing: .5px; margin-bottom: .5rem;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%; background: var(--dark-3);
            border: 1px solid rgba(255,255,255,.12); border-radius: 4px;
            padding: .75rem 1rem; color: var(--white); font-size: .9rem;
            font-family: 'Inter', sans-serif;
            transition: border-color .2s;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none; border-color: var(--gold);
        }
        .form-group select option { background: var(--dark-3); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .modal-price-summary {
            background: var(--dark-3); border-radius: 6px;
            padding: 1rem 1.2rem; margin-bottom: 1.5rem;
            border: 1px solid rgba(201,168,76,.15);
        }
        .modal-price-summary .price-line {
            display: flex; justify-content: space-between;
            font-size: .85rem; margin-bottom: .4rem;
        }
        .modal-price-summary .price-line.total {
            margin-top: .6rem; padding-top: .6rem;
            border-top: 1px solid rgba(255,255,255,.08);
            font-weight: 700; color: var(--gold); font-size: 1rem;
        }
        .btn-submit {
            width: 100%; background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--dark); padding: .9rem; border: none; border-radius: 4px;
            font-weight: 700; font-size: 1rem; cursor: pointer;
            transition: transform .2s, box-shadow .2s; font-family: 'Inter', sans-serif;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,.4); }

        /* ── FOOTER ── */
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
        .footer-copy { font-size: .82rem; color: var(--text-muted); text-align: center; }
        .footer-links { display: flex; gap: 1.5rem; }
        .footer-links a { color: var(--text-muted); text-decoration: none; font-size: .82rem; transition: color .2s; }
        .footer-links a:hover { color: var(--gold); }

        /* alert */
        .alert-success {
            background: rgba(34,197,94,.12); border: 1px solid rgba(34,197,94,.3);
            color: #4ade80; padding: 1rem 1.5rem; border-radius: 6px; margin-bottom: 1.5rem;
            display: flex; align-items: center; gap: .75rem; font-size: .9rem;
        }

        @media (max-width: 640px) {
            .hero-stats { gap: 1.5rem; }
            .form-row { grid-template-columns: 1fr; }
            .nav-links { gap: 1rem; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav id="navbar">
    <a href="<?php echo e(route('home')); ?>" class="logo">Luxe<span>Stay</span></a>
    <div class="nav-links">
        <a href="<?php echo e(route('about')); ?>">About</a>
        <a href="#rooms">Rooms</a>
        <a href="#amenities">Amenities</a>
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

<!-- HERO -->
<section class="hero">
    <div class="hero-glow"></div>
    <div class="hero-content">
        <div class="hero-tag">Welcome to Excellence</div>
        <h1>Where Luxury<br>Meets <em>Comfort</em></h1>
        <p class="hero-sub">
            Experience the pinnacle of hospitality at LuxeStay Hotel.
            Exceptional rooms, world-class service, and unforgettable memories await you.
        </p>
        <div class="hero-cta">
            <a href="#rooms" class="btn-primary">Explore Rooms</a>
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('register')); ?>" class="btn-outline">Book Now</a>
            <?php endif; ?>
        </div>
        <div class="hero-stats">
            <div class="stat-item"><div class="stat-num">150+</div><div class="stat-label">Luxury Rooms</div></div>
            <div class="stat-item"><div class="stat-num">98%</div><div class="stat-label">Guest Satisfaction</div></div>
            <div class="stat-item"><div class="stat-num">25+</div><div class="stat-label">Years Excellence</div></div>
            <div class="stat-item"><div class="stat-num">4.9★</div><div class="stat-label">Average Rating</div></div>
        </div>
    </div>
</section>

<!-- AMENITIES -->
<section class="section" id="amenities">
    <span class="section-tag">World Class</span>
    <h2 class="section-title">Hotel Amenities</h2>
    <p class="section-sub">Every detail crafted for your comfort and delight.</p>
    <div class="amenities-grid">
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-swimming-pool"></i></div>
            <div class="amenity-name">Infinity Pool</div>
            <div class="amenity-desc">Rooftop infinity pool with panoramic city views</div>
        </div>
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-spa"></i></div>
            <div class="amenity-name">Luxury Spa</div>
            <div class="amenity-desc">Full-service spa with expert therapists</div>
        </div>
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-utensils"></i></div>
            <div class="amenity-name">Fine Dining</div>
            <div class="amenity-desc">Award-winning restaurant with global cuisine</div>
        </div>
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-dumbbell"></i></div>
            <div class="amenity-name">Fitness Center</div>
            <div class="amenity-desc">State-of-the-art 24/7 fitness facility</div>
        </div>
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-wifi"></i></div>
            <div class="amenity-name">High-Speed Wi-Fi</div>
            <div class="amenity-desc">Complimentary gigabit Wi-Fi throughout</div>
        </div>
        <div class="amenity-card">
            <div class="amenity-icon"><i class="fas fa-concierge-bell"></i></div>
            <div class="amenity-name">24/7 Concierge</div>
            <div class="amenity-desc">Personalized assistance around the clock</div>
        </div>
    </div>
</section>

<!-- ROOMS -->
<section class="rooms-section" id="rooms">
    <span class="section-tag">Our Accommodations</span>
    <h2 class="section-title">Choose Your Room</h2>
    <p class="section-sub">From cozy singles to lavish presidential suites, find your perfect retreat.</p>

    <?php if(session('success')): ?>
        <div style="max-width:1200px;margin:0 auto 2rem;">
            <div class="alert-success"><i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?></div>
        </div>
    <?php endif; ?>

    <div class="rooms-grid">
        <?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="room-card">
            <div class="room-image">
                <div class="room-image-placeholder">
                    <?php if($room->type === 'suite'): ?>
                        <i class="fas fa-crown"></i>
                    <?php elseif($room->type === 'deluxe'): ?>
                        <i class="fas fa-star"></i>
                    <?php elseif($room->type === 'double'): ?>
                        <i class="fas fa-bed"></i>
                    <?php else: ?>
                        <i class="fas fa-moon"></i>
                    <?php endif; ?>
                </div>
                <div class="room-badge"><?php echo e(ucfirst($room->type)); ?></div>
            </div>
            <div class="room-body">
                <div class="room-name"><?php echo e($room->name); ?></div>
                <div class="room-desc"><?php echo e(Str::limit($room->description, 90)); ?></div>
                <div class="room-meta">
                    <span><i class="fas fa-users"></i> Up to <?php echo e($room->capacity); ?> guests</span>
                    <span><i class="fas fa-check-circle"></i> Available</span>
                </div>
                <div class="room-footer">
                    <div class="room-price">
                        <div class="amount">$<?php echo e(number_format($room->price_per_night, 0)); ?></div>
                        <div class="per">per night</div>
                    </div>
                    <?php if(auth()->guard()->check()): ?>
                        <button class="btn-book" onclick="openBookingModal(<?php echo e($room->id); ?>, '<?php echo e(addslashes($room->name)); ?>', <?php echo e($room->price_per_night); ?>, <?php echo e($room->capacity); ?>)">
                            Book Now
                        </button>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="btn-book">Book Now</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<!-- BOOKING MODAL -->
<?php if(auth()->guard()->check()): ?>
<div class="modal-overlay" id="bookingModal">
    <div class="modal">
        <div class="modal-header">
            <h3 id="modalRoomName">Book Room</h3>
            <button class="modal-close" onclick="closeBookingModal()"><i class="fas fa-times"></i></button>
        </div>
        <div class="modal-body">
            <form method="POST" action="<?php echo e(route('bookings.store')); ?>" id="bookingForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="room_id" id="modalRoomId">

                <div class="form-row">
                    <div class="form-group">
                        <label>Check-In Date</label>
                        <input type="date" name="check_in" id="checkIn" required min="<?php echo e(date('Y-m-d')); ?>" onchange="calcPrice()">
                    </div>
                    <div class="form-group">
                        <label>Check-Out Date</label>
                        <input type="date" name="check_out" id="checkOut" required min="<?php echo e(date('Y-m-d', strtotime('+1 day'))); ?>" onchange="calcPrice()">
                    </div>
                </div>

                <div class="form-group">
                    <label>Number of Guests</label>
                    <select name="guests" id="guestsSelect" required>
                        <option value="1">1 Guest</option>
                        <option value="2">2 Guests</option>
                        <option value="3">3 Guests</option>
                        <option value="4">4 Guests</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Special Requests (optional)</label>
                    <textarea name="notes" rows="2" placeholder="Any special requests or preferences..."></textarea>
                </div>

                <div class="modal-price-summary" id="priceSummary" style="display:none">
                    <div class="price-line">
                        <span id="priceBreakdown">–</span>
                        <span id="priceSubtotal">–</span>
                    </div>
                    <div class="price-line total">
                        <span>Total</span>
                        <span id="priceTotal">–</span>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-calendar-check"></i> Confirm Booking
                </button>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- FOOTER -->
<footer>
    <div class="footer-inner">
        <div class="footer-logo">LuxeStay</div>
        <div class="footer-copy">© <?php echo e(date('Y')); ?> LuxeStay Hotel. All rights reserved.</div>
        <div class="footer-links">
            <a href="<?php echo e(route('about')); ?>">About</a>
            <a href="#">Privacy</a>
            <a href="#">Terms</a>
            <a href="#">Contact</a>
        </div>
    </div>
</footer>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        document.getElementById('navbar').classList.toggle('scrolled', window.scrollY > 60);
    });

    // Booking Modal
    let currentPrice = 0;
    let currentCapacity = 2;

    function openBookingModal(roomId, roomName, price, capacity) {
        document.getElementById('modalRoomId').value = roomId;
        document.getElementById('modalRoomName').textContent = 'Book: ' + roomName;
        currentPrice = price;
        currentCapacity = capacity;

        // Update guest options
        const sel = document.getElementById('guestsSelect');
        sel.innerHTML = '';
        for (let i = 1; i <= capacity; i++) {
            sel.innerHTML += `<option value="${i}">${i} Guest${i>1?'s':''}</option>`;
        }

        document.getElementById('bookingModal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.remove('active');
        document.body.style.overflow = '';
        document.getElementById('priceSummary').style.display = 'none';
    }

    document.getElementById('bookingModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeBookingModal();
    });

    function calcPrice() {
        const ci = document.getElementById('checkIn').value;
        const co = document.getElementById('checkOut').value;
        if (!ci || !co) return;

        const nights = Math.round((new Date(co) - new Date(ci)) / 86400000);
        if (nights <= 0) return;

        const total = (currentPrice * nights).toFixed(2);
        document.getElementById('priceBreakdown').textContent = `$${currentPrice}/night × ${nights} night${nights>1?'s':''}`;
        document.getElementById('priceSubtotal').textContent = `$${total}`;
        document.getElementById('priceTotal').textContent = `$${total}`;
        document.getElementById('priceSummary').style.display = 'block';

        // Ensure checkout > checkin
        document.getElementById('checkOut').min = new Date(new Date(ci).getTime() + 86400000).toISOString().split('T')[0];
    }
</script>
</body>
</html>
<?php /**PATH /var/www/resources/views/home.blade.php ENDPATH**/ ?>