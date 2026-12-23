
<?php
require __DIR__ . '/connect.php';

// Get search, filter and page values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 10;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = '(m.Title LIKE :searchTitle OR m.Description LIKE :searchDescription)';
    $params['searchTitle'] = '%' . $search . '%';
    $params['searchDescription'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.CourseID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = '
    FROM Resource m
    LEFT JOIN Course c ON m.CourseID = c.CourseID
';

// Count matching resources
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int) ceil($totalRecords / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Get resources for current page
$sql = '
    SELECT
        m.ResourceID,
        m.Title,
        m.Description,
        m.CourseID,
        m.Image,
        c.CourseName
    ' . $fromSql . $whereSql . '
    ORDER BY m.ResourceID DESC
    LIMIT :limit OFFSET :offset
';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();

// Get courses for filter dropdown
$courseStmt = $pdo->prepare(
    'SELECT CourseID, CourseName FROM Course ORDER BY CourseName ASC'
);

$courseStmt->execute();

$courses = $courseStmt->fetchAll();

// Homepage resource data
$featuredCourses = $rows;
$beginnerCourses = $rows;

$courseSummaries = [];

foreach ($rows as $resource) {
    $courseSummaries[] = $resource['Title'];
}

$totalResources = $totalRecords;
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

                <!-- Add New Resource Button -->
                <p>
                    <a href="add.php" class="button">+ Add New Resource</a>
                </p>

                <!-- Search and Filter -->
                <form method="get" action="index.php" class="search-form">

                    <input
                        type="search"
                        name="q"
                        placeholder="Search learning resources..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <select name="filter">

                        <option value="">All Courses</option>

                        <?php foreach ($courses as $course): ?>

                            <option
                                value="<?= (int) $course['CourseID'] ?>"
                                <?= (string) $filter === (string) $course['CourseID'] ? 'selected' : '' ?>
                            >
                                <?= htmlspecialchars($course['CourseName']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <button type="submit">Search</button>

                    <a href="index.php">Reset</a>

                </form>

                <p>
                    Showing <?= count($featuredCourses) ?>
                    of <?= $totalRecords ?> resources.
                </p>

                <!-- Display Resources -->
                <div class="gallery">

                    <?php if (count($featuredCourses) > 0): ?>

                        <?php foreach ($featuredCourses as $index => $course): ?>

                            <article class="card <?= $index === 0 ? 'feature' : '' ?>">

                                <?php if (!empty($course['Image'])): ?>

                                    <img
                                        src="uploads/<?= htmlspecialchars($course['Image']) ?>"
                                        alt="<?= htmlspecialchars($course['Title']) ?>"
                                    >

                                <?php endif; ?>

                                <div class="card-body">

                                    <p class="card-meta">
                                        <?= sprintf("%02d", $index + 1) ?>
                                        |
                                        <?= htmlspecialchars(strtoupper($course['CourseName'] ?? 'RESOURCE')) ?>
                                    </p>

                                    <h3>
                                        <?= htmlspecialchars($course['Title']) ?>
                                    </h3>

                                    <p>
                                        <?= htmlspecialchars($course['Description']) ?>
                                    </p>

                                    <p>
                                        Course:
                                        <?= htmlspecialchars($course['CourseName'] ?? 'Not assigned') ?>
                                    </p>

                                    <a href="#modules">Explore Module →</a>

                                    <a href="edit.php?id=<?= (int) $course['ResourceID'] ?>">Edit</a>

                                    <a href="delete.php?id=<?= (int) $course['ResourceID'] ?>">Delete</a>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No resources found. Try another search.</p>

                    <?php endif; ?>

                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <?php
                            $linkParams = ['page' => $i];

                            if ($search !== '') {
                                $linkParams['q'] = $search;
                            }

                            if ($filter !== '') {
                                $linkParams['filter'] = $filter;
                            }

                            $url = 'index.php?' . http_build_query($linkParams);
                            ?>

                            <a
                                href="<?= htmlspecialchars($url) ?>"
                                <?= $i === $page ? 'class="active"' : '' ?>
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                    </div>

                <?php endif; ?>

            </section>

            <!-- Beginner Courses -->
            <section class="section">

                <p class="eyebrow">START LEARNING</p>
                <h2>Beginner Courses</h2>

                <div class="gallery">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="card">

                            <div class="card-body">

                                <h3>
                                    <?= htmlspecialchars($course['Title']) ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($course['Description']) ?>
                                </p>

                                <p>
                                    Course:
                                    <?= htmlspecialchars($course['CourseName'] ?? 'Not assigned') ?>
                                </p>

                                <a href="edit.php?id=<?= (int) $course['ResourceID'] ?>">Edit</a>

                                <a href="delete.php?id=<?= (int) $course['ResourceID'] ?>">Delete</a>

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

                        <li><?= htmlspecialchars($summary) ?></li>

                    <?php endforeach; ?>

                </ul>

                <p>
                    <strong>
                        Total resources: <?= $totalResources ?>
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
                        <a href="https://www.w3schools.com/html/">HTML Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/css/">CSS Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/sql/">SQL Tutorials</a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/">W3Schools</a>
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
