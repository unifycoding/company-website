<?php
// Rahul Thapa's profile. The layout is teams/_profile.php; Upwork hours, jobs and reviews are in config/team.php.
$profile = [
    'key'   => 'rahul',
    'slug'  => 'rahul-thapa',
    'first' => 'Rahul',
    'last'  => 'Thapa',
    'role'  => 'UI/UX Designer & Front-end Developer',
    'badge' => 'Designer · Unify Coding',
    'photo' => 'rahul.png',
    'intro' => 'I design clean, easy-to-use interfaces in Figma and turn them into pixel-perfect, responsive websites with HTML, CSS, Bootstrap and Tailwind.',
    'about' => [
        'I\'ve been fortunate to work on some really complex projects: business and enterprise applications, and MVPs for startups that grew into successful businesses.',
        'I\'m the UI/UX designer at Unify Coding: wireframes, interactive prototypes and redesigns, including light and dark modes, and the front-ends that bring those designs to life.',
    ],
    'links' => [
        'Résumé' => 'https://docs.google.com/document/d/1gSIyCQA2-T0b-77ccmJynP35HXgs0ShIKLftjpahD3g/edit?usp=sharing',
    ],
    'stack' => [
        'Figma', 'Adobe XD', 'Photoshop', 'Prototyping', 'HTML5', 'CSS3', 'Bootstrap', 'Tailwind CSS', 'JavaScript',
        'Angular', 'WordPress', 'Responsive design',
    ],
    'services' => [
        ['UI/UX design', 'Web and mobile app interfaces designed in Figma, with clickable prototypes to test the flow before any code is written.'],
        ['Redesigns', 'A modern, cleaner look for existing products, including light and dark modes.'],
        ['Design to code', 'Figma, XD or PSD designs turned into pixel-perfect, responsive HTML/CSS, Bootstrap or Tailwind pages.'],
        ['Landing pages & websites', 'Responsive landing pages and marketing sites, hand-coded or on WordPress.'],
    ],
    'featured' => [
        ['Dompen', 'dompen.jpg', 'Website for a Los Angeles brand of premium cannabis vaporizers, founded in 2015 and known for the flavour and quality of its oil.', 'https://www.dompen.co/'],
        ['Skysalon', 'skysalon.jpg', 'All-in-one salon management platform: appointment booking, booth renters whose client lists stay separate, and the next appointment booked before the client leaves.', 'https://skysalonapp.com/'],
        ['Guni', 'guni.jpg', 'Business messaging platform built to improve sales, marketing, customer success and other customer communication.', 'https://gunisms.com.au/'],
        ['Health Trail', 'health-trail.jpg', 'Health tracking app that makes weight, activity, blood pressure and sleep data easy to understand, for you and your doctor.', ''],
    ],
    'work' => [
        'UI/UX design (Figma)' => [
            ['Simply Voting', ['Figma', 'Redesign', 'Prototype'], 'Web-based online voting system that helps organisations run their elections easily and securely.', ['Prototype' => 'https://www.figma.com/proto/7lZ0xwoJztXxqR2XRLruox/Simply-Voting---Collections?node-id=85%3A296&starting-point-node-id=85%3A296&scaling=scale-down-width']],
            ['Flight Accord', ['Figma', 'Redesign', 'Prototype'], 'Manages in-flight tasks, trips, aircraft, documents and vital flight information. A redesign of the existing website with a modern, clean look and light and dark modes.', ['Prototype' => 'https://www.figma.com/proto/291Ead3BRxgWyD3UcPjp8y/Flight-Accord?page-id=0%3A1&node-id=743%3A608&viewport=98%2C184%2C0.02&scaling=scale-down-width&starting-point-node-id=743%3A608']],
            ['SNS Auto', ['Figma', 'Design', 'Prototype'], 'A module that auto-generates content and schedules it for end users, keeping track of time and deadlines.', ['Prototype' => 'https://www.figma.com/proto/3fVfVri9HRuu14anAL7LaV/SNS-Auto?page-id=0%3A1&node-id=122%3A1380&viewport=501%2C161%2C0.2&scaling=scale-down-width']],
            ['Spot', ['Figma', 'Design', 'Landing page'], 'Real-estate portal for finding the best coworking spaces, with properties listed by brokers and owners.', ['Prototype' => 'https://www.figma.com/proto/xWrORXhfXL3wmuw87LhXzu/Spot?node-id=2%3A2&scaling=scale-down-width']],
            ['Handy', ['Figma', 'iOS app', 'Prototype'], 'Book skilled handymen for any job, with quality work, fair prices and extensive hygiene protocols.', ['Prototype' => 'https://www.figma.com/proto/PZBlFFQuHYst5n53aK0Eh2/Handy?page-id=0%3A1&node-id=5-7&viewport=405%2C136%2C0.07&scaling=scale-down&starting-point-node-id=2%3A2']],
        ],
        'Front-end development' => [
            ['Guni', ['Bootstrap', 'Responsive', 'Pixel-perfect'], 'Online SMS gateway: send and receive text, images, audio, video and GIFs from any web-enabled device, to one person or a whole contact list.', ['Website' => 'https://gunisms.com.au/']],
            ['SmarterTime', ['Bootstrap', 'Responsive', 'Pixel-perfect'], 'Website for an automatic time tracker and focus app that helps people manage their phone time.', ['Website' => '../../projects/SmarterTimeWeb/']],
            ['Techforing', ['Bootstrap', 'Responsive', 'Landing page'], 'Cybersecurity consultancy with specialists across four continents.', ['Website' => 'https://techforing.com/']],
            ['Listed', ['Bootstrap', 'Responsive'], 'Link all your social profiles in one place, upload vlogs, check audience demographics and share trending posts.', ['Website' => '../../projects/listed-profile/']],
            ['Simply Voting', ['Tailwind', 'Responsive', 'Pixel-perfect'], 'Website for the Simply Voting online election platform.', ['Website' => 'https://www.simplyvoting.com/']],
            ['InstaWP', ['Tailwind', 'Responsive', 'Admin panel'], 'Admin panel for the platform that spins up WordPress sites for testing, staging and demos.', ['Website' => 'https://instawp.com/']],
            ['Dompen', ['Responsive', 'Pixel-perfect', 'Media queries'], 'Responsive build of the Dompen website.', ['Website' => 'https://www.dompen.co/']],
            ['Vendortrax', ['Angular', 'Responsive', 'App design'], 'Control service requests from anywhere: create, assign and approve tasks in the mobile app and share progress directly with customers.', [
                'Website' => 'https://www.vendortrax.com/',
                'Android' => 'https://play.google.com/store/apps/details?id=com.app.vendortrax&hl=en_US',
                'iOS'     => 'https://apps.apple.com/us/app/vendortrax/id1361068841',
            ]],
        ],
        'WordPress' => [
            ['Wake Group', ['WordPress', 'Responsive'], 'Global trader and one of the major manufacturers and suppliers of pure virgin silver mercury, serving the gold and diamond industry.', []],   // wakegroup.in was offline (Dec 2026)
            ['SW London Plumbing', ['WordPress', 'Responsive'], 'Plumbing services company in south-west London.', ['Website' => 'https://www.swlondonplumbing.co.uk/']],
        ],
    ],
];

require __DIR__ . '/../_profile.php';
