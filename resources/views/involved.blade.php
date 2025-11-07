<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styling.css">
</head>
<body>
    <header>
        <nav>
            <div class="{{route('involved')}}">PEARL AQUA</div>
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
    <section class="get-involved">
        <h2>Get Involved</h2>
        <p>
            There are many ways you can help us protect acquatic life. Whether you want to volunteer, report donate, or 
            spread awareness, your contribution makes a difference.
        </p>
        <div class="involvement-option">
            <div class="option-one">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Spread Awareness</h3>
                <p>Share our mission on social media and help us reach more people.</p>
                <a href="{{route('contact')}}" class="heroes-buttons">Learn More</a>
            </div>
            <div class="option-two">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Donate</h3>
                <p>Support our mission by making a donation to fund our projects.</p>
                <a href="#" class="heroes-buttons">Donate Now</a>
            </div>
            <div class="option-three">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Report to us!</h3>
                <p>Report any suspicious activity around your area.</p>
                <a href="{{route('contact')}}" class="heroes-buttons">Report Now!</a>
            </div>
        </div>
    </section>
    <Section class="get-involved">
        <h2>Join the community</h2>
        <p>
            At Pearl Aqua, it all starts with people. Join the community and make a difference in our eco-system today!
        </p>
    </Section>
    <section>
        <div class="involvement-options">
            <div class="option-four">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Our Community</h3>
                <p>Join our team and participate in conservation projects around the world.</p>
                <a href="{{route('contact')}}" class="heroes-buttons">Sign Up</a>
            </div>
            <div class="option-five">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Market Place</h3>
                <p>While protecting our waterbodies is our main concern, we want to develop the communties economically.Are you trader? find buyers today!</p>
                <a href="{{route('contact')}}" class="heroes-buttons"> Connect with us</a>
            </div>
            <div class="option-six">
                <br>
                <br>
                <br>
                <br>
                <br>
                <h3>Volunteer</h3>
                <p>Join our team and participate in conservation projects around the world.</p>
                <a href="{{route('contact')}}" class="heroes-buttons">Volunteer Today!</a>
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