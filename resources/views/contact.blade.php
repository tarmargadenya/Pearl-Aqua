<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Pearl Aqua</title>
    <link rel="stylesheet" href="styling.css"> 
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="script.js" defer></script>
</head>
<body>
    <!-- Navigation Bar -->
    <header>
        <nav>
            <div class="{{route('contact')}}">PEARL AQUA</div>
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

    <!-- Contact Section -->
    <section class="contact">
        <h2>Contact Us</h2>
        <p>Have a problem to report, an inquiry or want to get involved? We'd love to hear from you! Please fill out the form below and we'll get back to you as soon as possible.</p>

        <!-- Contact Form -->
        <form action="{{route('store')}}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required style="padding:10px; width: 300px;"><br><br>
            
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required style="padding:10px; width: 300px;"><br><br>
            
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" placeholder="Inquiry/ Problem/ Want to get invoved?" style="padding:10px; width: 300px;"><br><br>

                <label for="message">Message:</label>
                <textarea id="message" name="message" placeholder="Type message here..." required style="padding:20px; width: 300px;"></textarea><br><br>
             <button type="submit" name ="save" class="heroes-buttons">Submit</button>
            </div>
             
           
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
</body>
</html>
