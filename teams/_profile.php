<?php
/*
| Team member profile page, shared by every teams/<name>/index.php.
|
| Each profile's index.php sets $profile (who they are, what they do, their work) and requires this file.
| Upwork hours, jobs and client reviews come from config/team.php; email and profile links from
| config/company.php, so the main site and the profiles always show the same figures.
|
| $profile keys:
|   key           Member key in config/team.php ('sachin', 'rahul').
|   slug          Folder name under teams/, used for the canonical URL.
|   first, last   Name, shown as the big heading. 'last' may be '' when only a first name is shown.
|   role          Job title.
|   badge         Small line above the name.
|   photo         File in assets/images/team/.
|   intro         One or two sentences under the name.
|   about         Paragraphs for the About section.
|   career_start  Optional 'YYYY-MM-DD': shows "Years of experience", counted automatically.
|   links         ['Label' => 'https://...'] shown in the About and Contact sections.
|   stack         Tools and technologies.
|   services      [[title, text], ...]: what clients hire them for.
|   featured      [[title, image in teams/assets/img/, text, url or ''], ...]: projects with a screenshot.
|   work          ['Group' => [[title, [tags], text, ['Label' => url, ...]], ...]]: more projects.
*/

if (!isset($profile)) {
    http_response_code(404);
    exit;
}

$root     = dirname(__DIR__);
$base     = '../../';   // from teams/<name>/ to the site root
$company  = require $root . '/config/company.php';
$teamData = require $root . '/config/team.php';

$member    = $teamData['upwork']['members'][$profile['key']];
$reviews   = $teamData['testimonials'][$profile['key']];
$upworkUrl = $company['profiles'][$member['profile']];
$agencyUrl = $company['profiles']['upwork_agency'];
$email     = $company['email'];
$profile  += ['last' => '', 'featured' => [], 'work' => []];
$fullName  = trim($profile['first'] . ' ' . $profile['last']);
$url       = rtrim($company['website'], '/') . '/teams/' . $profile['slug'] . '/';

// Hire buttons: the member's own Upwork profile once they have Upwork work (hours in config/team.php),
// otherwise an email to the agency.
$hireByEmail = empty($member['hours']);
$hireUrl     = $hireByEmail
    ? 'mailto:' . $email . '?subject=' . rawurlencode('Hiring ' . $fullName . ' through Unify Coding')
    : $upworkUrl;
$hireLabel   = $hireByEmail ? 'Email to hire me' : 'Hire me on Upwork';

function e($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

// Stats row: experience (if known), then the Upwork figures from config/team.php. A figure left out
// there (hours, jobs or jss null, no reviews) is not shown. With fewer than two figures the row is left out
// and the photo caption carries the years of experience instead.
$stats = [];
$yearsExperience = !empty($profile['career_start']) ? (new DateTime($profile['career_start']))->diff(new DateTime('today'))->y : 0;
if ($yearsExperience) {
    $stats[] = [$yearsExperience, '+', 'Years of experience'];
}
if (!empty($member['hours'])) {
    $stats[] = [$member['hours'], '+', 'Hours logged on Upwork'];
}
if (!empty($member['jobs'])) {
    $stats[] = [$member['jobs'], '+', 'Upwork jobs completed'];
}
if (!empty($member['jss'])) {
    $stats[] = [(int) $member['jss'], '%', 'Upwork Job Success'];
}
if ($reviews) {
    $stats[] = [count($reviews), '', 'Client reviews'];
}

// Up to six reviews of a readable length for the page; the rest are a click away on Upwork.
$shownReviews = array_slice(array_values(array_filter($reviews, function ($r) {
    $len = mb_strlen($r[3]);
    return $len >= 40 && $len <= 320;
})), 0, 6);

$arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$star  = '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10 1.5l2.6 5.3 5.9.9-4.25 4.1 1 5.85L10 14.9l-5.25 2.75 1-5.85L1.5 7.7l5.9-.9z"/></svg>';
$ext   = function ($href) { return preg_match('~^https?://~', $href) ? ' target="_blank" rel="noopener"' : ''; };

$hasWork = $profile['featured'] || $profile['work'];
$nav = array_filter([
    'about'    => 'About',
    'services' => 'Services',
    'work'     => $hasWork ? 'Work' : null,
    'reviews'  => $shownReviews ? 'Reviews' : null,
    'contact'  => 'Contact',
]);

$sameAs = array_values(array_filter(array_merge($hireByEmail ? [] : [$upworkUrl], array_values($profile['links'])), function ($l) {
    return preg_match('~^https?://~', $l);
}));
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
    <title><?php echo e($fullName . ' — ' . $profile['role'] . ' · Unify Coding'); ?></title>
    <meta name="description" content="<?php echo e($profile['intro']); ?>">
    <meta name="author" content="<?php echo e($fullName); ?>">
    <meta name="theme-color" content="#f6f5f1">
    <link rel="canonical" href="<?php echo e($url); ?>">

    <meta property="og:type" content="profile">
    <meta property="og:url" content="<?php echo e($url); ?>">
    <meta property="og:title" content="<?php echo e($fullName . ' — ' . $profile['role']); ?>">
    <meta property="og:description" content="<?php echo e($profile['intro']); ?>">
    <meta property="og:image" content="<?php echo e(rtrim($company['website'], '/') . '/assets/images/team/' . $profile['photo']); ?>">
    <meta property="profile:first_name" content="<?php echo e($profile['first']); ?>">
    <?php if ($profile['last'] !== ''): ?><meta property="profile:last_name" content="<?php echo e($profile['last']); ?>"><?php endif; ?>
    <meta name="twitter:card" content="summary">

    <link rel="shortcut icon" href="<?php echo $base; ?>assets/images/favicon.ico">
    <link rel="icon" type="image/png" href="<?php echo $base; ?>assets/images/favicon-32x32.png" sizes="32x32">
    <link rel="icon" type="image/png" href="<?php echo $base; ?>assets/images/favicon-16x16.png" sizes="16x16">

    <link rel="preload" href="<?php echo $base; ?>assets/font/jaapokki-regular.woff" as="font" type="font/woff" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?php echo $base; ?>assets/css/site.css?v=<?php echo filemtime($root . '/assets/css/site.css'); ?>">
    <style>
        /* Profile pages: builds on site.css. */
        .profile-hero { padding-bottom: 0; }
        .profile-hero-grid { display: grid; gap: clamp(36px, 6vw, 72px); align-items: center; }
        @media (min-width: 900px) { .profile-hero-grid { grid-template-columns: 1.35fr 1fr; } }
        .profile-hero h1 { font-size: clamp(52px, 8.4vw, 116px); margin-top: 24px; }
        .profile-role { margin-top: 18px; font-size: clamp(18px, 1.8vw, 22px); font-weight: 600; }
        .profile-hero .lead { margin-top: 14px; }
        .profile-hero .hero-actions { margin-top: 32px; }
        .profile-photo { position: relative; margin: 0; max-width: 460px; justify-self: center; width: 100%; }
        .profile-photo img { width: 100%; aspect-ratio: 1; object-fit: cover; border-radius: var(--radius); background: #e6e5e3; }
        .profile-photo figcaption {
            position: absolute; left: 16px; right: 16px; bottom: 16px; display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; border-radius: 12px; background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); font-size: 14px; line-height: 1.35;
        }
        .profile-photo figcaption strong { display: block; font-size: 15px; }
        .profile-photo .upwork-mark { width: 38px; height: 38px; }
        .profile-photo .upwork-mark svg { width: 20px; height: 20px; }
        .profile-stats { margin-top: clamp(48px, 7vw, 80px); }

        .about-cols { display: grid; gap: clamp(32px, 5vw, 64px); }
        @media (min-width: 960px) { .about-cols { grid-template-columns: 1.2fr 1fr; } }
        .about-cols .body { display: grid; gap: 16px; color: var(--ink-2); font-size: 18px; }
        .side-title { font-size: 13px; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; color: var(--muted); margin-bottom: 14px; }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; }
        .chips li { padding: 8px 14px; border-radius: 999px; border: 1px solid var(--line); background: var(--surface); font-size: 14px; font-weight: 600; }
        .chips.small li { padding: 4px 10px; font-size: 12px; color: var(--ink-2); }
        .link-list { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 28px; }

        .service-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .service-card { padding: 28px; border-radius: var(--radius); background: var(--surface); border: 1px solid var(--line); }
        .service-card .num { font-family: var(--font-display); color: var(--accent); font-size: 18px; }
        .service-card h3 { margin-top: 12px; font-size: 19px; font-weight: 600; line-height: 1.3; }
        .service-card p { margin-top: 8px; color: var(--muted); font-size: 15px; }

        .featured-grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 440px), 1fr)); }
        .featured-card { display: flex; flex-direction: column; border-radius: var(--radius); overflow: hidden; background: var(--surface); border: 1px solid var(--line); transition: transform .3s var(--ease), box-shadow .3s; }
        a.featured-card:hover { transform: translateY(-4px); box-shadow: var(--shadow); }
        .featured-card img { width: 100%; aspect-ratio: 5 / 3; object-fit: cover; }
        .featured-card .body { padding: 24px 28px 28px; display: grid; gap: 8px; }
        .featured-card h3 { font-family: var(--font-display); font-weight: 400; text-transform: uppercase; font-size: 26px; line-height: 1.1; display: flex; justify-content: space-between; gap: 12px; }
        .featured-card h3 svg { width: 22px; height: 22px; flex: none; transform: rotate(-45deg); color: var(--accent); }
        .featured-card p { color: var(--ink-2); font-size: 16px; }
        .featured-grid.single { grid-template-columns: 1fr; }
        @media (min-width: 900px) {
            .featured-grid.single .featured-card { display: grid; grid-template-columns: 1.3fr 1fr; align-items: center; }
            .featured-grid.single .featured-card img { height: 100%; }
        }

        .work-groups { display: grid; gap: clamp(40px, 6vw, 64px); margin-top: clamp(56px, 8vw, 88px); }
        .work-group h3 { font-family: var(--font-display); font-weight: 400; text-transform: uppercase; font-size: clamp(22px, 2.4vw, 28px); padding-bottom: 14px; border-bottom: 1.5px solid var(--ink); }
        .work-list > li { display: grid; gap: 10px; padding: 22px 0; border-bottom: 1px solid var(--line); }
        @media (min-width: 900px) { .work-list > li { grid-template-columns: 220px 1fr auto; gap: 28px; align-items: start; } }
        .work-list h4 { font-size: 18px; font-weight: 600; line-height: 1.35; }
        .work-list p { color: var(--ink-2); font-size: 15px; }
        .work-list .chips { margin-top: 10px; }
        .work-links { display: flex; flex-wrap: wrap; gap: 8px; }
        .work-links a { display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 999px; border: 1.5px solid var(--ink); font-size: 13px; font-weight: 600; white-space: nowrap; transition: background .2s, color .2s; }
        .work-links a:hover { background: var(--ink); color: var(--bg); }
        .work-links svg { width: 14px; height: 14px; }

        .review-grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fill, minmax(min(100%, 320px), 1fr)); align-items: start; }
        .reviews-cta { margin-top: 36px; display: flex; justify-content: center; }
    </style>

    <script type="application/ld+json">
    <?php echo json_encode([
        '@context'  => 'https://schema.org',
        '@type'     => 'Person',
        'name'      => $fullName,
        'jobTitle'  => $profile['role'],
        'url'       => $url,
        'image'     => rtrim($company['website'], '/') . '/assets/images/team/' . $profile['photo'],
        'worksFor'  => ['@type' => 'Organization', 'name' => $company['name'], 'url' => $company['website'], 'sameAs' => [$agencyUrl]],
        'knowsAbout'=> $profile['stack'],
        'sameAs'    => $sameAs,
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT); ?>

    </script>
    <script>document.documentElement.classList.add('js');</script>
</head>

<body>
    <a class="visually-hidden" href="#main">Skip to content</a>

    <header class="site-header" id="top">
        <div class="container nav">
            <a class="brand" href="<?php echo $base; ?>" aria-label="Unify Coding home">
                <img src="<?php echo $base; ?>assets/images/logo.svg" alt="Unify Coding" width="147" height="22">
            </a>
            <nav aria-label="Primary">
                <ul class="nav-links" id="nav-links">
                    <?php foreach ($nav as $id => $label): ?>
                        <li><a href="#<?php echo $id; ?>"><?php echo e($label); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?php echo $base; ?>#team">Team</a></li>
                    <li><a class="btn btn-primary mobile-cta" href="<?php echo e($hireUrl); ?>"<?php echo $ext($hireUrl); ?>>Hire <?php echo e($profile['first']); ?> <?php echo $arrow; ?></a></li>
                </ul>
            </nav>
            <div class="nav-cta">
                <a class="btn btn-primary" href="<?php echo e($hireUrl); ?>"<?php echo $ext($hireUrl); ?>>Hire <?php echo e($profile['first']); ?> <?php echo $arrow; ?></a>
                <button class="nav-toggle" type="button" aria-controls="nav-links" aria-expanded="false" aria-label="Toggle navigation"><span></span></button>
            </div>
        </div>
    </header>

    <main id="main">
        <section class="hero profile-hero">
            <div class="hero-grid-bg" aria-hidden="true"></div>
            <div class="container">
                <div class="profile-hero-grid">
                    <div class="reveal">
                        <span class="hero-badge"><span class="dot" aria-hidden="true"></span><?php echo e($profile['badge']); ?></span>
                        <h1 class="display"><?php echo e($profile['first']); ?><?php if ($profile['last'] !== ''): ?><br><span class="outline"><?php echo e($profile['last']); ?></span><?php endif; ?></h1>
                        <p class="profile-role"><?php echo e($profile['role']); ?></p>
                        <p class="lead"><?php echo e($profile['intro']); ?></p>
                        <div class="hero-actions">
                            <a class="btn btn-primary" href="<?php echo e($hireUrl); ?>"<?php echo $ext($hireUrl); ?>><?php echo e($hireLabel); ?> <?php echo $arrow; ?></a>
                            <a class="btn btn-ghost" href="<?php echo $hasWork ? '#work' : '#about'; ?>"><?php echo $hasWork ? 'See my work' : 'About me'; ?></a>
                        </div>
                    </div>
                    <figure class="profile-photo reveal">
                        <img src="<?php echo $base; ?>assets/images/team/<?php echo e($profile['photo']); ?>" alt="<?php echo e($fullName); ?>" width="500" height="500">
                        <figcaption>
                            <span class="upwork-mark" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
                            <?php if (!empty($member['hours'])): ?>
                                <span>
                                    <strong><?php echo e($member['badge'] !== '' ? $member['badge'] . ' on Upwork' : 'Verified on Upwork'); ?></strong>
                                    <?php echo number_format($member['hours']); ?>+ hours<?php if (!empty($member['jobs'])): ?> · <?php echo (int) $member['jobs']; ?>+ jobs<?php endif; ?><?php if (!empty($member['jss'])): ?> · <?php echo e($member['jss']); ?> Job Success<?php endif; ?>
                                </span>
                            <?php else: ?>
                                <span>
                                    <strong><?php echo $yearsExperience ? $yearsExperience . '+ years of experience' : e($profile['role']); ?></strong>
                                    <?php echo e($profile['role']); ?> at Unify Coding
                                </span>
                            <?php endif; ?>
                        </figcaption>
                    </figure>
                </div>
                <?php if (count($stats) >= 2): ?>
                <dl class="stats profile-stats reveal" style="--cols: <?php echo count($stats); ?>">
                    <?php foreach ($stats as [$value, $suffix, $label]): ?>
                        <div class="stat">
                            <dt><?php echo e($label); ?></dt>
                            <dd><span class="count-up" data-target="<?php echo (int) $value; ?>"><?php echo number_format($value); ?></span><span class="accent"><?php echo e($suffix); ?></span></dd>
                        </div>
                    <?php endforeach; ?>
                </dl>
                <?php endif; ?>
            </div>
        </section>

        <section id="about" class="section">
            <div class="container about-cols">
                <div class="reveal">
                    <span class="eyebrow">About</span>
                    <h2 class="display h2">Hi, I'm <span class="accent"><?php echo e($profile['first']); ?></span></h2>
                    <div class="body" style="margin-top: 28px">
                        <?php foreach ($profile['about'] as $para): ?>
                            <p><?php echo e($para); ?></p>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="reveal">
                    <p class="side-title">Tools &amp; technologies</p>
                    <ul class="chips">
                        <?php foreach ($profile['stack'] as $tool): ?>
                            <li><?php echo e($tool); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="side-title" style="margin-top: 36px">Find me online</p>
                    <div class="work-links">
                        <?php if (!$hireByEmail): ?>
                            <a href="<?php echo e($upworkUrl); ?>" target="_blank" rel="noopener">Upwork <?php echo $arrow; ?></a>
                        <?php endif; ?>
                        <a href="<?php echo e($agencyUrl); ?>" target="_blank" rel="noopener">Unify Coding on Upwork <?php echo $arrow; ?></a>
                        <?php foreach ($profile['links'] as $label => $href): ?>
                            <a href="<?php echo e($href); ?>"<?php echo $ext($href); ?>><?php echo e($label); ?> <?php echo $arrow; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

        <section id="services" class="section" style="padding-top: 0">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">Services</span>
                        <h2 class="display h2">What clients <span class="accent">hire me</span> for</h2>
                    </div>
                </div>
                <div class="service-grid">
                    <?php foreach ($profile['services'] as $i => [$title, $text]): ?>
                        <article class="service-card reveal">
                            <span class="num"><?php echo sprintf('%02d', $i + 1); ?></span>
                            <h3><?php echo e($title); ?></h3>
                            <p><?php echo e($text); ?></p>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <?php if ($hasWork): ?>
        <section id="work" class="section testimonials">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="eyebrow">Selected work</span>
                        <h2 class="display h2">Projects I've <span class="accent">worked on</span></h2>
                    </div>
                </div>
                <?php if (!empty($profile['featured'])): ?>
                    <div class="featured-grid<?php echo count($profile['featured']) === 1 ? ' single' : ''; ?>">
                        <?php foreach ($profile['featured'] as [$title, $image, $text, $href]): $tag = $href ? 'a' : 'article'; ?>
                            <<?php echo $tag; ?> class="featured-card reveal"<?php if ($href): ?> href="<?php echo e($href); ?>"<?php echo $ext($href); ?><?php endif; ?>>
                                <img src="../assets/img/<?php echo e($image); ?>" alt="<?php echo e($title); ?> screenshot" loading="lazy" width="1000" height="600">
                                <div class="body">
                                    <h3><?php echo e($title); ?><?php if ($href) echo $arrow; ?></h3>
                                    <p><?php echo e($text); ?></p>
                                </div>
                            </<?php echo $tag; ?>>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($profile['work'])): ?>
                    <div class="work-groups">
                        <?php foreach ($profile['work'] as $group => $items): ?>
                            <div class="work-group reveal">
                                <h3><?php echo e($group); ?></h3>
                                <ul class="work-list">
                                    <?php foreach ($items as [$title, $tags, $text, $hrefs]): ?>
                                        <li>
                                            <div>
                                                <h4><?php echo e($title); ?></h4>
                                                <?php if ($tags): ?>
                                                    <ul class="chips small">
                                                        <?php foreach ($tags as $t): ?><li><?php echo e($t); ?></li><?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                            <p><?php echo e($text); ?></p>
                                            <div class="work-links">
                                                <?php foreach ($hrefs as $label => $href): ?>
                                                    <a href="<?php echo e($href); ?>"<?php echo $ext($href); ?> aria-label="<?php echo e($title . ': ' . $label); ?>"><?php echo e($label); ?> <?php echo $arrow; ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <?php endif; ?>

        <?php if ($shownReviews): ?>
            <section id="reviews" class="section">
                <div class="container">
                    <div class="section-head split reveal">
                        <div>
                            <span class="eyebrow">Client reviews</span>
                            <h2 class="display h2">What clients <span class="accent">say</span></h2>
                        </div>
                        <p class="lead"><?php echo count($reviews); ?> reviews from clients on Upwork. A few of them:</p>
                    </div>
                    <div class="review-grid">
                        <?php foreach ($shownReviews as [$name, $project, $rating, $text]): ?>
                            <figure class="quote reveal">
                                <div class="stars" role="img" aria-label="Rated <?php echo e($rating); ?> out of 5"><?php echo str_repeat($star, (int) round($rating)); ?></div>
                                <blockquote><span class="qmark" aria-hidden="true">&ldquo;</span><?php echo nl2br(e(trim($text)), false); ?></blockquote>
                                <footer>
                                    <span class="avatar" aria-hidden="true"><?php echo e(mb_substr($name, 0, 1)); ?></span>
                                    <figcaption class="who"><strong><?php echo e($name); ?></strong><span><?php echo e($project); ?></span></figcaption>
                                </footer>
                            </figure>
                        <?php endforeach; ?>
                    </div>
                    <div class="reviews-cta">
                        <a class="btn btn-ghost" href="<?php echo e($upworkUrl); ?>" target="_blank" rel="noopener">Read all <?php echo count($reviews); ?> reviews on Upwork <?php echo $arrow; ?></a>
                    </div>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <footer id="contact" class="contact dark">
        <div class="container">
            <div class="contact-card reveal">
                <span class="eyebrow">Work with <?php echo e($profile['first']); ?></span>
                <h2 class="display">Have a<br><span class="outline">project</span> <span class="accent">in mind?</span></h2>
                <p class="lead"><?php echo $hireByEmail
                    ? 'Email the Unify Coding team to bring me onto your project, and we\'ll get back to you shortly.'
                    : 'Hire me directly on Upwork, or email the Unify Coding team and we\'ll get back to you shortly.'; ?></p>
                <a class="mail" href="mailto:<?php echo e($email); ?>"><?php echo e($email); ?></a>
                <a class="btn btn-light" href="<?php echo e($hireUrl); ?>"<?php echo $ext($hireUrl); ?>><?php echo e($hireLabel); ?> <?php echo $arrow; ?></a>
                <ul class="socials" aria-label="Find <?php echo e($profile['first']); ?> online">
                    <?php foreach ($profile['links'] as $label => $href): ?>
                        <li><a href="<?php echo e($href); ?>"<?php echo $ext($href); ?>><?php echo e($label); ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="<?php echo e($agencyUrl); ?>" target="_blank" rel="noopener">Unify Coding on Upwork</a></li>
                    <li><a href="<?php echo $base; ?>">Unify Coding</a></li>
                </ul>
            </div>
            <div class="footer-bar">
                <a href="<?php echo $base; ?>" aria-label="Unify Coding home"><img src="<?php echo $base; ?>assets/images/logo-light.svg" alt="Unify Coding" width="134" height="20"></a>
                <nav class="footer-links" aria-label="Footer">
                    <?php foreach ($nav as $id => $label): if ($id === 'contact') continue; ?>
                        <a href="#<?php echo $id; ?>"><?php echo e($label); ?></a>
                    <?php endforeach; ?>
                    <a href="<?php echo $base; ?>#team">Team</a>
                </nav>
                <span>&copy; <?php echo date('Y'); ?> <?php echo e($fullName); ?> · Unify Coding</span>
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
        function onScroll() {
            var y = window.scrollY;
            header.classList.toggle('scrolled', y > 8);
            toTop.classList.toggle('show', y > 800);
        }
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
        toTop.addEventListener('click', function () { window.scrollTo({ top: 0 }); });

        // Mobile navigation: closes on a link, Escape, or a click outside the menu.
        var toggle = document.querySelector('.nav-toggle');
        var navLinks = document.getElementById('nav-links');
        function setNav(open) {
            document.body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        }
        toggle.addEventListener('click', function () { setNav(!document.body.classList.contains('nav-open')); });
        navLinks.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
        document.addEventListener('keydown', function (ev) { if (ev.key === 'Escape') setNav(false); });
        document.addEventListener('click', function (ev) {
            if (document.body.classList.contains('nav-open') && !navLinks.contains(ev.target) && !toggle.contains(ev.target)) setNav(false);
        });

        // Reveal on scroll and count-up stats.
        var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        function countUp(el) {
            var target = parseInt(el.getAttribute('data-target'), 10), start = null;
            if (reduce || !target) return;
            function step(ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / 1400, 1);
                el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('en-US');
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }
        if ('IntersectionObserver' in window) {
            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (en) {
                    if (!en.isIntersecting) return;
                    en.target.classList.add('in');
                    en.target.querySelectorAll('.count-up').forEach(countUp);
                    io.unobserve(en.target);
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
        } else {
            document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('in'); });
        }
    })();
    </script>
</body>
</html>
