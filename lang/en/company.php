<?php

// Shared company facts. Sources: LiFoPu Company Profile 2026 (P) and
// LiFoPu Brand Guideline 2025 (G). See CONTENT_REGISTER.md for status.

return [

    'name' => 'LiFoPu Trading',
    'tagline' => 'Live For Purpose.',

    // P.3
    'acronym' => 'The name LiFoPu is an acronym for “Live For Purpose,” symbolizing a commitment to pursuing one’s purpose wholeheartedly.',
    // G.5
    'acronym_brand' => 'Wholehearted dedication to Mission, People, and Progress.',

    // P.6, as revised by the company (November 2026).
    'mission' => 'At LiFoPu, we are dedicated to delivering uninterrupted services while upholding the highest standards of quality, integrity, and customer satisfaction.',
    'vision' => 'Our vision is to be a trusted force in petroleum distribution and transportation, driving efficiency, innovation, and sustainable growth while powering industries and communities.',

    // P.9: exact wording.
    'competitive_advantage' => 'LiFoPu stands out for its commitment to operational excellence, reliability, and customer satisfaction. In addition, we continuously explore innovative solutions to enhance our offerings and exceed customer expectations by leveraging the power of well-interpreted data.',

    // P.9: exact wording.
    'values' => [
        ['name' => 'Customer-Centric Approach', 'text' => 'prioritizing the needs and satisfaction of our customers.', 'glyph' => 'pinwheel'],
        ['name' => 'Commitment to Safety and Compliance', 'text' => 'ensuring all operations meet regulatory and safety standards.', 'glyph' => 'diamond'],
        ['name' => 'Environmental Sustainability', 'text' => 'promoting eco-friendly practices and responsible resource use.', 'glyph' => 'pairs'],
        ['name' => 'Reliability and Continuity', 'text' => 'maintaining consistent operations and service, even during challenges.', 'glyph' => 'star'],
        ['name' => 'Local Impact and Job Creation', 'text' => 'contributing to economic growth by creating employment opportunities and supporting local communities.', 'glyph' => 'mark'],
    ],

    // P.2: competitive strengths.
    'strengths' => ['Disciplined execution', 'Data-informed decision-making', 'Regulatory compliance', 'A customer-first approach'],

    // P.3
    'stations' => ['Amoudi Plaza', 'Pastor', 'Wolayta', 'Humbo NOC'],

    // P.2 / P.3: figures must be confirmed as current before launch.
    'stats' => [
        ['key' => 'founded', 'value' => '2013', 'count' => 2013, 'decimals' => 0, 'prefix' => '', 'suffix' => '', 'label' => 'Established', 'detail' => 'August 2013, as a transport company'],
        ['key' => 'stations', 'value' => '4', 'count' => 4, 'decimals' => 0, 'prefix' => '', 'suffix' => '', 'label' => 'Modern fuel service stations', 'detail' => 'Amoudi Plaza · Pastor · Wolayta · Humbo NOC'],
        ['key' => 'turnover', 'value' => 'ETB 4.6B+', 'count' => 4.6, 'decimals' => 1, 'prefix' => 'ETB ', 'suffix' => 'B+', 'label' => 'Annual sales turnover', 'detail' => 'Exceeding ETB 4.6 billion'],
        ['key' => 'people', 'value' => '100+', 'count' => 100, 'decimals' => 0, 'prefix' => '', 'suffix' => '+', 'label' => 'Permanent employees', 'detail' => 'A workforce of more than 100'],
    ],
    //'ranking' => 'Our service stations consistently rank among the top ten nationwide in combined fuel and lubricant sales.',
    'stats_source' => 'Figures as published in the LiFoPu Company Profile, 2026 edition.',

    // P.2, P.3, P.7, P.10. Ethiopian calendar equivalents verified by date arithmetic.
    'timeline' => [
        [
            'id' => 'founded',
            'gc' => 'August 2013',
            'ec' => 'Hamle to Nehase 2005 E.C.',
            'marker' => '2013',
            'marker_ec' => '2005',
            'title' => 'Founded as a transport company',
            'text' => 'LiFoPu was established in August 2013, initially as a transport service provider. The road is where the company began.',
            'status' => 'done',
        ],
        [
            'id' => 'machinery',
            'gc' => 'Later',
            'ec' => 'Later',
            'marker' => 'Then',
            'marker_ec' => 'Then',
            'title' => 'Construction machinery rental',
            'text' => 'The company strategically evolved into construction machinery rental, part of a disciplined growth strategy focused on high-impact sectors of the economy.',
            'status' => 'done',
        ],
        [
            'id' => 'petroleum',
            'gc' => 'August 2023 - TODATE',
            'ec' => 'Hamle to Nehase 2015 E.C. to date',
            'marker' => '2023 - TODATE',
            'marker_ec' => '2015 to date',
            'title' => 'Petroleum, bulk transport and coffee',
            'text' => 'LiFoPu expanded into the distribution and retailing of petroleum products: fuel, lubricants and LPG. Today it runs Petroleum Products Distribution, Fuel Bulk Transportation from source depots, and Coffee Export through its sister company Lela Trading.',
            'status' => 'done',
        ],
        [
            'id' => 'today',
            'gc' => 'Today',
            'ec' => 'Today',
            'marker' => 'Now',
            'marker_ec' => 'Now',
            'title' => 'An integrated energy operation',
            'text' => 'Modern fuel service stations, authorized sub-distribution of Caltex lubricants, and integrated retail, wholesale and fuel bulk transportation operations, plus coffee export trading through sister company Lela Trading.',
            'status' => 'done',
        ],
        [
            'id' => 'future',
            'gc' => 'Planned',
            'ec' => 'Planned',
            'marker' => 'Future plans',
            'marker_ec' => 'Future plans',
            'title' => 'Toward integrated energy solutions',
            'text' => 'LiFoPu plans to add electric vehicle charging alongside traditional fuel services, transform its service stations to meet evolving customer needs, and build strategic partnerships with trusted lubricant suppliers, ready for a gradual transition toward diversified energy.',
            'status' => 'planned',
        ],
    ],

    // P.5: functions only, no names. Four levels, as the profile chart draws them:
    // General Manager > function heads > posts > the roles under a post.
    'org' => [
        'head' => 'General Manager',
        'units' => [
            ['name' => 'Operations', 'lead' => 'Operations Manager', 'posts' => [
                ['title' => 'Retail manager', 'roles' => ['Station supervisors', 'Court supervisors', 'Cashiers', 'Pump attendants', 'Storekeepers']],
                ['title' => 'Transport manager', 'roles' => ['Logistics supervisor']],
                ['title' => 'Technical supervisor', 'roles' => ['Technicians']],
            ]],
            ['name' => 'Lubricants', 'lead' => 'Lubricants Manager', 'posts' => [
                ['title' => 'Sales representatives', 'roles' => []],
                ['title' => 'Store keepers', 'roles' => []],
            ]],
            ['name' => 'Resources', 'lead' => 'Resources Manager', 'posts' => [
                ['title' => 'Human resource head', 'roles' => []],
                ['title' => 'IT systems supervisor', 'roles' => []],
                ['title' => 'Real estate head', 'roles' => []],
            ]],
            ['name' => 'Finance', 'lead' => 'Finance Manager', 'posts' => [
                ['title' => 'Chief accountant', 'roles' => []],
                ['title' => 'Cashiers', 'roles' => []],
                ['title' => 'Accounts receivable clerk', 'roles' => []],
                ['title' => 'Accounts payable clerk', 'roles' => []],
            ]],
            ['name' => 'Legal', 'lead' => 'Legal Department', 'posts' => []],
            ['name' => 'Internal Audit', 'lead' => 'Internal Auditor', 'posts' => []],
        ],
    ],

    // G.9: concept behind the mark.
    'mark_story' => [
        ['title' => 'Guiding symbol: northing arrow', 'text' => 'Represents direction, clarity, and progress. The upward arrow is a metaphor for purposeful growth, LiFoPu’s True North across all industries.'],
        ['title' => 'Letter ‘L’ integration', 'text' => 'The ‘L’ from LiFoPu forms the base of the arrow, tying the symbol back to brand identity while reinforcing recognition and originality.'],
        ['title' => 'Final mark', 'text' => 'A dynamic, abstract arrow with a subtle ‘L’, symbolizing forward momentum and purpose. Its split form signifies guidance and purpose.'],
    ],

    // G.8
    'personality' => 'Reliably bold, clean, fast, and supremely professional yet always grounded in the people and places that make LiFoPu’s success possible.',

];
