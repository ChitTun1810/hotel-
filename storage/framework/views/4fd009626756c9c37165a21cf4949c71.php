<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings — LuxeStay Hotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root { --gold:#c9a84c;--gold-light:#e8c97e;--dark:#0d0d0d;--dark-2:#1a1a1a;--dark-3:#222;--text:#e8e8e8;--muted:#999; }
        body { font-family:'Inter',sans-serif;background:var(--dark);color:var(--text);min-height:100vh; }

        nav {
            display:flex;align-items:center;justify-content:space-between;
            padding:1.2rem 5%;background:rgba(10,10,10,.95);
            border-bottom:1px solid rgba(255,255,255,.06);
        }
        .logo { font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--gold);text-decoration:none; }
        .logo span { color:#fff; }
        .nav-links { display:flex;align-items:center;gap:1.5rem; }
        .nav-links a { color:var(--text);text-decoration:none;font-size:.9rem;font-weight:500;transition:color .2s; }
        .nav-links a:hover { color:var(--gold); }
        .btn-sm-nav {
            background:var(--gold);color:var(--dark) !important;
            padding:.4rem 1.2rem;border-radius:2px;font-weight:600 !important;
        }

        .page-header {
            padding:3rem 5% 2rem;
            background:linear-gradient(135deg, #0d0d0d, #1a1208);
            border-bottom:1px solid rgba(201,168,76,.15);
        }
        .page-header h1 {
            font-family:'Playfair Display',serif;
            font-size:2rem;color:#fff;margin-bottom:.4rem;
        }
        .page-header p { color:var(--muted);font-size:.9rem; }

        .container { max-width:1000px;margin:0 auto;padding:2.5rem 5%; }

        .alert-success {
            background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);
            color:#4ade80;padding:1rem 1.5rem;border-radius:6px;margin-bottom:2rem;
            display:flex;align-items:center;gap:.75rem;
        }

        .bookings-empty {
            text-align:center;padding:4rem 2rem;
            background:var(--dark-2);border-radius:10px;
            border:1px solid rgba(255,255,255,.06);
        }
        .bookings-empty i { font-size:3.5rem;color:rgba(201,168,76,.3);margin-bottom:1.5rem;display:block; }
        .bookings-empty h3 { font-family:'Playfair Display',serif;color:#fff;margin-bottom:.75rem; }
        .bookings-empty p { color:var(--muted);margin-bottom:1.5rem; }

        .booking-card {
            background:var(--dark-2);border:1px solid rgba(255,255,255,.06);
            border-radius:10px;margin-bottom:1.5rem;overflow:hidden;
            transition:border-color .3s;
        }
        .booking-card:hover { border-color:rgba(201,168,76,.25); }
        .booking-card-header {
            display:flex;align-items:center;justify-content:space-between;
            padding:1.2rem 1.5rem;border-bottom:1px solid rgba(255,255,255,.06);
            flex-wrap:wrap;gap:.5rem;
        }
        .booking-id { font-size:.8rem;color:var(--muted);letter-spacing:.5px; }
        .booking-room {
            font-family:'Playfair Display',serif;
            font-size:1.1rem;color:#fff;font-weight:600;
        }
        .badge {
            padding:.35rem .85rem;border-radius:20px;font-size:.75rem;
            font-weight:600;letter-spacing:.5px;text-transform:uppercase;
        }
        .badge-pending { background:rgba(251,191,36,.15);color:#fbbf24;border:1px solid rgba(251,191,36,.3); }
        .badge-confirmed { background:rgba(34,197,94,.15);color:#4ade80;border:1px solid rgba(34,197,94,.3); }
        .badge-cancelled { background:rgba(239,68,68,.15);color:#f87171;border:1px solid rgba(239,68,68,.3); }

        .booking-card-body { padding:1.5rem;display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:1.2rem; }
        .booking-detail .label { font-size:.75rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:.3rem; }
        .booking-detail .value { font-size:.95rem;color:#fff;font-weight:500; }
        .booking-detail .value.price { color:var(--gold);font-family:'Playfair Display',serif;font-size:1.2rem; }

        .btn-gold {
            display:inline-flex;align-items:center;gap:.5rem;
            background:linear-gradient(135deg,var(--gold),var(--gold-light));
            color:var(--dark);padding:.7rem 1.8rem;border-radius:2px;
            font-weight:600;text-decoration:none;font-size:.9rem;
            transition:transform .2s,box-shadow .2s;
        }
        .btn-gold:hover { transform:translateY(-2px);box-shadow:0 6px 20px rgba(201,168,76,.4); }
    </style>
</head>
<body>

<nav>
    <a href="<?php echo e(route('home')); ?>" class="logo">Luxe<span>Stay</span></a>
    <div class="nav-links">
        <a href="<?php echo e(route('home')); ?>"><i class="fas fa-home mr-1"></i>Home</a>
        <a href="<?php echo e(route('home')); ?>#rooms">Rooms</a>
        <?php if(auth()->user()->isAdmin()): ?>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-sm-nav" style="background:#e74c3c">Admin</a>
        <?php endif; ?>
        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:none;border:none;color:#999;cursor:pointer;font-size:.9rem">
                <i class="fas fa-sign-out-alt mr-1"></i>Logout
            </button>
        </form>
    </div>
</nav>

<div class="page-header">
    <h1><i class="fas fa-calendar-check mr-2" style="color:var(--gold)"></i> My Bookings</h1>
    <p>Welcome back, <?php echo e(auth()->user()->name); ?>. Here are your reservations.</p>
</div>

<div class="container">

    <?php if(session('success')): ?>
        <div class="alert-success">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($bookings->isEmpty()): ?>
        <div class="bookings-empty">
            <i class="fas fa-calendar-times"></i>
            <h3>No Bookings Yet</h3>
            <p>You haven't made any reservations yet. Explore our rooms and book your perfect stay!</p>
            <a href="<?php echo e(route('home')); ?>#rooms" class="btn-gold">
                <i class="fas fa-search"></i> Browse Rooms
            </a>
        </div>
    <?php else: ?>
        <?php $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="booking-card">
            <div class="booking-card-header">
                <div>
                    <div class="booking-id">Booking #<?php echo e($booking->id); ?></div>
                    <div class="booking-room"><?php echo e($booking->room->name); ?></div>
                </div>
                <span class="badge badge-<?php echo e($booking->status); ?>"><?php echo e(ucfirst($booking->status)); ?></span>
            </div>
            <div class="booking-card-body">
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-calendar-check" style="color:var(--gold)"></i> Check-In</div>
                    <div class="value"><?php echo e($booking->check_in->format('M d, Y')); ?></div>
                </div>
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-calendar-times" style="color:var(--gold)"></i> Check-Out</div>
                    <div class="value"><?php echo e($booking->check_out->format('M d, Y')); ?></div>
                </div>
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-moon" style="color:var(--gold)"></i> Nights</div>
                    <div class="value"><?php echo e($booking->nights); ?> night<?php echo e($booking->nights != 1 ? 's' : ''); ?></div>
                </div>
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-users" style="color:var(--gold)"></i> Guests</div>
                    <div class="value"><?php echo e($booking->guests); ?></div>
                </div>
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-tag" style="color:var(--gold)"></i> Total Price</div>
                    <div class="value price">$<?php echo e(number_format($booking->total_price, 2)); ?></div>
                </div>
                <div class="booking-detail">
                    <div class="label"><i class="fas fa-clock" style="color:var(--gold)"></i> Booked On</div>
                    <div class="value"><?php echo e($booking->created_at->format('M d, Y')); ?></div>
                </div>
            </div>
            <?php if($booking->notes): ?>
            <div style="padding:.75rem 1.5rem 1.2rem;border-top:1px solid rgba(255,255,255,.05)">
                <span style="font-size:.78rem;color:var(--muted);text-transform:uppercase;letter-spacing:1px">Notes: </span>
                <span style="font-size:.88rem;color:var(--text)"><?php echo e($booking->notes); ?></span>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div style="text-align:center;margin-top:2rem">
            <a href="<?php echo e(route('home')); ?>#rooms" class="btn-gold">
                <i class="fas fa-plus"></i> Book Another Room
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
<?php /**PATH /var/www/resources/views/bookings/index.blade.php ENDPATH**/ ?>