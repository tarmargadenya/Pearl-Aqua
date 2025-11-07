<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pearl Aqua- Life Underwater</title>
    <link rel="stylesheet" href="styling.css">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="script.js" defer></script>
</head>
<body>
    <!-- Fixed Navigation Tab Ribbon -->
    <header>
        <nav>
            <div class="{{route('index')}}">PEARL AQUA</div>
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

    <!-- Home Section -->
    <section class="hero">
        <h1>Protecting Life UAnderwater</h1>
        <p>Join us in our mission to conserve Ugnada's aquatic ecosystems and promote sustainable practices.</p>
        <a href=" {{route('contact')}}" class="hero-button">Get Involved</a>
    </section>


    <!-- Projects Section -->
    <section class="content">
        <h2 style="text-align: center; color:#fff;">Our Projects</h2>
        <div class="project-cards">
            <div class="card">
                <img src="water source.jpg" alt="watersource">
                <h3>Clean lake, Safe water campaign</h3>
                <p>Our initiative focuses on cleaning Uganda's lakes to ensure safe water for communities and protect aquatic life. Join us in restoring these vital ecosystems.</p>
            </div>
            <div class="card">
                <img src="plastic2.jpg" alt="Plastic Pollution Cleanup">
                <h3>Plastic Pollution Cleanup</h3>
                <p>We are dedicated to removing waste and pollutants from Uganda's lakes and rivers. This effort ensures clean water for communities, preserves biodiversity, and promotes sustainable development.</p>
            </p>
            </div>
            <div class="card">
                <img src="fish 2.jpg" alt="Plastic Pollution Cleanup">
                <h3>Fish is Gold</h3>
                <p>Fish farming offers a sustainable way to generate income while supporting food security. By investing in aquaculture, communities can create jobs, boost local economies, and reduce overfishing in natural water bodies.</p>
            </div>
        
        </section>
            
    <!-- Contact Section -->
    <section class= "contact-us">
        <h2>Sign up to the mailing list</h2>
        <p>Have questions or want to collaborate? Reach out to us!</p>
        <form action="{{route('contact')}}" method="post">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" style="width: 300px; padding: 10px;" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" style="width: 300px; padding: 10px;" required><br><br>
            
            <button type="submit" name="save" class="hero-buttons">Sign Up </button>
        </form>
    </section>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Aquatic Conservation. All rights reserved.</p>
        <div class="social-links">
            <a href="#">Facebook</a>
            <a href="#">Twitter</a>
            <a href="#">Instagram</a>
            <a href="#">+256700360037</a>
        </div>
    </footer>
    <!--pop up-->
<!-- The modal -->
<div id="authModal" class="modal">
  <div class="modal-content">
    <span class="close">&times;</span>

    <!-- Login form -->
    <form id="loginForm" class="auth-form">
      <h2>Login</h2>
      <input type="email" placeholder="Email" required />
      <input type="password" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>

    <!-- Signup form -->
    <form id="signupForm" class="auth-form hidden">
      <h2>Sign Up</h2>
      <input type="text" placeholder="Full Name" required />
      <input type="email" placeholder="Email" required />
      <input type="password" placeholder="Password" required />
      <button type="submit">Sign Up</button>
    </form>
  </div>
</div>

</body>
</html>