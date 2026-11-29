<?php
header("Cache-Control: public, max-age=300"); // 5 minutes — keeps the page fresh after updates (CSS/images are cached long-term via .htaccess)
header('Access-Control-Allow-Origin: localhost');
header("Access-Control-Allow-Credentials: true");
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Origin, Content-Type, X-Auth-Token , Authorization, Accept');

function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

// Company details (name, contacts, GSTIN, address, profiles), shared with the academy: edit config/company.php.
$company = require __DIR__ . '/config/company.php';

$contactEmail = $company['email'];
$contactPhone = $company['phone_display'];
$gstin        = $company['gstin'];
$careersEmail = $company['email'];   // where job applications are sent

// Unify Academy courses shown to students & graduates (keep in sync with academy/config/academy.php).
$academyCourses = ['6-Week Industrial Training', '6-Month Industrial Training', 'PHP & Laravel', 'JavaScript & Node.js', 'React', 'Python'];

// Open positions shown in the Careers section. Remove a role when it's filled;
// the section switches to a general "send us your CV" message when this list is empty.
$openRoles = [
    ['title' => 'Backend Developer',  'detail' => 'Full-stack & backend — PHP / Laravel, Node.js'],
    ['title' => 'Frontend Developer', 'detail' => 'Vue, React, Next.js'],
];

// Pre-filled email for job applicants (mailto subject + body).
function careersMailto($email, $role = '') {
    return 'mailto:' . $email
        . '?subject=' . rawurlencode('Job application — ' . ($role !== '' ? $role : '[Role]'))
        . '&body=' . rawurlencode("Hi Unify Coding team,\n\nRole I'm applying for: " . $role . "\nYears of experience:\nPortfolio / GitHub:\nLinkedIn:\n\nA little about me:\n\n\n(Please attach your CV.)");
}
$careersMailto = careersMailto($careersEmail);

// Public profiles — used on the team cards, the Upwork badge and the contact section.
$profiles = $company['profiles'];

// Upwork stats shown in the testimonials badge — update as the profiles change.
$upwork = [
    'jss'     => '100%',
    'members' => [
        ['name' => 'Sachin', 'url' => $profiles['upwork_sachin'], 'jobs' => 29, 'hours' => 6810, 'badge' => 'Top Rated'],
        ['name' => 'Rahul',  'url' => $profiles['upwork_rahul'],  'jobs' => 11, 'hours' => 1224, 'badge' => ''],
    ],
];
$upworkJobs  = array_sum(array_column($upwork['members'], 'jobs'));
$upworkHours = array_sum(array_column($upwork['members'], 'hours'));

// Hours worked outside Upwork: a fixed base plus a monthly amount that adds itself
// automatically for every full month since 'since' (no manual updates needed).
$offlineHours = [
    'base'    => 1594,          // hours already worked outside Upwork as of 'since'
    'monthly' => 70,            // hours added automatically each month
    'since'   => '2026-11-30',  // date the base figure was recorded
];
$monthsElapsed = 0;
try {
    $diff = (new DateTime($offlineHours['since']))->diff(new DateTime('today'));
    $monthsElapsed = $diff->invert ? 0 : $diff->y * 12 + $diff->m;
} catch (Exception $ex) {
    $monthsElapsed = 0;
}
$totalHours = $upworkHours + $offlineHours['base'] + $offlineHours['monthly'] * $monthsElapsed;

// Years of experience — counts up automatically each year from the career start date.
$careerStart = '2015-11-01';   // first role (Web Developer, Mobilyte — Nov 2015)
$yearsExperience = (new DateTime($careerStart))->diff(new DateTime('today'))->y;

// "By the numbers" counters in the About section. They count up when scrolled into view.
// Set 'value' => null to hide a stat.
$stats = [
    ['value' => $upworkJobs,  'suffix' => '+', 'label' => 'Projects completed'],
    ['value' => 30,           'suffix' => '+', 'label' => 'Clients served'],
    ['value' => $totalHours,  'suffix' => '+', 'label' => 'Hours of work logged'],   // Upwork + outside work
    ['value' => $yearsExperience, 'suffix' => '+', 'label' => 'Years of experience'],
    ['value' => 100,          'suffix' => '%', 'label' => 'Upwork Job Success'],
];
$stats = array_values(array_filter($stats, function ($st) { return $st['value'] !== null; }));

$nav = [
    'about'        => 'About',
    'services'     => 'Services',
    'work-process' => 'Process',
    'testimonials' => 'Testimonials',
    'skills'       => 'Skills',
    'team'         => 'Team',
    'contact'      => 'Contact',
];

$services = [
    ['Web Development', 'web-devlopment.png', 'Our agency follows different stages of web development which include information gathering, planning, design, coding, testing, review and launch, and maintenance.'],
    ['Web & Mobile Design', 'design.png', 'To optimize the web experience for mobile users, our design team always focuses on mobile-first and responsive design.'],
    ['Mobile Development', 'mobile.png', 'Our main focus is on cross-platform, hybrid-web, and progressive web applications — installable software bundles, backend services such as data access with an API, and testing on target devices.'],
    ['QA & Testing', 'qa.png', 'Determining whether a product or service meets specified requirements. Our QA team performs both manual and automated testing for the product.'],
    ['Software Development', 'dev.png', 'We also provide other software development such as API development, backend development, security software development, and cloud computing.'],
    ['eCommerce', 'ecommerce.png', 'Great experience with online stores, B2B and B2C marketplaces, logistics, and warehouse management. We develop eCommerce ERPs and integrate different payment solutions.'],
    ['DevOps', 'devops.png', 'Every team member follows the Agile process — understanding requirements, implementing development, testing and automation tooling, IT infrastructure, and planning team structure and project management.'],
    ['MVP & Prototyping', 'settings.png', 'We build mocks and interactive prototypes using tools like Figma, Adobe XD, and Sketch — with real UI components and responsive support.'],
];

// Reviews for Sachin — shown first in the testimonials carousel.
$sachinTestimonials = [
    ['Danny', 'Full Stack Developer', 5, 'Sachin is an outstanding developer. He delivered high-quality work, understood complex technical requirements quickly, and communicated clearly throughout the project.'],
    ['Jacob', 'Content Collaboration Partnership', 5, 'Great experience working with Sachin! He did everything on time and with great attention to detail. Would definitely hire again.'],
    ['Cheyne', 'Frontend Developer (Tailwind CSS)', 5, 'great guy, fun and easy to work with!'],
    ['Cole', 'Full-stack Next.js Web Developer', 5, 'Sachin is a pleasure to work with! His attention to detail is incredible and his delivery times are unmatched! Thank you so much for your work!'],
    ['Vikas Singhal, InstaWP', 'Product Manager for SaaS', 5, 'You’ve been doing a great job Sachin. You have a knack for adding creativity to any task and helping streamline tasks that help everyone on the team. You have grown a lot in your role since joining us. Thank you for all your hard work and let us know if there’s any way we can support you in your tasks.'],
    ['Cole', 'Next.js Website Update', 5, 'As always, was a pleasure working with you. Sachin delivers on time and does extremely quality work every time. Looking forward to doing more work with you.'],
    ['Cole', 'Front End Web Developer for Landing Page', 5, "Sachin is a very reliable developer. We are beyond happy with his ability to understand the task properly and deliver exceptionally.

    When it came to revisions, Sachin was quick to implement them.

    10/10 would recommend Sachin for anyone considering him.

    He works VERY well with the other members of our team."],
    ['Cole', 'Full-Stack Developer for Web & API Development', 5, "Sachin was an absolute pleasure to work with. Him and his team worked very efficiently and delivered the product in record time. I almost don't want to leave a review because I'm worried he's gonna be found by other teams and we won't be able to work with him as much lol! In all seriousness, his stuff is top notch and he has one of the best teams we have worked with on all of Upwork. We will be working more with Sachin and his team in the future, and wish him and his team all the best in their endeavors!"],
    ['Lobby', 'React Project', 5, 'Sachin did a great job. I will, without any doubts, work with him again !'],
    ['Johnny Gilbert', 'Audit React Code', 5, 'Sachin was great to work with. He is very diligent and intelligent and communicates quickly. I will hire him again for any full stack Dev work'],
    ['Jan Bijster', 'Small Project with Alpine.js', 5, 'Great code, quick response, a job well done!'],
    ['Kiran Kumar', 'Ongoing Vue3/Node.js/MongoDB Development', 5, 'Sachin and his team are very professional and deliver the work with good collaboration with us. Its has been a successful project. We will have more projects with them'],
    ['Kiran Kumar', 'Ongoing Vue3 Development', 5, 'Great working with Sachin on a longer term Vue3 Project. Will continue to work on other projects'],
    ['Moshe Herr', 'Gorin Systems LLC · Fullstack Laravel Developer', 5, 'great work'],
    ['Vikas Singhal', 'ExpressTech Systems · Laravel + VueJS Developer for SaaS', 5, 'Sachin is a super talented individual. I loved working with him, he grasp of complex issues is very very quick. Would love to work with again!'],
    ['Kiran Kumar', 'Migrate Vue 2 Project to Vue 3', 5, 'Sachin did a very good job on our Vue 2 to Vue 3 conversion. He provided various detailed solutions in cases of packages that didn\'t easily convert over. Highly recommend'],
    ['Nathan Gwilliam', 'Gwilliam, LLC · Senior Laravel Developer', 4.7, 'Thank you for your work on this project.'],
    ['Jan Bijster', 'Laravel 8 / Vue.js Application', 5, 'Very happy with Sachins work, he follows best practices and uses modern techniques. And that at a competitive rate and with quick response to messages.'],
    ['Sumit', 'Yuva Technology · MongoDB & Node with PHP', 5, 'He is well experienced in technical skill, He completed the job on time'],
    ['Nisha Bhatt', 'Aspiring Minds · Vue.js Subject Matter Expert', 5, 'Excellent work delivered by Sachin! I am glad that I got the opportunity to work with him. His communication was top-notch, he met all deadlines, and his skills were reasonably strong. At one point I asked for an additional milestone and he accepted it and finished it smoothly. He gave proper time to this project, he solved all of my doubts and provide detailed comments. I enjoyed working with Sachin and will likely have additional jobs for him in the future.'],
    ['Sumit', 'Yuva Technology · Laravel REST APIs & Version Upgrade', 5, 'Working with Sachin was a great experience. He works fast and effectively. He follows the best practices for APIs development. Communication was clear at all times and he provided all the support needed to troubleshoot and successfully deploy the solution. Highly recommended.'],
];

// Reviews for Rahul — shown after Sachin's.
$rahulTestimonials = [
    ['Upwork client', 'Figma Design', 5, 'Great communication and excellent deliverables! Exactly what we were looking for. Thanks Rahul!'],
    ['Upwork client', 'HTML/CSS Pages for an Existing Website', 5, 'Rahul did a perfect job. I will definitely work with him again !'],
    ['Upwork client', 'UX/UI Design for a Vue3 Application', 5, 'Rahul is very professional and delivered the work with good collaboration with us. Its has been a successful project. We will have more projects with him'],
    ['Erika Ishikawa', 'DXIA HD · Mockup to HTML UI Design', 5, 'The output was delivered on time and the quality was great. We will order other projects in the future.'],
    ['Jan Bijster', 'Laravel/Vue Project', 4.8, 'Rahul delivered good work and everything nice in time.'],
    ['Rabiul Islam', 'Gray Corp · Landing Page Design (Bootstrap)', 5, 'Rahul is a skilled web designer. He went above and beyond to meet our expectation. Highly recommended.'],
    ['Docket Team', 'PSD/XD to Responsive HTML/CSS', 5, 'Rahul delivered good work on this website HTML/CSS development and I enjoyed working with him. His communication was top-notch, he met all deadlines, and his skills were reasonably strong. I delivered pixel to pixel response pages on time. I enjoyed working with Rahul and will likely have additional jobs for him in the future.'],
];

$testimonials = array_merge($sachinTestimonials, $rahulTestimonials);

$skills = [
    'backend' => ['Backend', [
        ['PHP', 'php'], ['Laravel', 'laraval'], ['Yii', 'yii'], ['Symfony', 'symfony'], ['CakePHP', 'cakephp'],
        ['CodeIgniter', 'codeigniter'], ['Phalcon', 'phalcon'], ['Node.js', 'node'], ['Express.js', 'express'], ['Python', 'python'],
        ['GraphQL', 'graphql'], ['RabbitMQ', 'rabbitmq'],
    ]],
    'frontend' => ['Frontend', [
        ['JavaScript', 'javascript'], ['TypeScript', 'typescript'], ['React', 'react'], ['Next.js', 'nextjs'], ['Vue.js', 'vue'],
        ['Angular', 'angular'], ['Alpine.js', 'alpinejs'], ['HTML5', 'html'], ['CSS3', 'css'], ['Sass', 'sass'],
        ['Tailwind', 'tailwind'], ['Bootstrap', 'bootstrap'],
    ]],
    'databases' => ['Databases', [
        ['MySQL', 'mysql'], ['PostgreSQL', 'postgresql'], ['MariaDB', 'mariadb'], ['MongoDB', 'mongo4'], ['Redis', 'redis'],
    ]],
    'mobile' => ['Mobile', [
        ['React Native', 'react-native'], ['Capacitor', 'capacitor'], ['PWA', 'pwa'],
    ]],
    'cloud' => ['Cloud & DevOps', [
        ['AWS', 'aws'], ['DigitalOcean', 'digitalocean'], ['Docker', 'docker'], ['Git', 'git'], ['CI/CD', 'cicd'],
    ]],
    'uiux' => ['UI/UX Design', [
        ['Figma', 'figma'], ['Adobe XD', 'xd'], ['Photoshop', 'photoshop'], ['Illustrator', 'illustrator'],
    ]],
];

$team = [
    ['Sachin', 'Full-Stack Developer', 'sachin.png', [
        'Upwork' => $profiles['upwork_sachin'], 'GitHub' => $profiles['github'], 'Stack Overflow' => $profiles['stackoverflow'],
    ]],
    ['Vaibhav', 'Full-Stack Developer', 'vaibhav.png', []],
    ['Rahul', 'UI/UX Designer', 'rahul.png', [
        'Upwork' => $profiles['upwork_rahul'],
    ]],
];

$marquee = ['Web Development', 'Mobile Apps', 'UI/UX Design', 'eCommerce', 'DevOps', 'QA & Testing', 'Cloud', 'MVP & Prototyping'];

$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$star  = '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.25 4.1 1 5.85L10 14.9l-5.25 2.75 1-5.85L1.5 7.7l5.9-.9z"/></svg>';
// Partially filled star: $fill is 0–1, $id must be unique on the page.
function partialStar($fill, $id) {
    $pct = round($fill * 100);
    return '<svg viewBox="0 0 20 20" aria-hidden="true"><defs><linearGradient id="' . $id . '"><stop offset="' . $pct . '%" stop-color="var(--accent)"/><stop offset="' . $pct . '%" stop-color="currentColor"/></linearGradient></defs><path fill="url(#' . $id . ')" d="M10 1.5l2.6 5.3 5.9.9-4.25 4.1 1 5.85L10 14.9l-5.25 2.75 1-5.85L1.5 7.7l5.9-.9z"/></svg>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-PHZCVLZ4EB"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-PHZCVLZ4EB');
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Unify Coding — Web, Mobile App Development &amp; Design Agency</title>
    <meta name="title" content="Unify Coding">
    <meta name="author" content="Sachin Kumar">
    <meta name="description" content="An agile team of creative thinkers, designers and developers who are focused on designing and building the right digital products for your growth.">
    <meta name="robots" content="index,follow">
    <meta name="keywords" content="Web, Mobile App, Web Development Agency, Web Designing Agency, website design &amp; development company in india, best website design company, mobile app development company, digital marketing company, usability testing agency">
    <meta name="geo.region" content="IN-PB">
    <meta name="geo.placename" content="Ambala City">
    <meta name="geo.position" content="30.389589;76.773973">
    <meta name="ICBM" content="30.389589, 76.773973">
    <meta name="theme-color" content="#f6f5f1">
    <link rel="canonical" href="https://unifycoding.com/">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://unifycoding.com/">
    <meta property="og:title" content="Unify Coding — Web, Mobile App Development &amp; Design Agency">
    <meta property="og:description" content="An agile team of creative thinkers, designers and developers who are focused on designing and building the right digital products for your growth.">
    <meta property="og:image" content="https://unifycoding.com/assets/images/logo.svg">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">
    <link rel="icon" type="image/png" href="assets/images/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="assets/images/favicon-16x16.png" sizes="16x16">

    <link rel="preload" href="assets/font/jaapokki-regular.woff" as="font" type="font/woff" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="assets/css/site.css?v=<?php echo filemtime(__DIR__ . '/assets/css/site.css'); ?>">

    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Unify Coding",
        "url": "https://unifycoding.com/",
        "logo": "https://unifycoding.com/assets/images/logo.svg",
        "email": "<?php echo $contactEmail; ?>",
        "telephone": "<?php echo e($contactPhone); ?>",
        "address": { "@type": "PostalAddress", "addressLocality": "Ambala City", "addressCountry": "IN" }
    }
    </script>
    <script>document.documentElement.classList.add('js');</script>
</head>

<body>
    <a class="visually-hidden" href="#main">Skip to content</a>

    <!-- Header -->
    <header class="site-header" id="top">
        <div class="container nav">
            <a class="brand" href="https://unifycoding.com" aria-label="Unify Coding home">
                <img src="assets/images/logo.svg" alt="Unify Coding" width="147" height="22">
            </a>
            <nav aria-label="Primary">
                <ul class="nav-links" id="nav-links">
                    <?php foreach ($nav as $id => $label): ?>
                        <li><a href="#<?php echo $id; ?>"><?php echo e($label); ?></a></li>
                    <?php endforeach; ?>
                    <li><a class="nav-external" href="<?php echo e($profiles['academy']); ?>" target="_blank" rel="noopener">Academy <span aria-hidden="true">↗</span></a></li>
                    <li><a class="btn btn-primary mobile-cta" href="mailto:<?php echo $contactEmail; ?>">Start a project <?php echo $arrow; ?></a></li>
                </ul>
            </nav>
            <div class="nav-cta">
                <a class="btn btn-primary" href="mailto:<?php echo $contactEmail; ?>">Start a project <?php echo $arrow; ?></a>
                <button class="nav-toggle" type="button" aria-controls="nav-links" aria-expanded="false" aria-label="Toggle navigation"><span></span></button>
            </div>
        </div>
    </header>

    <main id="main">
        <!-- Hero -->
        <section id="home" class="hero">
            <div class="hero-grid-bg" aria-hidden="true"></div>
            <div class="container">
                <span class="hero-badge"><span class="dot"></span> Hello, prospect — we're taking on new projects</span>
                <h1 class="display">
                    We are<br>
                    <span class="outline">unified</span> <span class="accent">coders</span>
                </h1>
                <div class="hero-bottom">
                    <p class="lead">A web, mobile app development &amp; design agency. An agile team of creative thinkers, designers and developers building the right digital products for your growth.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="mailto:<?php echo $contactEmail; ?>">Start a project <?php echo $arrow; ?></a>
                        <a class="btn btn-ghost" href="#services">Explore services</a>
                    </div>
                </div>
            </div>
            <div class="marquee" aria-hidden="true">
                <div class="marquee-track">
                    <?php for ($i = 0; $i < 2; $i++) foreach ($marquee as $m): ?><span><?php echo e($m); ?></span><?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- About -->
        <section id="about" class="section">
            <div class="container about-grid">
                <div class="about-media reveal">
                    <img src="assets/images/element/about--1.jpg" alt="Team reviewing project analytics around a table" loading="lazy" width="600" height="800">
                    <img src="assets/images/element/about--2.jpg" alt="Designers collaborating on a product" loading="lazy" width="600" height="800">
                    <div class="stamp" aria-hidden="true">
                        <svg viewBox="0 0 100 100">
                            <defs><path id="circle" d="M50,50 m-38,0 a38,38 0 1,1 76,0 a38,38 0 1,1 -76,0"/></defs>
                            <text><textPath href="#circle">Design · Develop · Deliver · </textPath></text>
                        </svg>
                    </div>
                </div>
                <div class="reveal">
                    <span class="eyebrow">About the agency</span>
                    <h2 class="display h2">Design-led.<br>Engineering-<span class="accent">driven.</span></h2>
                    <p class="lead" style="margin-top:24px">Our primary focus is on the development and design of your application. We've perfected agile teams of creative thinkers, designers, and developers who are focused on designing and building the right digital products for your growth.</p>
                    <ul class="values">
                        <li><span class="num">01</span><div><h3>Agile by default</h3><p>Short sprints, frequent releases, and a continuous feedback loop.</p></div></li>
                        <li><span class="num">02</span><div><h3>Mobile-first design</h3><p>Responsive interfaces prototyped in Figma before a line of code ships.</p></div></li>
                        <li><span class="num">03</span><div><h3>Built for growth</h3><p>Scalable architecture, tested and maintained long after launch.</p></div></li>
                    </ul>
                </div>
            </div>
            <div class="container">
                <dl class="stats reveal" style="--cols: <?php echo count($stats); ?>">
                    <?php foreach ($stats as $st): ?>
                        <div class="stat">
                            <dt><?php echo e($st['label']); ?></dt>
                            <dd><span class="count-up" data-target="<?php echo (int) $st['value']; ?>"><?php echo number_format($st['value']); ?></span><span class="accent"><?php echo e($st['suffix']); ?></span></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </section>

        <!-- Services -->
        <section id="services" class="section dark">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">What we do</span>
                        <h2 class="display h2">Services that take you from <span class="accent">idea</span> to launch</h2>
                    </div>
                    <p class="lead">End-to-end product work — strategy, design, engineering, testing and operations — under one roof.</p>
                </div>
                <div class="services-grid">
                    <?php foreach ($services as $i => [$title, $icon, $desc]): ?>
                        <article class="service reveal">
                            <span class="idx"><?php echo sprintf('%02d', $i + 1); ?></span>
                            <div class="icon"><img src="assets/images/services/<?php echo $icon; ?>" alt="" loading="lazy" width="30" height="30"></div>
                            <h3><?php echo e($title); ?></h3>
                            <p><?php echo e($desc); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Work process -->
        <section id="work-process" class="section">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">How we work</span>
                        <h2 class="display h2">Our work <span class="accent">process</span></h2>
                    </div>
                    <p class="lead">Four stages we follow to take every project from the first conversation to a happy client.</p>
                </div>

                <div class="process-steps reveal" role="tablist" aria-label="Work process">
                    <?php foreach (['Discuss', 'Creative Concept', 'Production', 'Happy Client'] as $i => $step): ?>
                        <button class="process-step" type="button" role="tab" id="step-tab-<?php echo $i; ?>" aria-controls="step-<?php echo $i; ?>" aria-selected="<?php echo $i === 0 ? 'true' : 'false'; ?>" tabindex="<?php echo $i === 0 ? '0' : '-1'; ?>">
                            <span class="n"><?php echo $i + 1; ?></span>
                            <span class="t"><?php echo e($step); ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>

                <div class="process-panel" role="tabpanel" id="step-0" aria-labelledby="step-tab-0">
                    <h3>The first thing to do in making software is to understand the <span class="accent">need of the customer.</span></h3>
                    <div class="body">
                        <p>We understand your words carefully and turn them into an accurate story. When all the information is gathered, we create an SRS document by following user stories and use cases. From finalizing the UI of the software to the user experience, everything is discussed.</p>
                        <p>A team can't start working until they have the business logic in mind. Software development is nothing if not malleable. Requirements are not written in ink — they are written in pencil, so to speak.</p>
                    </div>
                </div>

                <div class="process-panel" role="tabpanel" id="step-1" aria-labelledby="step-tab-1" hidden>
                    <h3>When the SRS is ready, we convert your <span class="accent">idea into deliverables.</span></h3>
                    <div class="body">
                        <p>We focus on creating transformational value, as it must be the end value of any technology implementation. Having an end-to-end vision with a continuous feedback loop and allowing experimentation for innovation is the best strategy. It allows you to fail fast and make quick course corrections. We balance the project management triangle: scope, budget and time.</p>
                        <p>We start with a minimum set of features that is acceptable, releasable and doesn't compromise on quality, and prioritize completing them first. Keeping scope, time and quality in mind, we make frequent, accretive deliveries to your end-users — focusing on sprints and incremental changes for continuous growth.</p>
                    </div>
                </div>

                <div class="process-panel" role="tabpanel" id="step-2" aria-labelledby="step-tab-2" hidden>
                    <h3>With requirements gathered and a team with full clarity, we move through the <span class="accent">development life cycle.</span></h3>
                    <ul class="phases">
                        <li><strong>Software design</strong><p>Decisions on architecture — design documents, coding guidelines, and the tools, practices, runtimes or frameworks that will meet the requirement specification.</p></li>
                        <li><strong>Software development</strong><p>Teams build the solution based on the design decisions, working with tech leads and project managers to unblock, decide and support. This stage ends once code is packaged and built.</p></li>
                        <li><strong>Test &amp; integration</strong><p>The implementation is packaged and tested for quality and performance — unit, integration and end-to-end tests, verification and defect reporting.</p></li>
                        <li><strong>Deployment</strong><p>The software is deployed into production and shared with its consumers and users.</p></li>
                        <li><strong>Maintenance</strong><p>Reviewing and monitoring network settings, infrastructure configuration and the performance of services in production.</p></li>
                    </ul>
                </div>

                <div class="process-panel" role="tabpanel" id="step-3" aria-labelledby="step-tab-3" hidden>
                    <h3>Wave with <span class="accent">clients.</span></h3>
                    <div class="body">
                        <p>We are always eager to hear from our clients and their end-users. In this phase of development, we convert their input into feedforward.</p>
                        <p>We monitor the performance and responsiveness of the application from the end-user's perspective, and share our opinion on marketing and business logic to make the application more reliable and consistent.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Testimonials -->
        <section id="testimonials" class="section testimonials">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">Testimonials</span>
                        <h2 class="display h2">What our clients <span class="accent">say</span></h2>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:end;gap:24px;flex-wrap:wrap">
                        <p class="lead">Our clients send us a bunch of smiles with our services — and we love them.</p>
                        <div class="carousel-controls">
                            <button class="icon-btn" type="button" data-carousel="prev" aria-label="Previous testimonials"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg></button>
                            <button class="icon-btn" type="button" data-carousel="next" aria-label="Next testimonials"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg></button>
                        </div>
                    </div>
                </div>
                <div class="carousel" id="carousel" tabindex="0" aria-label="Client testimonials">
                    <?php foreach ($testimonials as $qi => [$name, $company, $rating, $text]): ?>
                        <figure class="quote">
                            <div class="stars" role="img" aria-label="Rated <?php echo $rating; ?> out of 5">
                                <?php for ($s = 1; $s <= 5; $s++) echo $s <= $rating ? $star : '<span class="half">' . partialStar(max(0, $rating - $s + 1), 'star-' . $qi . '-' . $s) . '</span>'; ?>
                            </div>
                            <span class="qmark" aria-hidden="true">&ldquo;</span>
                            <blockquote class="clamp"><?php echo e($text); ?></blockquote>
                            <button class="read-more" type="button" hidden>Read more</button>
                            <footer>
                                <span class="avatar" aria-hidden="true"><?php echo e(mb_substr($name, 0, 1)); ?></span>
                                <figcaption class="who"><strong><?php echo e($name); ?></strong><?php if ($company): ?><span><?php echo e($company); ?></span><?php endif; ?></figcaption>
                            </footer>
                        </figure>
                    <?php endforeach; ?>
                </div>
                <div class="carousel-progress" aria-hidden="true"><span id="carousel-progress"></span></div>

                <div class="upwork-badge reveal">
                    <span class="upwork-mark" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
                    </span>
                    <span class="upwork-copy">
                        <strong><?php echo e($upwork['jss']); ?> Job Success on Upwork · <?php echo number_format($upworkHours); ?>+ hours delivered</strong>
                        <span><?php echo $upworkJobs; ?> jobs completed across the team<?php foreach ($upwork['members'] as $m) if ($m['badge']) echo ' · ' . e($m['name']) . ' is ' . e($m['badge']); ?> · verified client reviews</span>
                    </span>
                    <span class="upwork-ctas">
                        <?php foreach ($upwork['members'] as $m): ?>
                            <a class="upwork-cta" href="<?php echo e($m['url']); ?>" target="_blank" rel="noopener"><?php echo e($m['name']); ?>'s reviews <?php echo $arrow; ?></a>
                        <?php endforeach; ?>
                    </span>
                </div>
            </div>
        </section>

        <!-- Skills -->
        <section id="skills" class="section">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">Tech stack</span>
                        <h2 class="display h2">Team <span class="accent">skills</span></h2>
                    </div>
                    <p class="lead">The languages, frameworks, databases and tools we use every day to ship reliable products.</p>
                </div>
                <div class="tabs reveal" role="tablist" aria-label="Skill categories">
                    <?php $first = true; foreach ($skills as $key => [$label, $items]): ?>
                        <button class="tab" type="button" role="tab" id="skills-tab-<?php echo $key; ?>" aria-controls="skills-<?php echo $key; ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>" tabindex="<?php echo $first ? '0' : '-1'; ?>">
                            <?php echo e($label); ?><span class="count"><?php echo count($items); ?></span>
                        </button>
                    <?php $first = false; endforeach; ?>
                </div>
                <?php $first = true; foreach ($skills as $key => [$label, $items]): ?>
                    <div class="skills-grid" role="tabpanel" id="skills-<?php echo $key; ?>" aria-labelledby="skills-tab-<?php echo $key; ?>"<?php echo $first ? '' : ' hidden'; ?>>
                        <?php foreach ($items as [$name, $img]): ?>
                            <div class="skill">
                                <img src="assets/images/skills/<?php echo $img . (is_file(__DIR__ . "/assets/images/skills/$img.jpg") ? '.jpg' : '.svg'); ?>" alt="" loading="lazy" width="600" height="450">
                                <span><?php echo e($name); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php $first = false; endforeach; ?>
            </div>
        </section>

        <!-- Team -->
        <section id="team" class="section" style="padding-top:0">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">The people</span>
                        <h2 class="display h2">Meet our <span class="accent">creative</span> team</h2>
                    </div>
                    <p class="lead">A small, senior team — you work directly with the people building your product.</p>
                </div>
                <div class="team-grid">
                    <?php foreach ($team as [$name, $role, $photo, $links]): ?>
                        <article class="member reveal">
                            <img src="assets/images/team/<?php echo $photo; ?>" alt="<?php echo e($name); ?>, <?php echo e($role); ?>" loading="lazy" width="500" height="500">
                            <div class="info">
                                <div>
                                    <h3><?php echo e($name); ?></h3>
                                    <p><?php echo e($role); ?></p>
                                    <?php if ($links): ?>
                                        <ul class="member-links">
                                            <?php foreach ($links as $label => $url): ?>
                                                <li><a href="<?php echo e($url); ?>" target="_blank" rel="noopener" aria-label="<?php echo e($name . ' on ' . $label); ?>"><?php echo e($label); ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                                <span class="tag" aria-hidden="true"></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Careers -->
        <section id="careers" class="section careers" style="padding-top:0">
            <div class="container">
                <div class="careers-card reveal">
                    <div class="careers-copy">
                        <span class="eyebrow"><?php echo $openRoles ? 'We\'re hiring' : 'Careers'; ?></span>
                        <h2 class="display h2">Join our <span class="accent">team</span></h2>
                        <?php if ($openRoles): ?>
                            <p class="lead">We're currently hiring backend and frontend developers who love building great products. Pick a role below and send us your CV.</p>
                            <ul class="roles">
                                <?php foreach ($openRoles as $role): ?>
                                    <li class="role">
                                        <div>
                                            <h3><?php echo e($role['title']); ?> <span class="hiring-tag">Hiring now</span></h3>
                                            <p><?php echo e($role['detail']); ?></p>
                                        </div>
                                        <a class="role-apply" href="<?php echo e(careersMailto($careersEmail, $role['title'])); ?>" aria-label="Apply for <?php echo e($role['title']); ?>">Apply <?php echo $arrow; ?></a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="lead">We don't have open roles right now, but we're always happy to hear from talented developers. Send us your CV and a few words about yourself.</p>
                        <?php endif; ?>
                    </div>
                    <div class="careers-apply">
                        <p class="careers-how">How to apply</p>
                        <ol class="careers-steps">
                            <li><span>Email your CV to <a href="<?php echo e($careersMailto); ?>"><?php echo str_replace('@', '@<wbr>', e($careersEmail)); ?></a></span></li>
                            <li><span>Mention the role in the subject line</span></li>
                            <li><span>Include your portfolio, GitHub or past work</span></li>
                        </ol>
                        <a class="btn btn-primary" href="<?php echo e($careersMailto); ?>">Apply by email <?php echo $arrow; ?></a>
                    </div>
                </div>

                <div class="academy-card reveal" id="academy">
                    <div class="academy-copy">
                        <span class="eyebrow">Unify Academy · For students &amp; graduates</span>
                        <h2 class="display h2">Start your coding <span class="accent">career</span></h2>
                        <p class="lead">Final-year student or graduate? Do your 6-week summer or winter training, or your 6-month industrial training, with the team behind the projects on this page. Build real projects in PHP, JavaScript or Python, in batches of just four, and finish with a certificate.</p>
                        <ul class="academy-courses" aria-label="Courses">
                            <?php foreach ($academyCourses as $course): ?><li><?php echo e($course); ?></li><?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="academy-side">
                        <ul class="academy-facts">
                            <li><strong>In-person classes</strong><span>At our training centre in Ambala</span></li>
                            <li><strong>Morning &amp; evening batches</strong><span>Fit classes around college or work</span></li>
                            <li><strong>Real projects + certificate</strong><span>Leave with work you can show employers</span></li>
                        </ul>
                        <a class="btn btn-primary" href="<?php echo e($profiles['academy']); ?>" target="_blank" rel="noopener">Apply to the Academy <?php echo $arrow; ?></a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Contact + Footer -->
    <footer id="contact" class="contact dark">
        <div class="container">
            <div class="contact-card reveal">
                <span class="eyebrow">Connect with us</span>
                <h2 class="display">Let's build<br><span class="outline">something</span> <span class="accent">great</span></h2>
                <p class="lead">Share your official inquiries and we'll get back to you shortly.</p>
                <a class="mail" href="mailto:<?php echo $contactEmail; ?>"><?php echo $contactEmail; ?></a>
                <a class="btn btn-light" href="mailto:<?php echo $contactEmail; ?>">Start a project <?php echo $arrow; ?></a>
                <ul class="socials" aria-label="Find us online">
                    <li><a href="<?php echo e($profiles['upwork_sachin']); ?>" target="_blank" rel="noopener">Upwork</a></li>
                    <li><a href="<?php echo e($profiles['academy']); ?>" target="_blank" rel="noopener">Unify Academy</a></li>
                    <li><a href="<?php echo e($profiles['github']); ?>" target="_blank" rel="noopener">GitHub</a></li>
                    <li><a href="<?php echo e($profiles['stackoverflow']); ?>" target="_blank" rel="noopener">Stack Overflow</a></li>
                </ul>
            </div>
            <div class="footer-bar">
                <a href="#top" aria-label="Back to top"><img src="assets/images/logo-light.svg" alt="Unify Coding" width="134" height="20"></a>
                <nav class="footer-links" aria-label="Footer">
                    <?php foreach ($nav as $id => $label): if ($id === 'contact') continue; ?>
                        <a href="#<?php echo $id; ?>"><?php echo e($label); ?></a>
                    <?php endforeach; ?>
                    <a href="#careers">Careers</a>
                    <a href="<?php echo e($profiles['academy']); ?>" target="_blank" rel="noopener">Academy ↗</a>
                </nav>
                <span>&copy; <?php echo date('Y'); ?> UnifyCoding. All rights reserved.</span>
            </div>
            <div class="footer-meta">
                <a href="tel:<?php echo e(preg_replace('/\s+/', '', $contactPhone)); ?>">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>
                    <?php echo e($contactPhone); ?>
                </a>
                <a href="mailto:<?php echo $contactEmail; ?>"><?php echo $contactEmail; ?></a>
                <span>GSTIN: <?php echo e($gstin); ?></span>
            </div>
        </div>
    </footer>

    <button class="to-top" type="button" aria-label="Back to top" id="to-top">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"/></svg>
    </button>

    <script>
    (function () {
        'use strict';
        var header = document.querySelector('.site-header');
        var toTop = document.getElementById('to-top');

        // Header border + back-to-top visibility
        function onScroll() {
            var y = window.scrollY;
            header.classList.toggle('scrolled', y > 8);
            toTop.classList.toggle('show', y > 800);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        toTop.addEventListener('click', function () { window.scrollTo({ top: 0 }); });

        // Mobile navigation
        var toggle = document.querySelector('.nav-toggle');
        function setNav(open) {
            document.body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        toggle.addEventListener('click', function () { setNav(!document.body.classList.contains('nav-open')); });
        document.querySelectorAll('.nav-links a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
        document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') setNav(false); });

        // Active nav link while scrolling
        var links = {};
        document.querySelectorAll('.nav-links a[href^="#"]').forEach(function (a) { links[a.getAttribute('href').slice(1)] = a; });
        if ('IntersectionObserver' in window) {
            var spy = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting && links[en.target.id]) {
                        Object.keys(links).forEach(function (k) { links[k].classList.remove('current'); });
                        links[en.target.id].classList.add('current');
                    }
                });
            }, { rootMargin: '-45% 0px -50% 0px' });
            document.querySelectorAll('section[id], footer[id]').forEach(function (s) { spy.observe(s); });

            // Reveal on scroll
            var rev = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { en.target.classList.add('in'); rev.unobserve(en.target); }
                });
            }, { rootMargin: '0px 0px -8% 0px' });
            document.querySelectorAll('.reveal').forEach(function (el) { rev.observe(el); });
        } else {
            document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
        }

        // Accessible tabs (process + skills)
        function tabs(list) {
            var btns = Array.prototype.slice.call(list.querySelectorAll('[role="tab"]'));
            function select(btn) {
                btns.forEach(function (b) {
                    var on = b === btn;
                    b.setAttribute('aria-selected', on ? 'true' : 'false');
                    b.tabIndex = on ? 0 : -1;
                    var panel = document.getElementById(b.getAttribute('aria-controls'));
                    panel.hidden = !on;
                    if (on) { panel.classList.remove('panel-in'); void panel.offsetWidth; panel.classList.add('panel-in'); }
                });
            }
            btns.forEach(function (b, i) {
                b.addEventListener('click', function () { select(b); });
                b.addEventListener('keydown', function (ev) {
                    var d = ev.key === 'ArrowRight' ? 1 : ev.key === 'ArrowLeft' ? -1 : 0;
                    if (!d) return;
                    ev.preventDefault();
                    var next = btns[(i + d + btns.length) % btns.length];
                    next.focus(); select(next);
                });
            });
        }
        document.querySelectorAll('[role="tablist"]').forEach(tabs);

        // Count-up stats
        var counters = document.querySelectorAll('.count-up');
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function countUp(el) {
            var target = parseInt(el.getAttribute('data-target'), 10), start = null, dur = 1800;
            function frame(ts) {
                if (start === null) start = ts;
                var t = Math.min(1, (ts - start) / dur), eased = 1 - Math.pow(1 - t, 3);
                el.textContent = Math.round(target * eased).toLocaleString('en-US');
                if (t < 1) requestAnimationFrame(frame);
            }
            requestAnimationFrame(frame);
        }
        if (!reduce && 'IntersectionObserver' in window) {
            counters.forEach(function (el) { el.textContent = '0'; });
            var cio = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (en.isIntersecting) { countUp(en.target); cio.unobserve(en.target); }
                });
            }, { threshold: 0.6 });
            counters.forEach(function (el) { cio.observe(el); });
        }

        // Testimonials carousel
        var track = document.getElementById('carousel');
        var prev = document.querySelector('[data-carousel="prev"]');
        var next = document.querySelector('[data-carousel="next"]');
        var bar = document.getElementById('carousel-progress');
        function step() { var c = track.querySelector('.quote'); return c ? c.offsetWidth + 20 : track.clientWidth; }
        function update() {
            var max = track.scrollWidth - track.clientWidth;
            prev.disabled = track.scrollLeft <= 2;
            next.disabled = track.scrollLeft >= max - 2;
            var visible = track.clientWidth / track.scrollWidth;
            bar.style.width = Math.min(100, (visible + (max > 0 ? track.scrollLeft / max : 1) * (1 - visible)) * 100) + '%';
        }
        prev.addEventListener('click', function () { track.scrollBy({ left: -step() }); });
        next.addEventListener('click', function () { track.scrollBy({ left: step() }); });
        track.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        update();

        // Clamp long testimonials with a Read more toggle
        document.querySelectorAll('.quote').forEach(function (q) {
            var text = q.querySelector('blockquote'), btn = q.querySelector('.read-more');
            if (text.scrollHeight > text.clientHeight + 2) {
                btn.hidden = false;
                btn.addEventListener('click', function () {
                    var open = text.classList.toggle('clamp');
                    btn.textContent = open ? 'Read more' : 'Show less';
                    update();
                });
            }
        });
    })();
    </script>
</body>
</html>
