<?php

/*
| Company details, shared by the main site (index.php) and the academy (academy/config/academy.php).
| Change them here once. The academy's .env can still override any value with its ACADEMY_* variable.
|
| Keep secrets (passwords, API keys) out of this file: it is plain PHP, read by both apps.
*/

return [
    'name'       => 'Unify Coding',
    // The proprietor.
    'legal_name' => 'Sachin Kumar',
    // The registered address, as on the GST registration (printed on invoices).
    'address'    => '2326/70, Patel Road, Old Town, Ambala, Haryana 134003',
    'city'       => 'Ambala',
    'email'      => 'unifycoding@gmail.com',
    // Digits only (used for tel: and WhatsApp links); 'phone_display' is how it is shown on the site.
    'phone'         => '9034327894',
    'phone_display' => '+91 90343 27894',
    'website'    => 'https://unifycoding.com',
    'gstin'      => '06EFIPK5991B1ZB',
    // The first two digits of the GSTIN.
    'state_code' => '06',

    // The training centre.
    'location' => [
        'address' => 'First Floor, 2326/70, Patel Road, Old Town, Ambala, Haryana 134003',
        'map_url' => 'https://maps.app.goo.gl/FktVeX8vJTYNzju86',
    ],

    // Public profiles.
    'profiles' => [
        'linkedin'      => 'https://www.linkedin.com/in/sachinkumar121/',
        'github'        => 'https://github.com/sachinkumar121',
        'stackoverflow' => 'https://stackoverflow.com/users/skarora',
        'upwork_sachin' => 'https://www.upwork.com/freelancers/~0149360146c92a75d2',
        'upwork_rahul'  => 'https://www.upwork.com/freelancers/~0198a671bb0e13f0c6',
        'upwork_vaibhav' => 'https://www.upwork.com/freelancers/~013f5d428b8844c620',
        // The Unify Coding agency on Upwork (team members are associated with it).
        'upwork_agency' => 'https://www.upwork.com/agencies/1481215976349818880/',
        'academy'       => 'https://academy.unifycoding.com',
        'reviews'       => 'https://unifycoding.com/#testimonials',
        // Google Business Profile → Ask for reviews: the "write a review" link, e.g. https://g.page/r/XXXX/review.
        'google_review' => null,
    ],

    // Academy class and project lab timings, Monday to Friday: each batch's start (24-hour) and the lengths in minutes.
    // The academy works out the end times and "90 minutes" or "4 hours a day" from these. A lab start left null: the
    // morning lab starts when the class ends, the evening lab ends when the class starts.
    'academy_timings' => [
        'morning_class_start' => '10:00',
        'evening_class_start' => '17:30',
        'class_minutes'       => 90,
        'lab_minutes'         => 150,
        'morning_lab_start'   => null,
        'evening_lab_start'   => null,
    ],

    // For NEFT, RTGS or IMPS (and SWIFT from abroad): printed on invoices.
    'bank' => [
        'name'           => 'HDFC',
        'account_holder' => 'Sachin Kumar',
        'account_number' => '50200071184967',
        'ifsc'           => 'HDFC0003988',
        'branch_code'    => '003988',
        'swift'          => 'HDFCINBBXXX',
    ],
];
