<?php
$services = [
    [
        'title' => 'X-Ray',
        'slug' => 'x-ray',
        'description' => 'Digital radiographic imaging designed to support clear skeletal, chest, and routine diagnostic assessment.',
        'featured' => false,
        'icon' => '
            <rect x="10" y="5" width="44" height="54" rx="4"/>
            <path d="M32 14v36M20 16l12 5 12-5"/>
            <path d="M32 25C18 17 13 30 32 34C51 30 46 17 32 25"/>
            <path d="M32 35C18 27 13 40 32 44C51 40 46 27 32 35"/>
            <path d="M25 48l7 5 7-5"/>
        '
    ],
    [
        'title' => 'Ultrasound',
        'slug' => 'ultrasound',
        'description' => 'Non-invasive sonography services for abdominal, pelvic, and soft-tissue diagnostic evaluation.',
        'featured' => true,
        'icon' => '
            <rect x="5" y="6" width="42" height="32" rx="3"/>
            <path d="M12 30l8-17 19 17z"/>
            <path d="M19 28q7-10 14 0M26 38v9M15 47h22"/>
            <rect x="48" y="37" width="9" height="20" rx="4"/>
            <path d="M52 37V22q0-7-5-7"/>
        '
    ],
    [
        'title' => 'CT Scan',
        'slug' => 'ct-scan',
        'description' => 'Cross-sectional computed tomography imaging to assist clinicians with detailed internal visualization.',
        'featured' => false,
        'icon' => '
            <rect x="7" y="5" width="50" height="48" rx="12"/>
            <circle cx="32" cy="29" r="17"/>
            <circle cx="32" cy="33" r="5"/>
            <path d="M20 39h24v10H20z"/>
            <path d="M25 49v10h14V49M12 59h40"/>
            <path d="M26 10h12"/>
        '
    ],
    [
        'title' => 'MRI',
        'slug' => 'mri',
        'description' => 'Magnetic resonance imaging for detailed neurological, joint, and soft-tissue diagnostic review.',
        'featured' => false,
        'icon' => '
            <rect x="5" y="5" width="54" height="48" rx="14"/>
            <circle cx="32" cy="28" r="18"/>
            <circle cx="32" cy="28" r="12"/>
            <circle cx="32" cy="31" r="4"/>
            <path d="M22 37h20v22H22z"/>
            <path d="M26 44h12M16 59h32"/>
        '
    ],
    [
        'title' => 'Pathology',
        'slug' => 'pathology',
        'description' => 'Laboratory sample analysis and routine blood investigations guided by quality laboratory standards.',
        'featured' => false,
        'icon' => '
            <path d="M22 6l13 7-15 27-13-7z"/>
            <path d="M26 4l9 5-3 5-9-5z"/>
            <path d="M12 36l-3 6 7 4 4-8"/>
            <path d="M32 20c23 6 24 30 5 35H15"/>
            <path d="M13 47h22M25 47v8"/>
            <rect x="7" y="55" width="49" height="5" rx="2"/>
        '
    ],
    [
        'title' => 'ECG & Health Checkups',
        'slug' => 'ecg',
        'description' => 'Electrocardiogram testing, digital imaging, and preventive health checkup enquiries.',
        'featured' => false,
        'icon' => '
            <path d="M8 26C2 6 25 3 32 20C39 3 62 6 56 26"/>
            <path d="M15 36l17 18 17-18"/>
            <path d="M3 31h13l7-11 9 20 7-9h22"/>
            <g fill="currentColor" stroke="none">
                <circle cx="3" cy="31" r="1.7"/>
                <circle cx="61" cy="31" r="1.7"/>
            </g>
        '
    ],
    [
        'title' => 'Digital Imaging',
        'slug' => 'digital-imaging',
        'description' => 'Advanced digital imaging services delivering clear, detailed medical images to support accurate diagnostic evaluation.',
        'featured' => false,
        'icon' => '
        <rect x="5" y="7" width="54" height="40" rx="4"/>
        <rect x="12" y="14" width="40" height="26" rx="2"/>
        <circle cx="23" cy="23" r="4"/>
        <path d="M12 36l12-10 9 8 9-12 10 14"/>
        <path d="M25 47v10M39 47v10M19 57h26"/>
    '
    ],
    [
        'title' => 'Health Checkups',
        'slug' => 'health-checkups',
        'description' => 'Preventive health screening and routine diagnostic assessments to support early detection and overall well-being.',
        'featured' => false,
        'icon' => '
        <rect x="12" y="8" width="40" height="50" rx="4"/>
        <rect x="23" y="4" width="18" height="10" rx="3"/>
        <path d="M20 25l4 4 7-8M36 26h8"/>
        <path d="M20 37l4 4 7-8M36 38h8"/>
        <path d="M20 49l4 4 7-8M36 50h8"/>
    '
    ]
];

$testimonials = [
    'left' => [
        [
            'rating' => 5,
            'quote' => 'Excellent diagnostic centre with professional staff, timely reports, reliable services, and clean, well-maintained facilities.',
            'author' => 'Surender Kumar',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Friendly and professional staff, modern facilities, accurate reports, and knowledgeable doctors made my experience excellent.',
            'author' => 'my favorites',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Excellent diagnostic services at reasonable prices, with very good staff and a positive overall experience.',
            'author' => 'Renu Sharma',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Good service and friendly staff, with my X-ray completed without delays and reports delivered promptly.',
            'author' => 'Parminder Singh',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Excellent service, reasonable prices, and very good hospitality make this diagnostic centre a positive experience.',
            'author' => 'Seema Gulati',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
    ],

    'right' => [
        [
            'rating' => 5,
            'quote' => 'I visited the diagnostic centre for my friend’s X-ray and had an overall good experience.',
            'author' => 'Pankaj Badiyari',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'The staff and owner are very nice, and the centre provides good diagnostic services.',
            'author' => 'Suman Shakya',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Caring staff, clear explanations, spotless facilities, and quick, accurate results made me feel comfortable throughout.',
            'author' => 'DIPOO SBI',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Excellent and economical service for my mother, with trained technicians, prompt responses, and quick reports.',
            'author' => 'Naveen Vashisht',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
        [
            'rating' => 5,
            'quote' => 'Advanced equipment, clean and spacious facilities, and friendly staff make this diagnostic centre highly recommended.',
            'author' => 'रवि पंडित',
            'subtitle' => 'Google Review',
            'avatar' => 'assets/images/author-avatar.svg',
        ],
    ],
];

$blogs = [
    [
        'title' => 'How to Prepare for Your Ultrasound or Fasting Blood Test',
        'category' => 'Preparation Guide',
        'date' => 'Dec 2026',
        'read_time' => '3 min read',
        'image' => 'assets/images/blog/blog-1.jpg',
        'excerpt' => 'Simple pre-test checklist covering hydration, fasting windows, and carrying prior medical records for a smooth visit.',
        'link' => 'service-details.html?service=ultrasound',
    ],
    [
        'title' => 'Understanding Digital X-Ray & Diagnostic Imaging Reports',
        'category' => 'Imaging Insights',
        'date' => 'Dec 2026',
        'read_time' => '4 min read',
        'image' => 'assets/images/blog/blog-2.jpg',
        'excerpt' => 'What to expect during a digital X-ray appointment and how clear imaging assists your physician in clinical evaluation.',
        'link' => 'service-details.html?service=x-ray',
    ],
    [
        'title' => 'Why Routine Preventive Health Checkups Matter',
        'category' => 'Preventive Care',
        'date' => 'Dec 2026',
        'read_time' => '3 min read',
        'image' => 'assets/images/blog/blog-3.jpg',
        'excerpt' => 'Learn how periodic diagnostic screenings help you and your doctor monitor key wellness markers proactively.',
        'link' => 'packages.html',
    ],
];
?>