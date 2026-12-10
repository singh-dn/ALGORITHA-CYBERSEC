<?php

return [
    'eyebrow' => 'Algoritha Security · Offensive Security Practice',
    'headline' => 'Red Teaming',
    'heroDescription' => 'Controlled, real-world adversary simulations that test how well your people, processes, and technology detect and stop a determined attack.',
    'focusHeading' => 'Engagement details',
    'heroFacts' => [
        'Typical duration' => '4 to 6 weeks',
        'Operational impact' => 'Designed to avoid downtime',
    ],
    'overviewHeading' => 'What Red Teaming actually is',
    'overview' => [
        'Most organizations run regular vulnerability scans and annual penetration tests. Those exercises are valuable, but they usually check individual systems in isolation—often with your IT and security teams fully aware of the test window and IP addresses.',
        'Red Teaming takes a more realistic approach. Instead of asking “which individual bugs exist?”, it asks “if a capable attacker targeted our organization today, could they reach critical financial systems or customer data—and how quickly would our defenders notice?”',
        'At Algoritha Security, our senior offensive specialists emulate real threat actors across external networks, employee workflows, cloud consoles, and internal Active Directory paths. Every action is tightly governed by pre-agreed Rules of Engagement with safeguards designed to protect live operations.',
    ],
    'overviewQuote' => '“A penetration test checks whether your doors are locked. A Red Team exercise tests whether anyone notices when someone tries to climb through a side window.”',
    'scopeHeading' => 'Why standard audits alone leave blind spots',
    'scopeCopy' => [
        'Real-world incidents rarely rely on a single dramatic software flaw. Instead, attackers chain small, everyday gaps together: an exposed credential, a loosely scoped service account, an unmonitored VPN portal, or an alert that gets buried inside a busy SOC queue.',
        'Because our exercises test detection and response alongside technical controls, leadership gains an honest picture of true readiness—not just a passing compliance checklist.',
    ],
    'processHeading' => 'How an engagement unfolds',
    'processIntro' => '',
    'steps' => [
        'Scoping & Rules of Engagement' => 'We align with your leadership white cell on realistic crown-jewel objectives, explicit off-limits systems, emergency halt channels, and legal authorization before a single packet is sent.',
        'Reconnaissance & Initial Access' => 'We assess public-facing services and identity exposure within the agreed scope, then check how your controls detect and respond to simulated access attempts.',
        'Controlled Lateral Movement' => 'We evaluate whether EDR, SIEM and SOC processes detect and escalate simulated attempts to move between systems or access protected data.',
        'Purple-Team Debrief & Remediation' => 'We sit down directly with your blue team to replay every step chronologically—showing exactly where alerts fired, where telemetry was missing, and how to address each path identified during the exercise.',
    ],
    'outcomesHeading' => 'What your team receives',
    'outcomesIntro' => '',
    'deliverables' => [
        'Executive Readiness Brief' => 'summarizing business risk, detection gaps, and prioritized board recommendations.',
        'Full Chronological Attack-Path Report' => 'with reproducible evidence, timestamps, and MITRE ATT&CK mapping.',
        'Blue-Team Detection Tuning Guide' => 'with concrete SIEM/EDR alert rules to catch similar tactics in the future.',
        'Live Replay Workshop' => 'walking your IT, SOC, and engineering leads through every milestone and validating fixes.',
    ],
    'enquiryHeading' => 'Plan a controlled Red Team exercise',
    'enquiryIntro' => 'Speak directly with a senior offensive lead at Algoritha Security to discuss scope, timelines, and safe rules of engagement.',
    'consultationLabel' => 'Request a Scoping Conversation',
    'assessment' => [
        'description' => 'Try a sample command to see what a red team exercise can tell you about scope, detection, and reporting.',
        'samples' => [
            '/scope' => [
                'label' => 'Scope and safeguards',
                'query' => '/scope Outline the objective and safeguards for the exercise.',
                'response' => 'Agree on critical assets, exercise objectives, and safeguards before testing begins.',
            ],
            '/detection' => [
                'label' => 'Detection and response',
                'query' => '/detection Show how our team’s detection and response will be reviewed.',
                'response' => 'Review what was logged, which events triggered alerts, and how those alerts were handled.',
            ],
            '/report' => [
                'label' => 'Findings and fixes',
                'query' => '/report Summarise the findings we should fix first and how to verify them.',
                'response' => 'Prioritise findings by business impact and agree on owners and verification steps.',
            ],
        ],
    ],
];
