<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Global Styles */
        body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            box-sizing: border-box;
        }

        /* Navbar */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #000;
            padding: 15px 30px;
        }

        .navbar .logo {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }

        .nav-links {
            list-style: none;
            display: flex;
            gap: 20px;
        }

        .nav-links li {
            display: inline;
        }

        .nav-links a {
            text-decoration: none;
            color: #fff;
            font-size: 16px;
            padding: 5px 10px;
        }

        .nav-links a:hover {
            color: #e67e22;
        }

        /* Hero Section */
        .hero {
            position: relative;
            background: url('images/coffee.jpg') no-repeat center center/cover;
            color: #fff;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 0 50px;
        }

        .hero-content h1 {
            font-size: 50px;
            line-height: 1.2;
            margin: 0;
        }

        .hero-content h1 span {
            color: #e67e22;
        }

        .hero-content p {
            font-size: 16px;
            max-width: 500px;
            margin: 20px 0;
        }

        .hero-content button {
            padding: 10px 20px;
            background-color: #e67e22;
            border: none;
            color: #fff;
            cursor: pointer;
            font-size: 16px;
            border-radius: 5px;
        }

        .hero-content button:hover {
            background-color: #d35400;
        }

        /* About Us */
        .about {
            padding: 50px;
            background: #f7f7f7;
            text-align: center;
        }

        .about h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .about p {
            font-size: 18px;
            line-height: 1.6;
            max-width: 800px;
            margin: auto;
        }

        /* Gallery */
        .gallery {
            padding: 50px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
            background: #fff;
        }

        .gallery img {
            width: 250px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }

        /* Services */
        .services {
            padding: 50px;
            background: #f7f7f7;
            text-align: center;
        }

        .services h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .services .service {
            display: inline-block;
            width: 30%;
            margin: 15px;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Contact Us */
        .contact {
            padding: 50px;
            text-align: center;
            background: #000;
            color: #fff;
        }

        .contact h2 {
            font-size: 36px;
            margin-bottom: 20px;
        }

        .contact form {
            max-width: 600px;
            margin: auto;
        }

        .contact input, .contact textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: none;
        }

        .contact button {
            background-color: #e67e22;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .contact button:hover {
            background-color: #d35400;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 36px;
            }

            .gallery img {
                width: 100%;
            }

            .services .service {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="logo">Coffee Lover</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About Us</a></li>
                <li><a href="#gallery">Gallery</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#contact">Contact Us</a></li>
                <li><a href="login.php">Login</a></li>

            </ul>
        </nav>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Outstanding <br><span>Coffee Shop</span></h1>
            <p>Fuel your day with the perfect brew—where every sip feels like home.</p>
            <button>Learn More</button>
        </div>
    </section>

    <section id="about" class="about">
        <h2>About Us</h2>
        <p>Welcome to GrandCoffee, your go-to spot for premium coffee and cozy vibes. We are passionate about brewing the perfect cup to brighten your day!</p>
    </section>

    <section id="gallery" class="gallery">
        <img src="images/gallery1.webp" alt="Coffee 1">
        <img src="images/gallery2.webp" alt="Coffee 2">
        <img src="images/gallery3.webp" alt="Coffee 3">
    </section>

    <section id="services" class="services">
        <h2>Our Services</h2>
        <div class="service">Freshly Brewed Coffee</div>
        <div class="service">Custom Coffee Blends</div>
        <div class="service">Cozy Ambience</div>
    </section>

    <section id="contact" class="contact">
        <h2>Contact Us</h2>
        <form>
            <input type="text" placeholder="Your Name" required>
            <input type="email" placeholder="Your Email" required>
            <textarea rows="4" placeholder="Your Message"></textarea>
            <button type="submit">Send Message</button>
        </form>
    </section>
</body>
</html>
