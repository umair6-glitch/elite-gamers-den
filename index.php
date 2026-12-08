
<?php
session_start();

// Check whether the customer is logged in
$isLoggedIn = isset($_SESSION["user_id"]);
$username = $isLoggedIn ? $_SESSION["username"] : "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Elite Gamer's Den</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <div class="header">
        <div class="container">

            <div class="navbar">

                <div class="logo">
                    <a href="index.php">
                        <img src="images/logo.png" width="125px" alt="Elite Gamer's Den Logo">
                    </a>
                </div>

                <div class="search">

                    <form class="search-bar" id="searchForm">

                        <input
                            type="text"
                            id="searchInput"
                            placeholder="Search..."
                            name="search"
                        >

                        <button type="submit">
                            <img src="images/search.png" alt="Search">
                        </button>

                    </form>

                </div>

                <nav>
                    <ul>

                        <li><a href="index.php">Home</a></li>

                        <li><a href="products.php">Products</a></li>

                        <li><a href="about.php">About</a></li>

                        <li><a href="Contact.php">Contact</a></li>

                        <?php if ($isLoggedIn): ?>

                            <li>
                                <span style="color: white;">
                                    Welcome, <?php echo htmlspecialchars($username); ?>
                                </span>
                            </li>

                            <li>
                                <a href="logout.php">Logout</a>
                            </li>

                        <?php else: ?>

                            <li>
                                <a href="login.php">Account</a>
                            </li>

                        <?php endif; ?>

                    </ul>
                </nav>

                <a href="cart.html">
                    <img src="images/cart.png" width="30px" height="30px" alt="Shopping Cart">
                </a>

            </div>

        </div>
    </div>

</header>


<main>

    <div class="row">

        <div class="col-2">

            <h1>
                Elite Gamer's Den<br>
                Ultimate One-Stop Gaming Store
            </h1>

            <p>
                We're here to power up your play. From hardcore setups to elite gear,<br>
                we fuel your grind with the tools to dominate every session.<br>
                No limits. Just pure gaming performance.
            </p>

            <a href="products.html" class="btn">
                Explore Now &#x279C;
            </a>

        </div>

        <div class="col-2">
            <img src="images/motive 1.png" alt="Gaming Setup">
        </div>

    </div>


    <!------- Featured Categories ------->

    <div class="categories">

        <div class="small-container">

            <div class="row">

                <div class="col-3">
                    <img src="images/MSI MAG 275QF 27 2K 180HZ IPS Gaming Monitor.png" alt="Gaming Monitor">
                </div>

                <div class="col-3">
                    <img src="images/ALCATROZ FUTURA N2000 BLACK CASING.png" alt="Gaming Casing">
                </div>

                <div class="col-3">
                    <img src="images/AMD Ryzen 9 9950X (up to 5.7Ghz 16-cores 32-threads) 64M Cache.png" alt="AMD Processor">
                </div>

            </div>

        </div>

    </div>


    <!------- Featured Products ------->

    <div class="small-container">

        <h2 class="title">Featured Products</h2>

        <div class="row">

            <div class="col-4">
                <img src="images/ASUS PRIME B550M-A WIFI II.png" alt="ASUS PRIME B550M-A WIFI II">
                <h4>ASUS PRIME B550M-A WIFI II</h4>
                <p>54,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/ANTEC A30 NEO ARGB CPU COOLER.png" alt="ANTEC CPU Cooler">
                <h4>ANTEC A30 NEO ARGB CPU COOLER</h4>
                <p>8,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/ASUS ROG CROSSHAIR X870E HERO.png" alt="ASUS ROG Motherboard">
                <h4>ASUS ROG CROSSHAIR X870E HERO</h4>
                <p>279,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/ASUS ROG RTX 5090 Astral 32GB GDDR7.png" alt="ASUS RTX 5090">
                <h4>ASUS ROG RTX 5090 Astral 32GB GDDR7</h4>
                <p>1,499,000.00 LKR</p>
            </div>

        </div>


        <!------- Latest Products ------->

        <h2 class="title">Latest Products</h2>

        <div class="row">

            <div class="col-4">
                <img src="images/AMD Ryzen 7 9800X3D (Up to 5.2 GHz 8-Cores 16-Treads ) 96M Cache.png" alt="AMD Ryzen 7">
                <h4>AMD Ryzen 7 9800X3D (Up to 5.2 GHz 8-Cores 16-Treads ) 96M Cache</h4>
                <p>197,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/CORSAIR DOMINATOR TITANIUM RGB 32GB (2X16GB) DDR5 6400MHZ - Intel XMP.png" alt="Corsair RAM">
                <h4>CORSAIR DOMINATOR TITANIUM RGB 32GB (2X16GB) DDR5 6400MHZ - Intel XMP</h4>
                <p>108,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/FANTECH BEAT BAR GS305 BLUETOOTH SPEAKER.png" alt="Fantech Speaker">
                <h4>FANTECH BEAT BAR GS305 BLUETOOTH SPEAKER</h4>
                <p>6,500.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/NZXT H9 ELITE WHITE.png" alt="NZXT Casing">
                <h4>NZXT H9 ELITE WHITE</h4>
                <p>68,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/Team T-FORCE GE PRO 2TB Gen 5.0x4 with NVMe 2.0 3D NAND with AirFlow I.png" alt="Team T-Force SSD">
                <h4>Team T-FORCE GE PRO 2TB Gen 5.0x4 with NVMe 2.0 3D NAND with AirFlow I</h4>
                <p>99,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/Intel® Core Ultra 9 Processor 285K.png" alt="Intel Core Ultra 9">
                <h4>Intel® Core Ultra 9 Processor 285K</h4>
                <p>194,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/ASUS ROG Pelta Wireless Gaming Headset.png" alt="ASUS Gaming Headset">
                <h4>ASUS ROG Pelta Wireless Gaming Headset</h4>
                <p>49,000.00 LKR</p>
            </div>

            <div class="col-4">
                <img src="images/Viewsonic VX2758A-2K-PRO-2 27 170Hz Fast IPS Gaming Monitor.png" alt="Viewsonic Gaming Monitor">
                <h4>Viewsonic VX2758A-2K-PRO-2 27 170Hz Fast IPS Gaming Monitor</h4>
                <p>85,000.00 LKR</p>
            </div>

        </div>

    </div>

</main>


<!------------ Footer ------------->

<footer>

    <div class="footer-container">

        <div class="footer-section about">
            <h3>Elite Gamer's Den</h3>

            <p>
                Welcome to Elite Gamer's Den, your ultimate destination
                for gaming news, reviews, and community events.
                Join us to stay updated and connect with fellow gamers.
            </p>
        </div>


        <!------- Quick Links ------->

        <div class="footer-section links">

            <h3>Quick Links</h3>

            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About Us</a></li>
                <li><a href="Contact.php">Contact</a></li>
            </ul>

        </div>


        <!------- Legal Links ------->

        <div class="footer-section legal">

            <h3>Legal</h3>

            <ul>
                <li><a href="#">Privacy Policy</a></li>
                <li><a href="#">Terms & Conditions</a></li>
            </ul>

        </div>


        <!------- Social Media ------->

        <div class="footer-section social">

            <h3>Follow Us</h3>

            <div class="social-icons">

                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>

                <a href="#"><i class="fa-brands fa-instagram"></i></a>

                <a href="#"><i class="fa-brands fa-x-twitter"></i></a>

                <a href="#"><i class="fa-brands fa-youtube"></i></a>

            </div>

        </div>

    </div>


    <div class="footer-bottom">

        <p>&copy; 2025 Elite Gamer's Den. All rights reserved.</p>

    </div>

</footer>


<!------- Search Function ------->

<script>

const searchForm = document.getElementById("searchForm");
const searchInput = document.getElementById("searchInput");

searchForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const searchText = searchInput.value.trim();

    if (searchText === "") {
        return;
    }

    window.location.href =
        "products.html?search=" + encodeURIComponent(searchText);

});

</script>

</body>
</html>
