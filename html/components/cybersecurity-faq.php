<section class="faq" id="faq" aria-labelledby="faq-title">
  <div class="faq__frame">
    <div class="faq__intro">
      <h2 id="faq-title">Frequently Asked Questions</h2>
      <p><?= e($faqIntro ?? 'Find out how Algoritha can help with cybersecurity strategy, implementation, and CERT-In readiness.') ?></p>
      <p class="faq__contact">
        <span>Have a different question?</span>
        <a href="<?= e($consultationHref ?? '#cybersecurity-enquiry') ?>">
          <span class="get-started__avatars" aria-hidden="true"><i></i><i></i><i></i></span>
          Talk to our team
        </a>
      </p>
    </div>

    <div class="faq__list">
      <?php if (isset($questions)): ?>
        <?php $firstQuestion = array_key_first($questions); ?>
        <?php foreach ($questions as $question => $answer): ?>
          <details name="algoritha-faq"<?= $question === $firstQuestion ? ' open' : '' ?>>
            <summary><?= e($question) ?></summary>
            <p><?= e($answer) ?></p>
          </details>
        <?php endforeach; ?>
      <?php else: ?>
        <details name="algoritha-faq">
          <summary>What does Algoritha do?</summary>
          <p>We help organisations identify security gaps, prioritise what to fix, and put the right controls in place. Our work can span strategy, implementation, and training for the people who will maintain those controls.</p>
        </details>
        <details name="algoritha-faq" open>
          <summary>How do I get started with Algoritha?</summary>
          <p>Tell us what you want to secure, where you need help, and any deadlines you’re working towards. That gives us a starting point for discussing your priorities and agreeing on the scope of work.</p>
        </details>
        <details name="algoritha-faq">
          <summary>Which areas of cybersecurity can you help with?</summary>
          <p>We cover endpoint, identity and access, application, network, data, cloud, and operational technology security. Browse the <a href="<?= e($solutionsHref ?? '#cybersecurity-solutions') ?>">Cybersecurity Solutions</a> section to see examples of work in each area.</p>
        </details>
        <details name="algoritha-faq">
          <summary id="cert-in-readiness">Can you help us prepare for CERT-In requirements?</summary>
          <p>We can help you review existing processes, identify gaps, and plan implementation work for areas such as logging, incident response, and documentation.</p>
        </details>
        <details name="algoritha-faq">
          <summary>Can you work with our existing tools and team?</summary>
          <p>Yes. We start by understanding your current tools, workflows, and responsibilities. We use that information to identify where changes are needed and where existing controls can be improved.</p>
        </details>
        <details name="algoritha-faq">
          <summary>Do you offer advisory as well as implementation?</summary>
          <p>Yes. Advisory helps you decide what to prioritise and build a roadmap. Implementation helps your team put that plan into practice. You can start with either or combine the two.</p>
        </details>
        <details name="algoritha-faq">
          <summary>Can you train our team on the new processes?</summary>
          <p>Yes. Workshops can cover revised workflows, incident response roles, or other changes your team needs to practise as part of the engagement.</p>
        </details>
        <?php if ($redTeamingQuestions ?? false): ?>
          <details name="algoritha-faq">
            <summary>How is red teaming different from a penetration test?</summary>
            <p>A penetration test typically looks for weaknesses in defined systems. Red teaming evaluates how your organisation prevents, detects and responds to a realistic scenario within an agreed scope.</p>
          </details>
          <details name="algoritha-faq">
            <summary>How do you manage disruption during an exercise?</summary>
            <p>Before testing, we agree on permitted systems, time windows, safeguards and who to contact if the exercise needs to pause.</p>
          </details>
        <?php endif; ?>
        <details name="algoritha-faq">
          <summary>What should I include in my enquiry?</summary>
          <p>Share the security area you’re concerned about, the outcome you need, and any important dates. A brief description of your environment is enough to start.</p>
        </details>
      <?php endif; ?>
    </div>
  </div>
</section>
