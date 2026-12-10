<?php

return [
    'eyebrow' => 'Algoritha Services',
    'headline' => $service['title'],
    'headlineAccent' => '',
    'heroDescription' => $service['description'],
    'focusHeading' => 'Areas of support',
    'focus' => array_keys($service['capabilities'] ?? []),
    'processHeading' => 'How we can help',
    'processIntro' => 'The work starts with your priorities and the decisions you need to make.',
    'overviewHeading' => 'Overview',
    'overview' => [$service['intro'] ?? $service['description']],
    'scopeHeading' => 'Areas of support',
    'steps' => [
        'Discuss your requirements' => 'Share the issue and what you need to decide.',
        'Agree on the scope' => 'Confirm priorities, boundaries and timing.',
        'Gather information' => 'Identify the material needed for the work.',
        'Review the findings' => 'Discuss what the review found and any open questions.',
        'Confirm next steps' => 'Agree what needs further attention.',
    ],
    'outcomesHeading' => 'What you receive',
    'outcomesIntro' => 'The scope determines what we cover and how we share the findings.',
    'deliverables' => [
        'Findings overview' => 'A summary of the main points and what they mean for your organisation.',
        'Supporting information' => 'Relevant information for the teams reviewing the findings.',
        'Next steps' => 'Priorities for follow-up and questions that need further review.',
    ],
    'enquiryHeading' => 'Discuss your requirements',
    'enquiryIntro' => 'Tell us what support you need, what you want to achieve and whether you have a deadline.',
    'assessment' => [
        'description' => 'Try a sample command to explore what you might discuss at the start of an engagement.',
        'samples' => [
            '/scope' => [
                'label' => 'Define the scope',
                'query' => '/scope What should we cover in the first discussion?',
                'response' => 'Start with the issue you need to address, the people or teams involved and any deadlines.',
            ],
            '/review' => [
                'label' => 'Prepare for the review',
                'query' => '/review What information might we need?',
                'response' => 'A brief overview is enough to start. We can identify relevant records or systems once the scope is agreed.',
            ],
            '/next' => [
                'label' => 'Follow-up',
                'query' => '/next How will the findings inform our next steps?',
                'response' => 'Review which findings can inform a decision now and which questions need further work.',
            ],
        ],
    ],
    'faqIntro' => 'Find out how to start a discussion about ' . $service['title'] . '.',
    'questions' => [
        'How do I get started?' => 'Tell us what prompted your enquiry, what you need to decide and any dates you’re working towards.',
        'What should I include in my enquiry?' => 'A short description of the issue, your objectives and the best way to reach you is enough. Keep sensitive records out of the form.',
        'Can you work with our existing team?' => 'Tell us which teams are involved so we can discuss their roles and the best way to coordinate the work.',
    ],
];
