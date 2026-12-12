<?php
$reasons = [
    [
        'title' => 'Clear audit priorities',
        'detail' => 'See which controls need attention, what the evidence shows and who can take the next step. We agree audit scope and reporting criteria with you before fieldwork.',
        'topics' => ['IS audit', 'Control evidence', 'Remediation'],
        'links' => ['is-audit-regulatory-compliance' => 'Explore IS audit'],
        'icon' => 'M8 4H5a1 1 0 0 0-1 1v15h16V5a1 1 0 0 0-1-1h-3M8 2h8v5H8zM8 12h8m-8 4h5',
    ],
    [
        'title' => 'Tested defences',
        'detail' => 'Use VAPT to find weaknesses and red teaming to see how your defences hold up. Get findings your team can prioritise and retest as agreed.',
        'topics' => ['VAPT', 'Red teaming', 'Retesting'],
        'links' => ['vapt-red-teaming' => 'Explore security testing'],
        'icon' => 'M12 2v4m0 12v4M2 12h4m12 0h4M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z',
    ],
    [
        'title' => 'Analyst-led monitoring',
        'detail' => 'Get analysts to review security events, investigate suspicious activity and track threats relevant to your organisation. Agree how significant findings reach your team.',
        'topics' => ['Managed SOC', 'Alert triage', 'Threat intelligence'],
        'links' => ['managed-soc-threat-intelligence' => 'Explore managed SOC'],
        'icon' => 'M3 4h18v13H3zM8 21h8m-4-4v4M5 11h4l2-4 3 7 2-3h3',
    ],
    [
        'title' => 'Evidence-led investigations',
        'detail' => 'Establish what happened in a cyber incident or suspected fraud case. Preserve evidence and use the findings to guide recovery or follow-up decisions.',
        'topics' => ['Digital forensics', 'Incident response', 'Fraud risk'],
        'links' => [
            'digital-forensics-incident-response' => 'Explore DFIR',
            'fraud-risk-management-investigations' => 'Explore fraud investigations',
        ],
        'icon' => 'M16 10a6 6 0 1 1-12 0 6 6 0 0 1 12 0Zm-2 4 6 6m-12-9 2 2 3-4',
    ],
    [
        'title' => 'Rehearsed response',
        'detail' => 'Practise the decisions, handoffs and communications your teams will face in a cyber crisis. Use the exercise findings to improve your response plan.',
        'topics' => ['Crisis drills', 'Tabletop exercises', 'Response plans'],
        'links' => ['cyber-crisis-drills-tabletop-exercises' => 'Explore crisis exercises'],
        'icon' => 'M3 5h18v12H3zM12 17v4m-4 0h8M7 10h2m3 0h5m-10 3h6m3 0h1',
    ],
    [
        'title' => 'Privacy and AI governance',
        'detail' => 'Map personal data, assess DPDP readiness and plan privacy safeguards. Review how your organisation approves, validates and monitors AI systems.',
        'topics' => ['DPDP readiness', 'Privacy audits', 'AI risk'],
        'links' => [
            'dpdp-compliance-data-privacy-audits' => 'Explore DPDP compliance',
            'ai-governance-risk-assessment-audits' => 'Explore AI governance',
        ],
        'icon' => 'M12 2 4 6v5c0 5 3 8 8 11 5-3 8-6 8-11V6l-8-4Zm-3 9 2 2 4-4',
    ],
    [
        'title' => 'Labs built for your casework',
        'detail' => 'Design a digital forensics lab around the cases you handle. Plan your equipment, evidence-handling workflows and examiner training together.',
        'topics' => ['Lab design', 'Evidence workflows', 'Examiner training'],
        'links' => ['digital-forensics-lab-setup' => 'Explore forensic lab setup'],
        'icon' => 'M7 3h10m-7 0v7l-5 8a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-8V3M8 15h8',
    ],
];
?>
<section class="overview domains" id="domains" aria-labelledby="why-algoritha">
  <div class="blue-wave overview__wave" aria-hidden="true"><canvas width="73" height="768"></canvas></div>
  <div class="overview__panel domains__panel">
    <header class="domains__header">
      <h2 id="why-algoritha">Why choose Algoritha?</h2>
    </header>
    <div class="domain-list">
      <?php foreach ($reasons as $index => $reason): ?>
        <?php $bodyId = 'why-algoritha-reason-' . ($index + 1); ?>
        <article class="domain-card<?= $index === 0 ? ' is-open' : '' ?>">
          <button class="domain-tab" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="<?= e($bodyId) ?>">
            <svg class="domain-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.35" stroke-linejoin="round" stroke-linecap="round" aria-hidden="true"><path d="<?= e($reason['icon']) ?>"/></svg>
            <span class="domain-label"><?= e($reason['title']) ?></span>
          </button>
          <div class="domain-body" id="<?= e($bodyId) ?>"<?= $index === 0 ? '' : ' inert' ?>>
            <h3><?= e($reason['title']) ?></h3>
            <p><?= e($reason['detail']) ?></p>
            <ul><?php foreach ($reason['topics'] as $topic): ?><li><?= e($topic) ?></li><?php endforeach; ?></ul>
            <div class="domain-actions">
              <?php foreach ($reason['links'] as $slug => $label): ?>
                <a class="domain-more" href="<?= e($services[$slug]['path']) ?>"><?= e($label) ?></a>
              <?php endforeach; ?>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
