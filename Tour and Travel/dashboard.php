<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Travel.com</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* ── Dashboard page-specific styles ── */

        .dashboard-page {
            min-height: 100vh;
            background: #f4f9f6;
            padding: 10rem 9% 5rem;
        }

        /* Welcome banner */
        .dash-welcome {
            background: linear-gradient(135deg, #10221b, #219150);
            color: #fff;
            border-radius: 1rem;
            padding: 3rem 3.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 3rem;
            box-shadow: 0 0.5rem 2rem rgba(0,0,0,0.15);
        }

        .dash-welcome .greet-text h2 {
            font-size: 2.8rem;
            margin-bottom: 0.4rem;
        }

        .dash-welcome .greet-text p {
            font-size: 1.5rem;
            opacity: 0.85;
            text-transform: none;
        }

        .dash-welcome .avatar {
            width: 7rem;
            height: 7rem;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #fff;
            flex-shrink: 0;
        }

        /* Quick-action cards */
        .dash-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(24rem, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .dash-card {
            background: #fff;
            border: 0.2rem solid #10221b;
            border-radius: 0.8rem;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.07);
            transition: background 0.2s, transform 0.2s;
        }

        .dash-card:hover {
            background: #10221b;
            transform: translateY(-4px);
        }

        .dash-card:hover .dash-card-icon,
        .dash-card:hover h3,
        .dash-card:hover p {
            color: #fff;
        }

        .dash-card-icon {
            font-size: 3.5rem;
            color: #219150;
            margin-bottom: 1rem;
            transition: color 0.2s;
        }

        .dash-card h3 {
            font-size: 1.9rem;
            color: #10221b;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }

        .dash-card p {
            font-size: 1.4rem;
            color: #666;
            text-transform: none;
            line-height: 1.6;
            transition: color 0.2s;
        }

        .dash-card a {
            display: inline-block;
            margin-top: 1.2rem;
            font-size: 1.4rem;
            padding: 0.6rem 2rem;
            border: 0.15rem solid #10221b;
            border-radius: 30px;
            color: #10221b;
            transition: background 0.2s, color 0.2s, border-color 0.2s;
        }

        .dash-card:hover a {
            border-color: #fff;
            color: #fff;
        }

        .dash-card:hover a:hover {
            background: #fff;
            color: #10221b;
        }

        /* Logout button */
        .logout-wrap {
            text-align: center;
            margin-top: 1rem;
        }

        .logout-btn {
            display: inline-block;
            padding: 1rem 3.5rem;
            font-size: 1.6rem;
            border: 0.2rem solid #c0392b;
            border-radius: 40px;
            color: #c0392b;
            background: none;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #c0392b;
            color: #fff;
        }

        @media (max-width: 768px) {
            .dashboard-page { padding: 9rem 2rem 4rem; }
            .dash-welcome   { padding: 2rem; }
        }
    </style>
</head>

<body>



    <!-- ── Header ── -->
    <header class="header active">
        <a href="index.html" class="logo"><i class="fas fa-hiking"></i> travel.com</a>
        <nav class="navbar">
            <div id="nav-close" class="fas fa-times"></div>
            <a href="index.html#home">Home</a>
            <a href="index.html#packages">Packages</a>
            <a href="index.html#planner">Trip Planner</a>
            <a href="index.html#contact">Contact</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
        </div>
    </header>
    <!-- ── End Header ── -->

    <!-- ── Dashboard ── -->
    <div class="dashboard-page">

        <!-- Welcome Banner -->
        <div class="dash-welcome">
            <div class="greet-text">
                <h2>Welcome back! 👋</h2>
                <p>Ready to plan your next adventure?</p>
            </div>
            <div class="avatar">
                <i class="fas fa-user"></i>
            </div>
        </div>

        <!-- Quick Action Cards -->
        <div class="dash-cards">

            <div class="dash-card">
                <div class="dash-card-icon"><i class="fas fa-map-marked-alt"></i></div>
                <h3>Browse Packages</h3>
                <p>Explore our curated tour packages across Bangladesh, India and beyond.</p>
                <a href="index.html#packages">View Packages</a>
            </div>

            <div class="dash-card">
                <div class="dash-card-icon"><i class="fas fa-route"></i></div>
                <h3>Trip Planner</h3>
                <p>Find trips that match your budget, available days and destination.</p>
                <a href="index.html#planner">Plan a Trip</a>
            </div>

            <div class="dash-card">
                <div class="dash-card-icon"><i class="fas fa-envelope"></i></div>
                <h3>Contact Us</h3>
                <p>Have a question or need a custom package? Send us a message.</p>
                <a href="index.html#contact">Get in Touch</a>
            </div>

            <div class="dash-card">
                <div class="dash-card-icon"><i class="fas fa-inbox"></i></div>
                <h3>View Messages</h3>
                <p>View all inquiries and messages submitted via the Contact form.</p>
                <a href="view_messages.php">View Inbox</a>
            </div>

        </div>



    </div>
    <!-- ── End Dashboard ── -->

    <script>
        // Mobile nav toggle
        const navbar = document.querySelector('.header .navbar');
        document.querySelector('#menu-btn').onclick  = () => navbar.classList.add('active');
        document.querySelector('#nav-close').onclick = () => navbar.classList.remove('active');
    </script>
    <!-- Booking & Payment Modal -->
<div id="bookingModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.6); z-index:10000; justify-content:center; align-items:center;">
    <div style="background:#fff; padding:2rem; width:90%; max-width:500px; border-radius:8px; box-shadow:0 5px 15px rgba(0,0,0,0.3); position:relative;">
        <span onclick="closeBookingModal()" style="position:absolute; top:10px; right:15px; font-size:24px; cursor:pointer; color:#333;">&times;</span>
        
        <!-- Step 1: Booking Details -->
        <div id="step-details">
            <h2 style="margin-bottom: 1.5rem; font-size: 2rem; color:#333;">Booking Details</h2>
            <form id="bookingForm" onsubmit="goToPayment(event)">
                <input type="text" id="b-name" placeholder="Full Name" required style="width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <input type="tel" id="b-phone" placeholder="Phone Number" required style="width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <input type="email" id="b-email" placeholder="Email Address" required style="width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <label style="font-size:1.4rem; color:#666; display:block; margin-bottom:5px;">Travel Date:</label>
                <input type="date" id="b-date" required style="width:100%; padding:10px; margin-bottom:10px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <input type="number" id="b-people" placeholder="Number of Persons" min="1" required style="width:100%; padding:10px; margin-bottom:15px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <button type="submit" class="btn" style="width:100%; text-align:center; cursor:pointer;">Next: Payment</button>
            </form>
        </div>

        <!-- Step 2: Payment Section -->
        <div id="step-payment" style="display:none;">
            <h2 style="margin-bottom: 1.5rem; font-size: 2rem; color:#333;">Payment</h2>
            <p style="font-size:1.6rem; margin-bottom:15px; color:#333;">Total Amount: <strong id="pay-amount" style="color:#d32f2f;">0</strong></p>
            
            <label style="font-size:1.4rem; color:#666; display:block; margin-bottom:8px;">Select Payment Method:</label>
            <select id="pay-method" style="width:100%; padding:10px; margin-bottom:20px; border:1px solid #ccc; border-radius:4px; font-size:1.4rem;">
                <option value="bkash">Bkash</option>
                <option value="nagad">Nagad</option>
                <option value="card">Credit/Debit Card</option>
            </select>
            
            <button onclick="confirmBooking()" class="btn" style="width:100%; text-align:center; cursor:pointer;">Confirm Booking</button>
            <button onclick="backToDetails()" class="btn" style="width:100%; text-align:center; background:#777; margin-top:10px; cursor:pointer;">Back</button>
        </div>
        
    </div>
</div>


</body>

</html>
