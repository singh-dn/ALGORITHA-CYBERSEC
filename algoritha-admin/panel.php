<?php if (!($loggedIn ?? false)) { http_response_code(403); exit; } ?>
<header><div class="wrap">
  <img class="logo" src="algoritha.png" alt="Algoritha"><span class="workspace">Admin</span>
  <div class="spacer"></div>
  <span class="avatar me">AD</span><b class="user">Administrator</b>
  <button id="logout" class="icon" aria-label="Sign out" title="Sign out" data-icon="logout"></button>
</div></header>
<main class="wrap">
  <div class="heading">
    <div><h1>Enquiries</h1><p id="updated" role="status">Loading enquiries…</p></div>
    <div class="actions"><button class="icon" id="refresh" aria-label="Refresh" title="Refresh" data-icon="refresh"></button>
      <button class="primary" id="export" disabled><i data-icon="download"></i>Export CSV</button></div>
  </div>
  <section class="metrics" aria-label="Enquiry totals across all services">
    <article><div><h2><i data-icon="inbox"></i>Total enquiries</h2><strong>—</strong></div><div class="graph" title="Daily enquiries over the last 30 days"></div></article>
    <article><div><h2><i data-icon="calendar"></i>Last 7 days</h2><strong>—</strong></div><div class="graph" title="Daily enquiries over the last 7 days"></div></article>
    <article><div><h2><i data-icon="sun"></i>Today</h2><strong>—</strong></div><div class="graph" title="Hourly enquiries today in IST"></div></article>
  </section>
  <section class="panel" aria-label="Enquiry records">
    <div class="toolbar">
      <label class="search"><i data-icon="search"></i><input id="query" type="search" aria-label="Search enquiries" placeholder="Search name, email, company or message" maxlength="145" autocomplete="off"><kbd>/</kbd></label>
      <label class="filter"><i data-icon="layers"></i><select id="service" aria-label="Service"><option value="">All services</option></select><i data-icon="down"></i></label>
      <label class="filter"><i data-icon="link"></i><select id="source" aria-label="Source"><option value="">All sources</option><option>Homepage</option><option>Contact page</option><option>Service page</option><option>Other</option></select><i data-icon="down"></i></label>
      <label class="filter"><i data-icon="calendar"></i><select id="days" aria-label="Date range"><option value="">All time</option><option value="1">Today</option><option value="7">Last 7 days</option><option value="30">Last 30 days</option><option value="90">Last 90 days</option></select><i data-icon="down"></i></label>
    </div>
    <div class="matches" hidden><span></span><button class="link" id="clear">Clear filters</button></div>
    <div id="records">
      <div class="grid labels"><span>Contact</span><span>Organisation</span><span>Service</span><span>Source</span><button id="sort">Received <i data-icon="arrow"></i></button></div>
      <div id="rows"></div>
    </div>
    <div class="paging">
      <span id="count" aria-live="polite"></span>
      <label>Rows <select aria-label="Rows per page" id="size"><option>10</option><option>25</option><option>50</option></select></label>
      <nav aria-label="Enquiry pages"></nav>
    </div>
  </section>
</main>
<dialog aria-labelledby="detailTitle">
 <div class="dialogHead"><h2 id="detailTitle">Enquiry details</h2><button class="icon" id="close" data-icon="close" aria-label="Close details"></button></div>
 <div class="detail"></div>
 <div class="dialogActions"><button id="copy"><i data-icon="copy"></i><span>Copy email</span></button><a class="primary" id="reply"><i data-icon="mail"></i>Reply by email</a></div>
</dialog>
<div role="status" id="toast" hidden></div>
