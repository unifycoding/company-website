<?php
// Vaibhav's profile. The layout is teams/_profile.php; Upwork hours and Job Success are in config/team.php.
// He prefers not to list past client projects, so only work done with Unify Coding is shown.
$profile = [
    'key'          => 'vaibhav',
    'slug'         => 'vaibhav',
    'first'        => 'Vaibhav',
    'last'         => '',
    'role'         => 'Full-Stack Developer',
    'badge'        => 'Developer · Unify Coding',
    'photo'        => 'vaibhav.png',
    'career_start' => '2015-11-01',   // first role: Software Engineer, November 2015
    'intro'        => 'Full-stack developer working with Laravel, Node.js, React and Vue, building web apps, APIs and single-page applications for startups through to enterprise teams.',
    'about'        => [
        'I\'ve been building web applications since 2015: CRMs, ERPs, e-commerce stores, portals, and chat and real-time apps, for startups and small businesses through to enterprise teams.',
        'I work across the whole stack, from database design and REST APIs to front-end architecture, and I build products with the Unify Coding team.',
    ],
    'links' => [],
    'stack' => [
        'PHP', 'Laravel', 'CodeIgniter', 'CakePHP', 'Yii2', 'Node.js', 'Express', 'JavaScript', 'TypeScript',
        'React', 'Vue.js', 'Angular', 'React Native', 'MySQL', 'MariaDB', 'MongoDB', 'REST APIs', 'Python',
    ],
    'services' => [
        ['Full-stack web applications', 'CRMs, ERPs, portals and e-commerce, built end to end with Laravel or Node.js and React, Vue or Angular.'],
        ['Front-end architecture', 'Figma designs turned into reusable React, Vue or Angular components, with responsive layouts and well-managed state.'],
        ['REST APIs & integrations', 'Secure REST APIs with OAuth 1.0 and 2.0, and third-party API integrations.'],
        ['Real-time & mobile', 'Chat and WebRTC apps, PWAs with web notifications, and hybrid mobile apps in React Native.'],
    ],
    'work' => [
        'Recent work' => [
            ['YourHippo', [], 'E-learning and LMS platform for the care sector: courses, compliance reporting and staff onboarding in one place.', ['Website' => 'https://yourhippo.com/']],
        ],
    ],
];

require __DIR__ . '/../_profile.php';
