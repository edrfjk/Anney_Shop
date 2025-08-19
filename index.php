<?php
session_start();
require 'db.php';

// Fetch products from the database
$query = "SELECT * FROM products";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anney Shop</title>
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css">
    <link rel="stylesheet" href="style.css"/>
</head>
<body>
    


    <section id="header">
        <a href="#"> <img src="logo.png" class="logo" alt=""> </a>

        <div>
            <ul id="navbar">
                <li> <a class="active" href="index.html">Home</a></li>
                <li> <a href="shop.html">Shop</a></li>
                <li> <a href="about.html">About</a></li>
                <li> <a href="contact.html">Contact</a></li>
                <li> <a href="cart.html"><i class="far fa-shopping-bag"></i></a></li>
            </ul>
        </div>
    </section>


    <section id="hero">
        <h4>Order Now!</h4>
        <h2>Super Value Deals</h2>
        <h1>On all products</h1>
        <p>Save more with coupons up to 70% off!</p>
        <button onclick="window.location.href='shop.html';"> Shop Now</button>
    </section>


    <section id="feature" class="section-p1">
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>Free Shipping</h6>
        </div>
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>Online Order</h6>
        </div>
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>Save Money</h6>
        </div>
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>Promotions</h6>
        </div>
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>Happy Sell</h6>
        </div>
        <div class="fe-box">
            <img src="banners/ispsc.png">
            <h6>24/7 Support</h6>
        </div>
    </section>


    <section id="product1" section-p1>
        <h2>Featured Products</h2>
        <p>New Collection Fresh Scent</p>
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='sproduct-eros.html';">
                <img src="Perfumes/eros.png">
                <div class="des">
                    <span>Men</span>
                    <h5>Eros Desert</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-alpha.html';">
                <img src="Perfumes/alpha.png">
                <div class="des">
                    <span>Men</span>
                    <h5>Alpha</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-gincham.html';">
                <img src="Perfumes/gincham.png">
                <div class="des">
                    <span>Men</span>
                    <h5>Gingham Blue</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-tart.html';">
                <img src="Perfumes/tart.png">
                <div class="des">
                    <span>Men</span>
                    <h5>Tart Chocolate</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-bomb.html';">
                <img src="Perfumes/bomb.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Bomb Shell</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-paris.html';">
                <img src="Perfumes/paris.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Meet me in Paris</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-eclat.html';">
                <img src="Perfumes/eclat.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Shining Eclat</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-pinkvenom.html';">
                <img src="Perfumes/pinkvenom.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Pink Venom</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
        </div>
    </section>
    

    <section id="banner" class="section-m1">
        <h4>Discount Deals</h4>
        <h2>Up to <span>70% off</span> - All Perfumes for Men and Women</h2>
    </section>


    <section id="product1" section-p1>
        <h2>New Arrivals</h2>
        <p>New Collection Fresh Scent</p>
        <div class="pro-container">
            <div class="pro" onclick="window.location.href='sproduct-chance.html';">
                <img src="Perfumes/chance.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Chance of Beauty</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-straw.html';">
                <img src="Perfumes/strawberry.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Strawberry Cupcake</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-jov.html';">
                <img src="Perfumes/jov.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Jov Musk</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-vanilla.html';">
                <img src="Perfumes/vanilla.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Vanilla Lace</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-velvet.html';">
                <img src="Perfumes/velvet.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Velvet Petals</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-pear.html';">
                <img src="Perfumes/pear.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Pear Juicy Freesia</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-meow.html';">
                <img src="Perfumes/meow.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Meow</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
            <div class="pro" onclick="window.location.href='sproduct-kim.html';">
                <img src="Perfumes/kim.png">
                <div class="des">
                    <span>Woman</span>
                    <h5>Kim Kardasian</h5>
                    <div class="star">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>$99.00</h4>
                </div>
                <a href="#"><i class="fal fa-shopping-cart cart"></i></a>
            </div>
        </div>
    </section>


    <section id="sm-banner" class="section-p1">
        <div class="banner-box">
            <h4>crazy deals</h4>
            <h2>Buy 3 and Get 1 Free</h2>
            <span>The best perfume is on sale at Anney!</span>
            <button class="white">Learn More</button>
        </div>
        <div class="banner-box2">
            <h4>summer / rainy</h4>
            <h2>upcomming season</h2>
            <span>The best perfume is on sale at Anney!</span>
            <button class="white">Collection</button>
        </div>
    </section>


    <section id="banner3">
        <div class="banner-box banner-box2">
            <h2>Seasonal Sale</h2>
            <h3>Summer Collection -50% OFF</h3>
        </div>
        <div class="banner-box banner-box3">
            <h2>New Perfume Collection</h2>
            <h3>Summer / Rainy</h3>
        </div>
        <div class="banner-box">
            <h2>Don't Miss Out</h2>
            <h3>Summer Collection -50% OFF</h3>
        </div>
    </section>


    <footer class="section-p1">
        <div class="col">
            <img class="logo1" src="logo.png" class="logo">
            <h3>Contact</h3>
            <p><strong>Address:</strong> Luna, La Union, Philippines</p>
            <p><strong>Phone:</strong> 0912345678</p>
            <p><strong>Hours:</strong> Mon-Fri (7AM to 6PM) </p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fab fa-pinterest-p"></i>
                    <i class="fab fa-youtube"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <h3>About</h3>
            <a href="#">About Us</a>
            <a href="#">Delivery Information</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Condtions</a>
            <a href="#">Contact Us</a>
        </div>

        <div class="col">
            <h3>My Account</h3>
            <a href="#">View Cart</a>
            <a href="#">My Wishlist</a>
            <a href="#">Track my Order</a>
            <a href="#">Help</a>
        </div>
    

        <div class="copyright">
                <p>2024, Anney (BSIT-2A)</p>
        </div>

    </footer>





    <script src="script.js"></script>
</body>
</html>
