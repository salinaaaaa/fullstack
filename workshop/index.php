<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnHub</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>LearnHub</h1>

    <nav>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
    </nav>
</header>

<main>

    <section>

        <h2>Student Learning Resource Platform</h2>

        <p>
            Access learning resources, tutorials, study materials and academic updates.
        </p>

        <!-- Courses Section -->
        <section id="courses">

            <h2>Courses</h2>

            <div class="cards">

                <article class="card">
                    <h3>Web Development</h3>
                    <p>Learn HTML, CSS and JavaScript.</p>
                </article>

                <article class="card">
                    <h3>Database Systems</h3>
                    <p>Learn SQL and database design.</p>
                </article>

                <article class="card">
                    <h3>Programming Fundamentals</h3>
                    <p>Build problem-solving skills.</p>
                </article>

            </div>

        </section>

        <!-- Resources Section -->
        <section id="resources">

            <h2>Learning Resources</h2>

            <figure>
                <img src="images/study.jpg" alt="Online learning resources">
                <figcaption>Online Learning Resources</figcaption>
            </figure>

            <div class="gallery">
                <img src="images/study.jpg" alt="Study material">
                <img src="images/study.jpg" alt="Tutorial resource">
                <img src="images/study.jpg" alt="Learning guide">
            </div>

            <h3>Useful Links</h3>

            <ul>
                <li>
                    <a href="https://www.w3schools.com" target="_blank">
                        W3Schools
                    </a>
                </li>

                <li>
                    <a href="https://developer.mozilla.org" target="_blank">
                        MDN Web Docs
                    </a>
                </li>

                <li>
                    <a href="https://www.coursera.org" target="_blank">
                        Coursera
                    </a>
                </li>
            </ul>

        </section>

        <!-- Media Section -->
        <section id="media">

            <h2>Video Tutorial</h2>

            <video controls>
                <source src="videos/8085790-uhd_4096_2160_25fps.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>

            <h2>Educational Audio</h2>

            <audio controls>
                <source src="audio/music.mp3" type="audio/mpeg">
                Your browser does not support the audio element.
            </audio>

        </section>

    </section>

    <!-- Sidebar -->
    <aside>

        <h2>Announcements</h2>

        <ul>
            <li>Workshop due Friday</li>
            <li>New learning materials available</li>
            <li>Revision resources uploaded</li>
            <li>Assignment submission opens next week</li>
        </ul>

    </aside>

</main>

<footer>
    <p>&copy; 2026 LearnHub Student Learning Resource Platform</p>
</footer>

</body>
</html>