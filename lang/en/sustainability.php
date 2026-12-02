<?php

// Documented values and plans only (Company Profile 2026, p.2, p.9, p.10).

return [

    'meta_title' => 'Sustainability & Safety | LiFoPu Trading',
    'meta_description' => 'How LiFoPu approaches safety, compliance, environmental responsibility, reliability and local employment.',

    'eyebrow' => 'Sustainability & Safety',
    'title' => 'Building a more sustainable future through responsible business practices.',

    'pillars' => [
        [
            'id' => 'safety',
            'value' => 'Commitment to Safety and Compliance',
            'text' => 'ensuring all operations meet regulatory and safety standards.',
            'detail' => 'Fuel handling at our stations and bulk transport on the road are where these standards matter most. Regulatory compliance is one of the strengths the company builds on.',
        ],
        [
            'id' => 'environment',
            'value' => 'Environmental Sustainability',
            'text' => 'promoting eco-friendly practices and responsible resource use.',
            'detail' => 'Environmental standards are maintained alongside safety standards across our operations.',
        ],
        [
            'id' => 'continuity',
            'value' => 'Reliability and Continuity',
            'text' => 'maintaining consistent operations and service, even during challenges.',
            'detail' => 'Integrated retail, wholesale and fuel bulk transportation operations help keep supply reliable and operations continuous across our markets.',
        ],
        [
            'id' => 'local',
            'value' => 'Local Impact and Job Creation',
            'text' => 'contributing to economic growth by creating employment opportunities and supporting local communities.',
            'detail' => 'LiFoPu employs a strong and dedicated workforce',
        ],
    ],

    // 'text' is the wording supplied by the company (November 2026), unchanged. 'highlights' are exact phrases
    // from it that get a marker; 'nodes' label the illustration (icons: resources/views/partials/commitment-icon).
    'commitments' => [
        [
            'eyebrow' => 'Our operations',
            'title' => 'Responsible and efficient at every stage.',
            'text' => 'LiFoPu is committed to responsible and efficient operations across every stage of its fuel supply activities. We uphold safety measures, promote environmental awareness, and maintain quality standards throughout our operations. By strengthening our infrastructure, improving operational efficiency, and developing our service capabilities, we continue working toward a safer, more reliable, and customer-oriented energy supply system.',
            'highlights' => ['safety measures', 'environmental awareness', 'quality standards', 'a safer, more reliable, and customer-oriented energy supply system'],
            'visual' => 'flow',
            'caption' => 'Every stage of fuel supply',
            'nodes' => [
                ['icon' => 'depot', 'label' => 'Depot'],
                ['icon' => 'truck', 'label' => 'Transport'],
                ['icon' => 'pump', 'label' => 'Station'],
                ['icon' => 'customer', 'label' => 'Customer'],
            ],
        ],
        [
            'eyebrow' => 'Community',
            'title' => 'Responsibility is part of the load.',
            'text' => 'LiFoPu is committed to making a positive difference beyond its core business operations. By providing employment opportunities, supporting local communities, encouraging local participation, and contributing to economic development, we aim to build lasting relationships and create shared value for the people and communities around us.',
            'highlights' => ['employment opportunities', 'supporting local communities', 'encouraging local participation', 'contributing to economic development', 'shared value'],
            'visual' => 'ripple',
            'caption' => 'Beyond our core business',
            'nodes' => [
                ['icon' => 'jobs', 'label' => 'Employment'],
                ['icon' => 'homes', 'label' => 'Local communities'],
                ['icon' => 'people', 'label' => 'Local participation'],
                ['icon' => 'growth', 'label' => 'Economic development'],
            ],
        ],
    ],

];
