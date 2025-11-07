<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pearl Aqua</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <header>
        <nav>
            <div class="{{route('about')}}">PEARL AQUA</div>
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
    <section class ="{{route('about')}} ">
        <h2>About Us</h2></section>
        <p style="font-size: large; color:#1a2126; text-align:center;">
            Pearl Aqua is a Ugandan non-profit organization dedicated to protecting aquatic life and ecosystems.<br>
            Founded in 2020, we work with scientists, policymakers, the governement and local communities to promote sustainable 
            practices and <br>raise awareness about the importance of our lakes and rivers.
        </p>
        <div class="team">
            <h3>Our Team</h3>
        </div>
            <div class="team-members">
                <div class="member">
                    <img src="IMG_0511.JPG" alt="Team Member 1">
                    <p>Dr. Jane Doe - Marine Biologist</p>
                </div>
                <div class="member">
                    <img src="IMG_0513.JPG" alt="Team Member 2">
                    <p>John Smith - Environmental Scientist</p>
                </div>
                <div class="member">
                    <img src="IMG_0509.JPG" alt="Team Member 3">
                    <p>Sarah Lee - Conservation Advocate</p>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <p>&copy; 2024 Aquatic Conservation. All rights reserved.</p>
        <div class="social-links">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
            <a href="#">+256700360037</a>
        </div>
    </footer>
</body>
</html>