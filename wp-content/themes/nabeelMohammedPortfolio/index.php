<?php
/*
 * Template Name: Portfolio
 */
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nabeel Mohammed</title>

    <style>
        /* RESET */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
            scroll-behavior: smooth;
        }

        body {
            background-color: black;

            /* SCROLL SNAP */
            scroll-snap-type: y mandatory;
            overflow-y: scroll;
        }

        h1, h2, h3, p {
            color: whitesmoke;
        }

        /* EACH SECTION FULL SCREEN */
        section {
            height: 100vh;
            scroll-snap-align: start;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* NAVBAR */
        .nav {
            position: absolute;
            top: 20px;
            left: 20px;

            display: flex;
            gap: 25px;
        }

        .header-section {
            color: whitesmoke;
            text-decoration: none;
            font-size: 18px;
        }

        /* HERO TEXT */
        .heading {
            text-align: center;
            font-size: 22.5vh;
            line-height: 0.9;
        }

        /* OPTIONAL SECTION COLORS (for testing) */
        .section-one {
            background-color: black;
        }

        .section-two {
            background-color: #111;
        }

        .contact-footer{
            display: flex;
            justify-content: right;
            text-decoration: none;
        }

    </style>
</head>

<body>

    <section class="section-one">
        <header>
            <div class="nav">
                <a class="header-section" href="#work">Work</a>
                <a class="header-section" href="#about">About</a>
                <a class="header-section" href="#contact">Contact</a>
            </div>
        </header>

        <p>Aspiring DevSecOps Engineer</p>
        <h1 class="heading">Nabeel<br>Mohammed</h1>
        
        <div class="contact-footer">
            <a href="#">nabeelmohammed0606@gmail.com</a>
            <a href="#">+1(868)485-5797</a>
            <a href="https://www.linkedin.com/in/nabeel-mohammed06/">Linkedin</a>
            <a href="https://github.com/nabeelmohammed0606">Github</a>
        </div>
    </section>

    <section class="section-two" id="work">
        <h1>Work Section</h1>
    </section>

    <section id="about">
        <h1>About Section</h1>
    </section>

    <section id="contact">
        <h1>Contact Section</h1>
    </section>

</body>

</html>