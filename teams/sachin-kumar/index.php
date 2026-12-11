<?php
// Sachin Kumar's profile. The layout is teams/_profile.php; Upwork hours, jobs and reviews are in config/team.php.
$company = require __DIR__ . '/../../config/company.php';
$links   = $company['profiles'];

$profile = [
    'key'          => 'sachin',
    'slug'         => 'sachin-kumar',
    'first'        => 'Sachin',
    'last'         => 'Kumar',
    'role'         => 'Full-Stack Developer',
    'badge'        => 'Founder · Unify Coding',
    'photo'        => 'sachin.png',
    'career_start' => '2015-11-01',   // first role: Web Developer, Mobilyte
    'intro'        => 'I build web apps, SaaS platforms and APIs with Laravel, Vue, React, Next.js and Node.js, and lead Unify Coding, a small senior team in Ambala, India.',
    'about'        => [
        'I started as a web developer in November 2015 and have been building web applications for clients ever since: SaaS platforms, admin panels, APIs and the front-ends that sit on top of them.',
        'Today I lead Unify Coding, a small team of developers and designers. Clients work with me directly, from the first call through launch and long-term development.',
    ],
    'links' => [
        'LinkedIn'       => $links['linkedin'],
        'GitHub'         => $links['github'],
        'Stack Overflow' => $links['stackoverflow'],
    ],
    'stack' => [
        'PHP', 'Laravel', 'Inertia.js', 'CodeIgniter', 'JavaScript', 'TypeScript', 'Vue.js 2 & 3', 'React', 'Next.js', 'Angular & AngularJS', 'Node.js', 'Express',
        'MongoDB', 'MySQL', 'REST APIs', 'Tailwind CSS', 'Alpine.js',
    ],
    'services' => [
        ['SaaS & web applications', 'Full-stack builds with Laravel and Vue.js or React, from the database and API to the admin panel and front-end.'],
        ['Vue.js migrations', 'Moving AngularJS front-ends to Vue.js piece by piece, and upgrading Vue 2 apps to Vue 3, including the packages that don\'t convert over cleanly.'],
        ['React & Next.js front-ends', 'Fast, responsive React and Next.js sites and apps, landing pages included.'],
        ['APIs & back-end upgrades', 'REST APIs in Laravel and Node.js, and framework version upgrades for existing projects.'],
        ['Code audits', 'A second pair of eyes on an existing codebase: what to fix, what to keep and what to refactor first.'],
        ['Ongoing development', 'A dependable long-term developer, or a whole team, for products that keep growing.'],
    ],
    'featured' => [
        ['Skysalon', 'skysalon.jpg', 'All-in-one salon management platform: appointment booking, booth renters whose client lists stay separate, and the next appointment booked before the client leaves. A Vue.js app on a Node.js API.', 'https://skysalonapp.com/'],
    ],
    'work' => [
        'Laravel' => [
            ['InstaWP', ['Laravel', 'Vue.js', 'Inertia', 'Jetstream'], 'Managed WordPress hosting that starts as a sandbox: build a WordPress site in seconds, then promote it to production.', [
                'Website' => 'https://instawp.com/',
                'App'     => 'https://app.instawp.io/',
            ]],
            ['Extended Forms', ['Laravel', 'Vue.js', 'Inertia', 'Jetstream'], 'Timer and proctoring for Google Forms: countdown timers, proctoring, branding and Google Classroom score sync, for schools, training and HR.', [
                'Website' => 'https://extendedforms.io/',
            ]],
            ['KEDAS', ['Laravel', 'Vue.js', 'REST API'], 'Business management system for companies in the Dominican Republic: electronic invoicing, point of sale, inventory, accounts receivable and payroll.', [
                'Website' => 'https://kedasrd.com/',
                'Portal'  => 'https://portal.kedasrd.com/',
            ]],
            ['Vendortrax', ['Laravel', 'Angular'], 'Control service requests from anywhere: create, assign and approve tasks in the mobile app and share progress directly with customers.', [
                'Website' => 'https://www.vendortrax.com/',
                'Android' => 'https://play.google.com/store/apps/details?id=com.app.vendortrax&hl=en_US',
                'iOS'     => 'https://apps.apple.com/us/app/vendortrax/id1361068841',
            ]],
        ],
        'CodeIgniter' => [
            ['Origami', ['SaaS', 'CodeIgniter', 'AngularJS → Vue.js'], 'SaaS platform that runs CRM, ERP, HR, quality management, client portals and custom apps on one secure system. I work on the platform\'s core modules: moving the front-end from AngularJS to Vue.js, workflow automations, performance improvements, and permissions and security.', [
                'Website' => 'https://origami.ms/',
            ]],
            ['Stopgap', ['CodeIgniter'], 'Website for a London marketing recruitment agency, linking employers with candidates in digital, creative, market research and communications.', [
                'Website' => 'https://www.stopgap.co.uk/',
            ]],
        ],
    ],
];

require __DIR__ . '/../_profile.php';
