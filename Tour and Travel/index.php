
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour & Travel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <!-- Iconscout Link  -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v2.1.6/css/unicons.css">
</head>

<body>
    <header class="header">
        <a href="#" class="logo"><i class="fas fa-hiking"></i> travel.com</a>
        <nav class="navbar">
            <div id="nav-close" class="fas fa-times"></div>
            <a href="#home">home</a>
            <a href="#category">Adventures</a>
            <a href="#packages">packages</a>
            <a href="#planner">Trip Planner</a>
            <a href="#contact">contact</a>


        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="search-btn" class="fas fa-search"></div>
        </div>
    </header>

    <!-- Search Form -->
    <div class="search-form">
        <div id="close-search" class="fas fa-times"></div>
        <form action="" onsubmit="return false;">
            <input type="search" name="" placeholder="Search destination, tour name..." id="search-box" autocomplete="off">
            <label for="search-box" class="fas fa-search"></label>
        </form>
        <!-- Search results will be injected here by JS -->
        <div id="search-results"></div>
    </div>


    <section class="home" id="home">

        <div class="wrapper">

            <div class="box" style="background: url(images/home1.jpg) no-repeat;">
                <div class="content">
                    <span>never stop</span>
                    <h3>exploring</h3>
                    <p>Travel.com offers best deals on tour packages.</p>
                    <a href="#category" class="btn">get started</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Adventure section -->

    <section class="category" id="category">

        <h1 class="heading">Adventure Idea!</h1>

        <div class="box-container">

            <div class="box">
                <img src="images/category-1.jpg" alt="BungeeJumpingImg">
                <h3>bungee jump</h3>
                <p>Bungee jumping is an activity that involves a person jumping from a great height while connected to a
                    large elastic cord.</p>
                <a href="https://en.wikipedia.org/wiki/Bungee_jumping" class="btn">read more</a>
            </div>

            <div class="box">
                <img src="images/category-2.jpg" alt="ZipLinesImg">
                <h3>zip lines</h3>
                <p>A zip-line, zip line, zip-wire, or flying fox is a pulley suspended on a cable, usually made of
                    stainless steel, mounted on a slope.</p>
                <a href="https://en.wikipedia.org/wiki/Zip_line" class="btn">read more</a>
            </div>

            <div class="box">
                <img src="images/category-3.jpg" alt="canoeingImg">
                <h3>Canoeing</h3>
                <p>Canoeing is an activity which involves paddling a canoe with a single-bladed paddle.</p>
                <a href="https://en.wikipedia.org/wiki/Canoeing" class="btn">read more</a>
            </div>

        </div>

    </section>
    <section class="packages" id="packages">

        <h1 class="heading">popular packages</h1>

        <div class="box-container">

            <div class="box">
                <div class="image">
                    <img src="images/img-1.jpg" alt="">
                </div>
                <div class="content">
                    <h3>Cox's Bazar Package</h3>
                    <p>Explore the stunning beauty of Cox's Bazar with our all-inclusive tour package, featuring a
                        relaxing stay by the world's longest sea beach, visits to Himchari and Inani Beach, local
                        seafood delicacies, and exciting activities like beach biking, parasailing, and island
                        hopping—perfect for families, couples, or adventure seekers looking for a memorable coastal
                        getaway.</p>
                    <div class="price">TK 5,999 - TK 8,999</div>
                    <a href="packages/coxs-bazar.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/img-2.jpg" alt="Centmartine">
                </div>
                <div class="content">
                    <h3>centmartine Package</h3>
                    <p>The Centmartine Tour Package offers a well-rounded travel experience featuring guided
                        sightseeing, comfortable accommodations, local cuisine, and cultural immersion, all designed to
                        provide travelers with a seamless and enriching journey.</p>
                    <div class="price">Tk 7,999 - Tk 12,999</div>
                    <a href="packages/centmartine.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/img-3.jpg" alt="GUB Tour">
                </div>
                <div class="content">
                    <h3>GUB Package</h3>
                    <p>The Green University of Bangladesh travel and tour package offers students and faculty a
                        well-organized, educational, and enjoyable experience — combining guided sightseeing, cultural
                        immersion, and recreational activities, all arranged with safety and learning in mind.</p>
                    <div class="price">Tk 2,999 - Tk 8,999</div>
                    <a href="packages/gub.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/img-4.jpg" alt="Jaipur">
                </div>
                <div class="content">
                    <h3>Jaipur Package</h3>
                    <p>We organise Jaipur &amp; Rajasthan tours that offer incredible attractions like Forts and
                        Palaces, Deserts, Traditional Villages, colorful cattle fairs, sacred places, camel safaris,
                        beautiful lakes, hill stations and the people.</p>
                    <div class="price">Rs 11,999 - Rs 15,999</div>
                    <a href="packages/jaipur.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/img-5.jpg" alt="Kerala">
                </div>
                <div class="content">
                    <h3>Kerala Package</h3>
                    <p>A trip to Kerala is always an experience through greenery to the hills and its refreshing
                        climate. Browse through our hand-picked Kerala tour packages. Our experts are also available to
                        prepare customised tourism packages.</p>
                    <div class="price">Rs 4,999 - Rs 9,999</div>
                    <a href="packages/kerala.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/img-6.jpg" alt="Darjeeling">
                </div>
                <div class="content">
                    <h3>Darjeeling Package</h3>
                    <p>A trip to Darjeeling includes a ride on the famous Himalayan Railway, a visit to Tiger Hill, and
                        a tour of the stunning landscaped gardens. Enjoy hiking, boating, and Darjeeling's famous Mall
                        Road.</p>
                    <div class="price">Rs 20,000 - Rs 25,000</div>
                    <a href="packages/darjeeling.html" class="btn">explore now</a>
                </div>
            </div>

        </div>

    </section>

    <!-- ===== HIDDEN & BUDGET PACKAGES ===== -->
    <section class="packages hidden-packages" id="hidden-packages" style="background-color: #f9f9f9;">
        <h1 class="heading" style="margin-bottom: 2rem;">Hidden / Budget / Local Packages</h1>
        <div class="box-container">
            
            <div class="box">
                <div class="image">
                    <div style="background: linear-gradient(135deg, #a1c4fd 0%, #c2e9fb 100%); height: 25rem; display: flex; align-items: center; justify-content: center; font-size: 5rem; color: #fff;">
                        <i class="fas fa-water"></i>
                    </div>
                </div>
                <div class="content">
                    <h3>Bichanakandi River Escape</h3>
                    <p><strong>Location:</strong> Sylhet | <strong>Category:</strong> Nature | <strong>Duration:</strong> 2 Days<br><br>Discover the breathtaking rocky rivers and crystal clear waters of Bichanakandi. This budget-friendly nature escape offers a peaceful retreat away from the city crowds, letting you relax by the river flow.</p>
                    <div class="price">TK 3,500</div>
                    <a href="packages/bichanakandi.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <div style="background: linear-gradient(135deg, #d4fc79 0%, #96e6a1 100%); height: 25rem; display: flex; align-items: center; justify-content: center; font-size: 5rem; color: #fff;">
                        <i class="fas fa-tree"></i>
                    </div>
                </div>
                <div class="content">
                    <h3>Sajek Valley Serenity</h3>
                    <p><strong>Location:</strong> Khagrachari | <strong>Category:</strong> Village Tour | <strong>Duration:</strong> 3 Days<br><br>Experience the magic of living among the clouds in a remote tribal village. Enjoy traditional local food, cool starlit nights, and an authentic lifestyle surrounded by green mountains.</p>
                    <div class="price">TK 5,000</div>
                    <a href="packages/sajek-valley.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <div style="background: linear-gradient(135deg, #fccb90 0%, #d57eeb 100%); height: 25rem; display: flex; align-items: center; justify-content: center; font-size: 5rem; color: #fff;">
                        <i class="fas fa-ship"></i>
                    </div>
                </div>
                <div class="content">
                    <h3>Tanguar Haor Boat Life</h3>
                    <p><strong>Location:</strong> Sunamganj | <strong>Category:</strong> Adventure | <strong>Duration:</strong> 2 Days<br><br>Spend a night on a traditional wooden boat floating on the vast wetlands of Tanguar Haor. A unique hidden gem for adventure seekers and true nature lovers looking for raw beauty.</p>
                    <div class="price">TK 4,500</div>
                    <a href="packages/tanguar-haor.html" class="btn">explore now</a>
                </div>
            </div>

            <div class="box">
                <div class="image">
                    <img src="images/moinot-ghat.jpg" alt="Moinot Ghat">
                </div>
                <div class="content">
                    <h3>Moinot Ghat Day Trip</h3>
                    <p><strong>Location:</strong> Dhaka Outskirts | <strong>Category:</strong> Local | <strong>Duration:</strong> 1 Day<br><br>Known as the 'Mini Cox's Bazar' of Dhaka, this riverbank spot offers spectacular sunset views and local river-fish delicacies. Perfect for a quick, low-budget local escape.</p>
                    <div class="price">TK 1,000</div>
                    <a href="packages/moinot-ghat.html" class="btn">explore now</a>
                </div>
            </div>

        </div>
    </section>

    <!-- ===== SMART TRIP PLANNER SECTION ===== -->
    <section class="planner" id="planner">

        <h1 class="heading">Smart Trip Planner</h1>
        <p class="planner-sub">Enter your budget, available days &amp; destination to find the perfect tour.</p>

        <!-- Input Form -->
        <div class="planner-form">

            <div class="planner-field">
                <label for="planner-budget"><i class="fas fa-wallet"></i> Max Budget</label>
                <input type="number" id="planner-budget" placeholder="e.g. 10000" min="0">
            </div>

            <div class="planner-field">
                <label for="planner-days"><i class="fas fa-calendar-alt"></i> Max Days</label>
                <input type="number" id="planner-days" placeholder="e.g. 5" min="1">
            </div>

            <div class="planner-field">
                <label for="planner-location"><i class="fas fa-map-marker-alt"></i> Destination</label>
                <input type="text" id="planner-location" placeholder="e.g. Cox's Bazar, India..." autocomplete="off">
            </div>

            <button class="btn" onclick="planTrip()" id="plan-btn">
                <i class="fas fa-route"></i> Find My Trip
            </button>

        </div>

        <!-- Results injected here by JS -->
        <div id="planner-results"></div>

    </section>
    <!-- ===== END TRIP PLANNER ===== -->

    <section class="contact" id="contact">

        <div class="wrapper1">
            <div class="title1">
                <h1>Contact us</h1>
            </div>
            <div class="contact-form">
                <form method="post" action="contact_us.php">
                    <div class="input-fields">

                        <input type="text" class="input" placeholder="Name" name="name">
                        <input type="email" class="input" placeholder="Email Address" name="email"
                            pattern=".+@gmail\.com">
                        <input type="phone" class="input" placeholder="Phone" name="phone">
                        <input type="text" class="input" placeholder="Package Name" name="package_name" required>
                    </div>
                    <div class="msg">
                        <textarea placeholder="Message" name="message"></textarea> <br>
                        <div class="btn1"><button type="submit">send <i class="uil uil-message"></i></div>
                    </div>
                </form>
            </div>
        </div>

    </section>
    <section class="footer">

        <div class="box-container">

            <div class="box">
                <h3>Quick links</h3>
                <a href="#home">home</a>
                <a href="#packages">packages</a>
                <a href="#query">query</a>
            </div>

            <div class="box">
                <h3>extra links</h3>
                <a href="#contact">ask questions</a>
                <a href="#">terms of use</a>
                <a href="#">privacy policy</a>
            </div>

            <div class="box">
                <h3>contact info</h3>
                <a href="tel:01792968765"> <i class="fas fa-phone"></i> 01792968765 </a>
                <a href="mailto:tanvirmolla476@gmail.com"> <i class="fas fa-envelope"></i>
                    tanvirmolla476@gmail.com </a>
                <a href="#"> <i class="fas fa-map"></i> Dhaka, Khilkhet </a>
            </div>

            <div class="box">
                <h3>follow us</h3>
                <a href="https://www.facebook.com/tanvir.molla.393596" target="_blank"> <i class="fab fa-facebook-f"></i> facebook </a>
                <a href="https://www.instagram.com/tanvirmolla476/" target="_blank"> <i class="fab fa-instagram"></i> instagram </a>
                <a href="https://github.com/tanvirvai-lr" target="_blank"> <i class="fab fa-github"></i> github </a>
            </div>
        </div>
        <div class="credit">created by <span>Md Tanvir Molla</span> | all rights reserved!</div>
    </section>
    <!-- footer section ends -->
    <script src="js/script.js"></script>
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

    <script src="js/auto_images.js"></script>
</body>

</html>
