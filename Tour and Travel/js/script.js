let navbar = document.querySelector('.header .navbar');
document.querySelector('#menu-btn').onclick = () => {
    navbar.classList.add('active');
}
document.querySelector('#nav-close').onclick = () => {
    navbar.classList.remove('active');
}


//----------- Toggle Search Form Updated----------------//
const searchBtn = document.getElementById('search-btn');
const closeSearch = document.getElementById('close-search');
const searchForm = document.querySelector('.search-form');

searchBtn.addEventListener('click', () => {
    searchForm.classList.add('active');
});

closeSearch.addEventListener('click', () => {
    searchForm.classList.remove('active');
});

window.onscroll = () => {
    navbar.classList.remove('active');
    if (window.scrollY > 0) {
        document.querySelector('.header').classList.add('active');
    } else {
        document.querySelector('.header').classList.remove('active');
    }
};
window.onload = () => {
    if (window.scrollY > 0) {
        document.querySelector('.header').classList.add('active');
    } else {
        document.querySelector('.header').classList.remove('active');
    }
};


// ============================================================
//  TRAVEL PACKAGES DATA
//  Add or edit packages here — search reads from this array.
// ============================================================
const tourPackages = [
    {
        title: "Cox's Bazar Tour",
        category: "Popular",
        image: "images/img-1.jpg",
        location: "Cox's Bazar, Bangladesh",
        price: "TK 5,999 – TK 8,999",
        duration: "3 Days / 2 Nights",
        description: "World's longest sea beach, Himchari, Inani Beach, parasailing, beach biking and island hopping.",
        keywords: ["beach", "sea", "coastal", "bangladesh", "seafood"],
        link: "packages/coxs-bazar.html"
    },
    {
        title: "Saint Martin Island Tour",
        category: "Popular",
        image: "images/img-2.jpg",
        location: "Saint Martin, Bangladesh",
        price: "TK 7,999 – TK 12,999",
        duration: "4 Days / 3 Nights",
        description: "Crystal-clear blue waters, coral reefs, fresh seafood and stunning sunsets at Bangladesh's only coral island.",
        keywords: ["coral", "island", "sea", "centmartine", "centmartin"],
        link: "packages/centmartine.html"
    },
    {
        title: "Sajek Valley Trip",
        category: "Popular",
        image: "images/img-3.jpg",
        location: "Sajek, Rangamati, Bangladesh",
        price: "TK 4,500 – TK 7,500",
        duration: "2 Days / 1 Night",
        description: "Ride above the clouds in the hills of Sajek, enjoy tribal culture, waterfalls and breathtaking sunrise views.",
        keywords: ["hills", "clouds", "tribal", "rangamati", "nature", "sunrise"],
        link: "#packages"
    },
    {
        title: "Sundarbans Mangrove Tour",
        category: "Popular",
        image: "images/img-4.jpg",
        location: "Sundarbans, Bangladesh",
        price: "TK 6,000 – TK 10,000",
        duration: "3 Days / 2 Nights",
        description: "Explore the world's largest mangrove forest, spot Royal Bengal Tigers, deer and rare bird species by boat.",
        keywords: ["tiger", "mangrove", "forest", "wildlife", "boat", "nature"],
        link: "#packages"
    },
    {
        title: "GUB Educational Tour",
        category: "Popular",
        image: "images/img-5.jpg",
        location: "Multiple Destinations, Bangladesh",
        price: "TK 2,999 – TK 8,999",
        duration: "2–5 Days",
        description: "A specially curated educational tour for Green University students combining sightseeing, culture and recreation.",
        keywords: ["university", "students", "educational", "gub", "green university"],
        link: "packages/gub.html"
    },
    {
        title: "Jaipur Heritage Tour",
        category: "Popular",
        image: "images/img-6.jpg",
        location: "Jaipur, Rajasthan, India",
        price: "Rs 11,999 – Rs 15,999",
        duration: "5 Days / 4 Nights",
        description: "Explore the Pink City — Amber Fort, Hawa Mahal, camel safaris, traditional Rajasthani cuisine and local fairs.",
        keywords: ["fort", "palace", "rajasthan", "pink city", "desert", "camel", "india"],
        link: "packages/jaipur.html"
    },
    {
        title: "Kerala Backwaters Tour",
        category: "Popular",
        image: "images/img-1.jpg",
        location: "Kerala, India",
        price: "Rs 4,999 – Rs 9,999",
        duration: "4 Days / 3 Nights",
        description: "Sail through serene backwaters on a houseboat, explore spice plantations, tea hills and lush green valleys.",
        keywords: ["houseboat", "backwaters", "spice", "tea", "india", "nature", "greenery"],
        link: "packages/kerala.html"
    },
    {
        title: "Darjeeling Mountain Tour",
        category: "Popular",
        image: "images/img-2.jpg",
        location: "Darjeeling, West Bengal, India",
        price: "Rs 20,000 – Rs 25,000",
        duration: "5 Days / 4 Nights",
        description: "Toy train ride on the Himalayan Railway, Tiger Hill sunrise, lush tea gardens and the iconic Mall Road.",
        keywords: ["himalaya", "tea garden", "mountain", "toy train", "sunrise", "india"],
        link: "packages/darjeeling.html"
    },
    {
        title: "Bichanakandi River Escape",
        category: "Budget / Hidden Gem",
        image: "images/Bichanakandi River Escape.JPG",
        location: "Sylhet, Bangladesh",
        price: "TK 3,500",
        duration: "2 Days",
        description: "Discover the breathtaking rocky rivers and crystal clear waters of Bichanakandi.",
        keywords: ["river", "rocks", "sylhet", "nature", "budget", "hidden"],
        link: "packages/bichanakandi.html"
    },
    {
        title: "Sajek Valley Serenity",
        category: "Budget / Local",
        image: "images/Sajek Valley Serenity.webp",
        location: "Khagrachari, Bangladesh",
        price: "TK 5,000",
        duration: "3 Days",
        description: "Experience the magic of living among the clouds in a remote tribal village.",
        keywords: ["village", "hills", "tribal", "budget", "local"],
        link: "packages/sajek-valley.html"
    },
    {
        title: "Tanguar Haor Boat Life",
        category: "Hidden Gem / Adventure",
        image: "images/Tanguar Haor Boat Life.jpg",
        location: "Sunamganj, Bangladesh",
        price: "TK 4,500",
        duration: "2 Days",
        description: "Spend a night on a traditional wooden boat floating on the vast wetlands.",
        keywords: ["boat", "haor", "sunamganj", "adventure", "hidden", "water"],
        link: "packages/tanguar-haor.html"
    },
    {
        title: "Moinot Ghat Day Trip",
        category: "Local / Budget",
        image: "images/moinot-ghat.jpg",
        location: "Dhaka Outskirts, Bangladesh",
        price: "TK 1,000",
        duration: "1 Day",
        description: "Known as the 'Mini Cox's Bazar' of Dhaka, spectacular sunset views and local river-fish delicacies.",
        keywords: ["river", "sunset", "dhaka", "day trip", "budget", "local", "moinot"],
        link: "packages/moinot-ghat.html"
    }
];


// ============================================================
//  LIVE SEARCH LOGIC
// ============================================================
const searchBox = document.getElementById('search-box');
const resultsBox = document.getElementById('search-results');

/**
 * Wraps every occurrence of `term` in a <mark> tag for highlighting.
 * Case-insensitive. Returns the modified string.
 */
function highlight(text, term) {
    if (!term) return text;
    // Escape special regex characters in the search term
    const escaped = term.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
    const regex = new RegExp(`(${escaped})`, 'gi');
    return text.replace(regex, '<mark>$1</mark>');
}

/**
 * Renders matching packages into #search-results.
 * Shows the panel if there are results; hides it when the box is empty.
 */
function runSearch() {
    const query = searchBox.value.trim().toLowerCase();

    // Hide panel & clear if query is empty
    if (query.length === 0) {
        resultsBox.innerHTML = '';
        resultsBox.style.display = 'none';
        return;
    }

    // Filter packages: check title, location, description and keywords
    const matches = tourPackages.filter(pkg => {
        const haystack = [
            pkg.title,
            pkg.location,
            pkg.description,
            ...pkg.keywords
        ].join(' ').toLowerCase();
        return haystack.includes(query);
    });

    // Build HTML for results
    if (matches.length === 0) {
        resultsBox.innerHTML = `
            <p class="no-results">
                <i class="fas fa-search" style="margin-right:6px;color:#ccc;"></i>
                No tours found for "<strong>${query}</strong>". Try another destination.
            </p>`;
    } else {
        resultsBox.innerHTML = matches.map(pkg => `
            <div class="search-card">
                <div class="sc-icon"><i class="fas fa-map-marker-alt"></i></div>
                <div class="sc-info">
                    <h4>${highlight(pkg.title, query)}</h4>
                    <p>${highlight(pkg.description, query)}</p>
                    <div class="sc-meta">
                        <span><i class="fas fa-clock"></i> ${pkg.duration}</span>
                        <span class="sc-price"><i class="fas fa-tag"></i> ${pkg.price}</span>
                    </div>
                </div>
                <a href="${pkg.link}" class="sc-link">Explore</a>
            </div>
        `).join('');
    }

    resultsBox.style.display = 'block';
}

// Fire search on every keystroke (live search)
searchBox.addEventListener('input', runSearch);

// Also fire on Enter (prevents form page reload — already blocked by onsubmit)
searchBox.addEventListener('keydown', e => {
    if (e.key === 'Enter') runSearch();
});

// Clear results when the search overlay is closed
closeSearch.addEventListener('click', () => {
    searchBox.value = '';
    resultsBox.innerHTML = '';
    resultsBox.style.display = 'none';
});


// ============================================================
//  SMART TRIP PLANNER — planTrip()
//  Reads the tourPackages array already defined above.
//  Filters by budget, max days, and/or destination keyword.
//  Leaving any field blank = "no filter on that field".
// ============================================================

function planTrip() {
    // --- Read user inputs ---
    const budgetInput = document.getElementById('planner-budget').value.trim();
    const daysInput = document.getElementById('planner-days').value.trim();
    const locationInput = document.getElementById('planner-location').value.trim().toLowerCase();
    const resultsDiv = document.getElementById('planner-results');

    const maxBudget = budgetInput ? parseInt(budgetInput) : Infinity;
    const maxDays = daysInput ? parseInt(daysInput) : Infinity;

    // --- Helpers to parse stored strings into numbers ---

    // Extract the LOWEST price from strings like "TK 5,999 – TK 8,999" or "Rs 4,999 - Rs 9,999"
    function getMinPrice(priceStr) {
        const digits = priceStr.replace(/,/g, '').match(/\d+/g);
        return digits ? parseInt(digits[0]) : 0;
    }

    // Extract number of days from strings like "3 Days / 2 Nights" or "2–5 Days"
    function getMinDays(durationStr) {
        const match = durationStr.match(/(\d+)/);
        return match ? parseInt(match[1]) : 0;
    }

    // --- Filter packages ---
    const matches = tourPackages.filter(pkg => {
        const pkgMinPrice = getMinPrice(pkg.price);
        const pkgMinDays = getMinDays(pkg.duration);

        // Budget: package's starting price must be within user's max
        const budgetOK = pkgMinPrice <= maxBudget;

        // Days: package's minimum days must be within user's max
        const daysOK = pkgMinDays <= maxDays;

        // Location: check title, location field, and keywords
        const locationOK = locationInput === '' ||
            pkg.title.toLowerCase().includes(locationInput) ||
            pkg.location.toLowerCase().includes(locationInput) ||
            pkg.keywords.some(kw => kw.toLowerCase().includes(locationInput));

        return budgetOK && daysOK && locationOK;
    });

    // --- Render results ---
    if (matches.length === 0) {
        resultsDiv.innerHTML = `
            <p class="no-results">
                <i class="fas fa-map-signs" style="margin-right:6px;color:#ccc;"></i>
                No matching trips found. Try different preferences.
            </p>`;
    } else {
        resultsDiv.innerHTML = matches.map(pkg => `
            <div class="planner-card" style="display: flex; gap: 1.5rem; align-items: center;">
                <div style="flex-shrink: 0; width: 120px; height: 100px; border-radius: 8px; overflow: hidden;">
                    <img src="${pkg.image || 'images/img-1.jpg'}" alt="${pkg.title}" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="flex-grow: 1;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        <h4>${pkg.title}</h4>
                        <span style="background-color: #f1f1f1; padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 1.2rem; color: #555; font-weight: bold;"><i class="fas fa-tags"></i> ${pkg.category}</span>
                    </div>
                    <div class="planner-card-meta" style="margin-top: 0.5rem;">
                        <span><i class="fas fa-map-marker-alt"></i> ${pkg.location}</span>
                        <span><i class="fas fa-clock"></i> ${pkg.duration}</span>
                        <span class="planner-price"><i class="fas fa-tag"></i> ${pkg.price}</span>
                    </div>
                </div>
                <a href="${pkg.link}" class="btn" style="font-size:1.4rem; padding:0.7rem 2.2rem; margin-left: auto;">
                    Explore <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        `).join('');
    }

    // Smooth-scroll to results so user sees them immediately
    resultsDiv.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

let cart = [];

function addToCart(title, price, days) {
    cart.push({
        title: title,
        price: price,
        days: days
    });

    alert(title + " added to cart 🛒");
    updateCartUI();
}

function updateCartUI() {
    let output = "";
    let total = 0;

    cart.forEach((item, index) => {
        total += item.price;

        output += `
            <div>
                <h3>${item.title}</h3>
                <p>Days: ${item.days}</p>
                <p>Price: ${item.price}৳</p>
                <button onclick="removeItem(${index})">Remove</button>
            </div>
        `;
    });

    output += `<h3>Total: ${total}৳</h3>`;

    document.getElementById("cartItems").innerHTML = output;
}

function removeItem(index) {
    cart.splice(index, 1);
    updateCartUI();
}

function bookNow() {
    if (cart.length === 0) {
        alert("Cart is empty!");
        return;
    }

    alert("🎉 Booking Confirmed!\nTotal Trips: " + cart.length);

    cart = [];
    updateCartUI();
}