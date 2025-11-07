<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <header>
        <nav>
            <div class="{{route('projects')}}">PEARL AQUA</div>
            <ul>
                <li><a href="{{route('index')}}">Home</a></li>
                <li><a href="{{route('projects')}}">Projects</a></li>
                <li><a href="{{route('blog')}}">Blog</a></li>
                <li><a href="{{route('involved')}}">Get Involved</a></li>
                <li><a href="{{route('contact')}}">Contact</a></li>
                <li><a href="{{route('about')}}">About Us</a></li>
            </ul>
        </nav>
    </header> 
    <section class="projects">
        <h2 style="text-align:center;">Our Projects</h2>
        <div class="project-cards">
            <div class="card">
                <img src="fishing.jpg" alt="New trends in fishing">
                <h3>The fishing policy</h3>
                <p>Our safe fishing policy promotes sustainable fishing practices to protect aquatic ecosystems while supporting local fishermen. Together, we can ensure a balance between livelihood and conservation.</p>
            </p>
            </div>
            <div class="card">
                <img src="pollution 2.jpg" alt="Plastic Pollution Cleanup">
                <h3>Plastic Pollution Cleanup</h3>
                <p>We are committed to removing plastic waste from Uganda's lakes and rivers. This initiative helps protect aquatic ecosystems, improve water quality, and create a healthier environment for both humans and wildlife.</p>
            </div>
            <div class="card">
                <img src="market place 2.jpg" alt="The Future Of Aquatic Life">
                <h3>The future of Aquatic Life</h3>
                <p>Through conservation programs, we safeguard endangered species like tilapia and catfish. Our efforts aim to restore balance in aquatic ecosystems and ensure the survival of vital marine biodiversity.</p>
            </div>
        </div>
    </section>
    <footer>
        <p>&copy; 2024 Aquatic Conservation. All rights reserved.</p>
        <div class="social-links">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
        </div>
    </footer>
</body>
</html>