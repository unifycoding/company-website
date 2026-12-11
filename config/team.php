<?php

/*
| Upwork stats and client reviews, shared by the main site (index.php) and the team profile pages (teams/...).
| Update the jobs and hours here as the Upwork profiles change; every page that shows them picks up the change.
|
| 'profile' is the key of the member's Upwork link in config/company.php → profiles.
| 'hours', 'jobs' or 'jss' set to null are not shown. 'homepage' => false keeps a member out of the main site's
| Upwork badge and totals (their profile page still shows their figures).
*/

return [
    'upwork' => [
        'jss'     => '100%',
        'members' => [
            'sachin' => ['name' => 'Sachin', 'profile' => 'upwork_sachin', 'jobs' => 29, 'hours' => 6810, 'badge' => 'Top Rated'],
            'rahul'  => ['name' => 'Rahul',  'profile' => 'upwork_rahul',  'jobs' => 11, 'hours' => 1224, 'badge' => ''],
            // No Upwork work of his own yet: the hours and Job Success on his Upwork page are the agency's.
            'vaibhav' => ['name' => 'Vaibhav', 'profile' => 'upwork_vaibhav', 'jobs' => null, 'hours' => null, 'badge' => '', 'jss' => null, 'homepage' => false],
        ],
    ],

    // Client reviews: [client, project, stars (0–5), review]. Sachin's are shown first on the main site.
    'testimonials' => [
        'sachin' => [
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
        ],
        'rahul' => [
            ['Upwork client', 'Figma Design', 5, 'Great communication and excellent deliverables! Exactly what we were looking for. Thanks Rahul!'],
            ['Upwork client', 'HTML/CSS Pages for an Existing Website', 5, 'Rahul did a perfect job. I will definitely work with him again !'],
            ['Upwork client', 'UX/UI Design for a Vue3 Application', 5, 'Rahul is very professional and delivered the work with good collaboration with us. Its has been a successful project. We will have more projects with him'],
            ['Erika Ishikawa', 'DXIA HD · Mockup to HTML UI Design', 5, 'The output was delivered on time and the quality was great. We will order other projects in the future.'],
            ['Jan Bijster', 'Laravel/Vue Project', 4.8, 'Rahul delivered good work and everything nice in time.'],
            ['Rabiul Islam', 'Gray Corp · Landing Page Design (Bootstrap)', 5, 'Rahul is a skilled web designer. He went above and beyond to meet our expectation. Highly recommended.'],
            ['Docket Team', 'PSD/XD to Responsive HTML/CSS', 5, 'Rahul delivered good work on this website HTML/CSS development and I enjoyed working with him. His communication was top-notch, he met all deadlines, and his skills were reasonably strong. I delivered pixel to pixel response pages on time. I enjoyed working with Rahul and will likely have additional jobs for him in the future.'],
        ],
        'vaibhav' => [],
    ],
];
