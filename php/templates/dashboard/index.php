<div class="dashboard-intro">
    <h1>Enquiries dashboard</h1>
    <p>Review submissions from the Algoritha website. Dates and times are shown in IST.</p>
</div>

<?php if ($error !== ''): ?><p class="dashboard-notice" role="alert"><?= e($error) ?></p><?php endif; ?>
<?php if ($report === null): return; endif; ?>

<section class="dashboard-metrics" aria-label="Enquiry totals">
    <?php foreach (['total' => 'All enquiries', 'week' => 'Last 7 days', 'month' => 'Last 30 days'] as $key => $label): ?>
        <dl class="dashboard-panel dashboard-metric">
            <dt><?= e($label) ?></dt>
            <dd><?= e(number_format((int) $report['stats'][$key])) ?></dd>
        </dl>
    <?php endforeach; ?>
</section>

<div class="dashboard-charts">
    <section class="dashboard-panel dashboard-chart" aria-labelledby="activity-title">
        <h2 id="activity-title">Daily enquiry activity</h2>
        <p>Last 7 calendar days</p>
        <?php $peakDay = max(1, ...array_column($report['activity'], 'total')); ?>
        <ul class="dashboard-bars">
            <?php foreach ($report['activity'] as $day): ?>
                <li>
                    <time datetime="<?= e($day['date']) ?>"><?= e($day['label']) ?></time>
                    <progress value="<?= e($day['total']) ?>" max="<?= e($peakDay) ?>" aria-label="<?= e($day['label']) ?> enquiries"></progress>
                    <strong><?= e(number_format($day['total'])) ?></strong>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
    <section class="dashboard-panel dashboard-chart" aria-labelledby="service-title">
        <h2 id="service-title">Most requested services</h2>
        <p>Last 30 calendar days</p>
        <?php if ($report['topServices']): ?>
            <ul class="dashboard-services">
                <?php foreach ($report['topServices'] as $service): ?>
                    <li><span><?= e(dashboardServiceName($service['service'], $services)) ?></span><strong><?= e(number_format((int) $service['total'])) ?></strong></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="dashboard-chart-empty">No enquiries in this period.</p>
        <?php endif; ?>
    </section>
</div>

<?php if ($enquiryId !== null): ?>
    <section id="enquiry-detail" class="dashboard-panel dashboard-detail" aria-labelledby="detail-title">
        <div class="dashboard-section-heading">
            <h2 id="detail-title">Enquiry #<?= e($enquiryId) ?></h2>
            <a href="/admin/?page=<?= e($report['page']) ?>#enquiries">Back to enquiries</a>
        </div>
        <?php if ($report['enquiry'] === null): ?>
            <p>This enquiry could not be found.</p>
        <?php else: ?>
            <?php
            $enquiry = $report['enquiry'];
            $details = [
                'Name' => $enquiry['name'],
                'Email' => $enquiry['email'],
                'Organisation' => $enquiry['organisation'],
                'Service' => dashboardServiceName($enquiry['service'], $services),
                'Domain' => $enquiry['security_domain'],
                'Source page' => $enquiry['source_path'],
                'Received' => dashboardLocalDate($enquiry['created_at'])->format('j M Y, g:i a') . ' IST',
            ];
            ?>
            <dl class="dashboard-detail-fields">
                <?php foreach ($details as $label => $value): ?>
                    <div>
                        <dt><?= e($label) ?></dt>
                        <dd><?= e(($value === '' || $value === null) ? 'Not provided' : $value) ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
            <h3>Message</h3>
            <p class="dashboard-message"><?= e($enquiry['message'] === '' ? 'No message provided.' : $enquiry['message']) ?></p>
        <?php endif; ?>
    </section>
<?php endif; ?>

<section id="enquiries" class="dashboard-panel dashboard-enquiries" aria-labelledby="enquiries-title">
    <div class="dashboard-section-heading">
        <h2 id="enquiries-title">Website enquiries</h2>
        <p><?= e(number_format($report['total'])) ?> <?= $report['total'] === 1 ? 'match' : 'matches' ?></p>
    </div>

    <form class="dashboard-filters" action="/admin/" method="post">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <div class="dashboard-field">
            <label for="dashboard-search">Search</label>
            <input id="dashboard-search" type="search" name="search" value="<?= e($filters['search']) ?>" maxlength="160" placeholder="Name, email or organisation" autocomplete="off">
        </div>
        <div class="dashboard-field">
            <label for="dashboard-service">Service</label>
            <select id="dashboard-service" name="service">
                <option value="">All services</option>
                <?php foreach ($report['serviceOptions'] as $service): ?>
                    <?php if ($service === '') { continue; } ?>
                    <option value="<?= e($service) ?>"<?= $filters['service'] === $service ? ' selected' : '' ?>><?= e(dashboardServiceName($service, $services)) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="dashboard-field">
            <label for="dashboard-period">Received</label>
            <select id="dashboard-period" name="period">
                <?php foreach (['all' => 'Any time', '7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days'] as $period => $label): ?>
                    <option value="<?= e($period) ?>"<?= $filters['period'] === (string) $period ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="dashboard-filter-actions">
            <button class="dashboard-button" type="submit" name="action" value="filter">Apply filters</button>
            <button class="dashboard-button dashboard-button-secondary" type="submit" name="action" value="clear-filters">Clear</button>
        </div>
    </form>

    <?php if (!$report['enquiries']): ?>
        <p class="dashboard-table-empty">No enquiries match these filters.</p>
    <?php else: ?>
        <div class="dashboard-table-wrap" tabindex="0" role="region" aria-label="Enquiry results">
            <table>
                <thead>
                    <tr><th scope="col">Contact</th><th scope="col">Organisation</th><th scope="col">Service</th><th scope="col">Received</th><th scope="col">Details</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($report['enquiries'] as $row): ?>
                        <?php $received = dashboardLocalDate($row['created_at']); ?>
                        <tr>
                            <th scope="row"><?= e($row['name']) ?></th>
                            <td><?= e($row['organisation'] ?: 'Not provided') ?></td>
                            <td><?= e(dashboardServiceName($row['service'], $services)) ?></td>
                            <td><time datetime="<?= e($received->format(DATE_ATOM)) ?>"><?= e($received->format('j M Y, g:i a')) ?></time></td>
                            <td><a href="/admin/?page=<?= e($report['page']) ?>&amp;enquiry=<?= e($row['id']) ?>#enquiry-detail" aria-label="View enquiry <?= e($row['id']) ?>">View<span class="dashboard-id"> #<?= e($row['id']) ?></span></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if ($report['pageCount'] > 1): ?>
            <nav class="dashboard-pagination" aria-label="Enquiry results pages">
                <span>Page <?= e($report['page']) ?> of <?= e($report['pageCount']) ?></span>
                <div>
                    <?php if ($report['page'] > 1): ?><a href="/admin/?page=<?= e($report['page'] - 1) ?>#enquiries">Previous</a><?php endif; ?>
                    <?php if ($report['page'] < $report['pageCount']): ?><a href="/admin/?page=<?= e($report['page'] + 1) ?>#enquiries">Next</a><?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</section>
