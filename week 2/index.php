
<?php
require_once 'function.php';

// Learning resources stored in a multidimensional array
$featuredCourses = [

    [
        "title" => "Web Development",
        "description" => "Learn how websites are designed and developed using HTML, CSS and basic programming concepts.",
        "image" => "Computer screen showing web development.png",
        "alt" => "Computer screen showing web development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Computer Networks",
        "description" => "Understand network devices, communication, protocols and how computer networks operate.",
        "image" => "Computer networking equipment.png",
        "alt" => "Computer networking equipment",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Linux Fundamentals",
        "description" => "Practise Linux commands, file management, user permissions and basic server administration.",
        "image" => "Linux operating system terminal.png",
        "alt" => "Linux operating system terminal",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Database Systems",
        "description" => "Understand databases, SQL queries, data organisation and basic database security.",
        "image" => "Database information displayed on a screen.png",
        "alt" => "Database information displayed on a screen",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ],

    [
        "title" => "Cyber Security Basics",
        "description" => "Learn about common cyber threats, online safety, passwords and ways to protect digital information.",
        "image" => "Student working on a cybersecurity computer lab.png",
        "alt" => "Student working on a cybersecurity computer lab",
        "category" => [
            "Level" => "Advanced",
            "Length" => "6 weeks"
        ]
    ]

];


// Task 3: Use built-in array functions

// Filter beginner courses
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

// Create course summaries
$courseSummaries = getCourseSummaries($featuredCourses);

// Calculate total study time
$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cyber Learning Hub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header and Navigation -->
    <header>
        <nav>

            <div class="logo">
                <h2>Cyber<span>Hub.</span></h2>
                <p>Student Learning Platform</p>
            </div>

            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#modules">Modules</a></li>
                <li><a href="#labs">Practical Labs</a></li>
                <li><a href="#media">Media</a></li>
            </ul>

        </nav>
    </header>


    <!-- Main Page Layout -->
    <main>

        <div class="content">

            <!-- Hero Section -->
            <section class="hero" id="home">

                <div class="hero-text">

                    <p class="eyebrow">WELCOME TO CYBER LEARNING HUB</p>

                    <h1>Learn. Practice.<br>Stay Secure.</h1>

                    <p>
                        Your learning space for cybersecurity, networking,
                        programming and technology. Explore study materials,
                        improve your technical knowledge and develop practical skills.
                    </p>

                    <a href="#resources" class="button">Explore Resources</a>

                </div>

                <div class="hero-image">
                    <img src="Cybersecurity and digital technology.png"
                         alt="Cybersecurity and digital technology">
                </div>

            </section>


            <!-- Learning Resources -->
            <section class="section" id="resources">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">LEARN SOMETHING NEW</p>
                        <h2>Learning Resources</h2>
                    </div>

                    <p>Explore different areas of technology</p>

                </div>


                <!-- Display all courses using foreach -->
                <div class="gallery">

                    <?php foreach ($featuredCourses as $index => $course): ?>

                        <article class="card <?php echo $index === 0 ? 'feature' : ''; ?>">

                            <img src="<?php echo $course['image']; ?>"
                                 alt="<?php echo $course['alt']; ?>">

                            <div class="card-body">

                                <p class="card-meta">
                                    <?php echo sprintf("%02d", $index + 1); ?>
                                    | <?php echo strtoupper($course['title']); ?>
                                </p>

                                <h3>
                                    <?php echo $course['title']; ?>
                                </h3>

                                <p>
                                    <?php echo $course['description']; ?>
                                </p>

                                <p>
                                    Level: <?php echo $course['category']['Level']; ?>
                                </p>

                                <p>
                                    Duration: <?php echo $course['category']['Length']; ?>
                                </p>

                                <a href="#modules">Explore Module →</a>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Beginner Courses Section -->
            <section class="section">

                <p class="eyebrow">START LEARNING</p>
                <h2>Beginner Courses</h2>

                <div class="gallery">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="card">

                            <img src="<?php echo $course['image']; ?>"
                                 alt="<?php echo $course['alt']; ?>">

                            <div class="card-body">

                                <h3><?php echo $course['title']; ?></h3>

                                <p><?php echo $course['description']; ?></p>

                                <p>
                                    Duration: <?php echo $course['category']['Length']; ?>
                                </p>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Course at a Glance -->
            <section class="section">

                <p class="eyebrow">QUICK OVERVIEW</p>
                <h2>Course at a Glance</h2>

                <ul>
                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?php echo $summary; ?></li>

                    <?php endforeach; ?>
                </ul>

                <p>
                    <strong>
                        Total study time:
                        <?php echo $totalWeeks; ?> weeks
                    </strong>
                </p>

            </section>


            <!-- Modules Section -->
            <section class="section" id="modules">

                <div class="section-heading">

                    <div>
                        <p class="eyebrow">YOUR STUDY PLAN</p>
                        <h2>Popular Study Modules</h2>
                    </div>

                </div>

                <div class="module-grid">

                    <article class="module">
                        <span>01</span>
                        <h3>HTML & CSS</h3>
                        <p>
                            Learn webpage structure, styling, layouts,
                            Flexbox and CSS Grid.
                        </p>
                    </article>

                    <article class="module">
                        <span>02</span>
                        <h3>Networking</h3>
                        <p>
                            Study IP addresses, network communication
                            and common protocols.
                        </p>
                    </article>

                    <article class="module">
                        <span>03</span>
                        <h3>Linux Administration</h3>
                        <p>
                            Practise terminal commands, file permissions
                            and server management.
                        </p>
                    </article>

                    <article class="module">
                        <span>04</span>
                        <h3>Database Systems</h3>
                        <p>
                            Understand SQL, tables, records
                            and database organisation.
                        </p>
                    </article>

                </div>

            </section>


            <!-- Practical Labs -->
            <section class="section labs" id="labs">

                <p class="eyebrow">LEARNING BY DOING</p>

                <h2>Practical Learning & Labs</h2>

                <p>
                    Practical activities help students understand how
                    theoretical concepts work in real situations.
                    Use these activities to improve your technical knowledge.
                </p>

                <div class="lab-grid">

                    <div class="lab-item">
                        <h3>Linux Commands</h3>
                        <p>
                            Practise basic terminal commands, directories,
                            files and user permissions.
                        </p>
                    </div>

                    <div class="lab-item">
                        <h3>Network Practice</h3>
                        <p>
                            Understand network connections, IP addresses
                            and basic troubleshooting.
                        </p>
                    </div>

                    <div class="lab-item">
                        <h3>Web Development</h3>
                        <p>
                            Create simple webpages using HTML elements
                            and CSS styling.
                        </p>
                    </div>

                </div>

            </section>


            <!-- Study Tips -->
            <section class="section tips">

                <p class="eyebrow">STUDY SMARTER</p>

                <h2>Tips for Cyber Security Students</h2>

                <ul>
                    <li>Practise technical concepts regularly instead of only reading notes.</li>
                    <li>Use practical labs to understand how systems work.</li>
                    <li>Keep your study materials and notes organised.</li>
                    <li>Learn basic networking and operating system concepts.</li>
                    <li>Follow cybersecurity news and learn about new threats.</li>
                </ul>

            </section>


            <!-- Multimedia Section -->
            <section class="section media" id="media">

                <p class="eyebrow">WATCH AND LISTEN</p>

                <h2>Learning Media</h2>

                <p>
                    Use educational videos and audio materials
                    to support your learning.
                </p>

                <div class="media-grid">

                    <div class="media-box">

                        <h3>Video Tutorial</h3>

                        <video controls>
                            <source src="videoplayback.mp4" type="video/mp4">
                            Your browser does not support video.
                        </video>

                        <p>Watch a tutorial to improve your technical knowledge.</p>

                    </div>

                    <div class="media-box">

                        <h3>Audio Learning</h3>

                        <audio controls>
                            <source src="videoplayback.mp3" type="audio/mpeg">
                            Your browser does not support audio.
                        </audio>

                        <p>Listen to educational audio and lecture materials.</p>

                    </div>

                </div>

            </section>


            <!-- Announcements -->
            <section class="section announcements">

                <p class="eyebrow">STUDENT NOTICEBOARD</p>

                <h2>Latest Announcements</h2>

                <article class="announcement">

                    <h3>Keep Practising Your HTML and CSS</h3>

                    <p>
                        Continue developing your webpages and practise
                        different layouts using Flexbox and CSS Grid.
                    </p>

                </article>

                <article class="announcement">

                    <h3>Organise Your Learning Materials</h3>

                    <p>
                        Keep your tutorials, notes and practical exercises
                        organised for easier revision.
                    </p>

                </article>

            </section>

        </div>


        <!-- Sidebar -->
        <aside>

            <div class="profile">

                <p class="eyebrow">ABOUT THIS PLATFORM</p>

                <figure>

                    <img src="Student studying cybersecurity.png"
                         alt="Student studying cybersecurity">

                    <figcaption>Cyber Security Student</figcaption>

                </figure>

                <h2>About CyberHub</h2>

                <p>
                    CyberHub is a student learning platform designed
                    to provide useful academic resources, tutorials
                    and practical learning materials.
                </p>

            </div>


            <div class="sidebar-section">

                <h3>Study Modules</h3>

                <ul>
                    <li>Web Development</li>
                    <li>Computer Networking</li>
                    <li>Linux Fundamentals</li>
                    <li>Database Systems</li>
                    <li>Cyber Security</li>
                </ul>

            </div>


            <div class="sidebar-section">

                <h3>Useful Resources</h3>

                <ul>

                    <li>
                        <a href="https://www.w3schools.com/html/">
                            HTML Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/">
                            CSS Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/sql/">
                            SQL Tutorials
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/">
                            W3Schools
                        </a>
                    </li>

                </ul>

            </div>


            <div class="sidebar-section reminder">

                <h3>Study Reminder</h3>

                <p>
                    Consistent practice and curiosity are important
                    for developing technical skills.
                </p>

            </div>

        </aside>

    </main>


    <!-- Footer -->
    <footer>

        <div class="footer-content">

            <div>
                <h2>Cyber<span>Hub.</span></h2>
                <p>Learn. Practice. Stay Secure.</p>
            </div>

            <p>Student Learning Resource Platform</p>

        </div>

        <div class="copyright">

            <p>
                &copy; 2026 CyberHub. Created for educational purposes.
            </p>

        </div>

    </footer>

</body>
</html>
