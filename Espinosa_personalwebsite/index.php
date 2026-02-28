<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Website | Arjay Espinosa</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION -->
<?php include('includes/nav.php')?>;

<!-- HEADER -->
<header class="site-header">
    <h1>Arjay B. Espinosa</h1>
    <p> Aspiring Full-Stack Developer
    </p> Pursuing Information Technology </p>
</header>

<main class="container">

    <!-- ABOUT -->
    <section class="card" id="about">
        <h2>About Me</h2>
        <p>
            Hello! My name is Arjay Espinosa. I am a 19-year-old first-year college student pursuing a degree in Information Technology. I am eager to learn more about computers, software, and modern technology, and I am motivated to improve my skills for my future career in the IT field.
        </p>
    </section>

    <!-- HOBBIES -->
    <section class="card" id="hobbies">
        <h2>Hobbies And Interests</h2>
        <ul>
            <li>Drag Diesel Cars</li>
            <li>Playing Fps Games</li>
            <li>Watching videos</li>
            <li>Browsing in the media platforms</li>
        </ul>
    </section>

    <!-- SKILLS -->
    <section class="card" id="skills">
        <h2>Skills</h2>
        <ul class="skills">
            <li>Basic Web Design</li>
            <li>Editor</li>
            <li>Coding</li>
        </ul>
    </section>

    <!-- CONTACT -->
    <section class="card" id="contact">
        <h2>Contact Information</h2>
        <p>Email: <strong>jayespinosa2112@gmail.com</strong></p>
        <p>Facebook: <strong>https://www.facebook.com/jay.espinosa.38265</strong></p>
        <p>Phone Number: <strong>09765349709</strong></p>
    </section>

</main>

<!-- FOOTER -->
<?php include('includes/footer.php')?>;

<script>
    document.getElementById("year").textContent = new Date().getFullYear();
</script>

</body>
</html>
