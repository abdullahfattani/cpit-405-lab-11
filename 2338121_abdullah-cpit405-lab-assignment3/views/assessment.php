<?php
// Student: Abdullah Alfattani | Student ID: 2338121
 require __DIR__ . '/header.php'; ?>
<h1>Ajax assessment</h1><p>A PHP associative array is converted to JSON, requested with XMLHttpRequest, and printed to the browser console.</p><section class="panel"><table><thead><tr><th>Name</th><th>Total</th></tr></thead><tbody><tr><td>Mohammad</td><td>4</td></tr><tr><td>Fahad</td><td>3.5</td></tr></tbody></table><button id="load-totals">Request JSON &amp; log to console</button><p id="totals-status" role="status"></p><pre id="totals-output"></pre></section><script src="../js/assessment.js"></script>
<?php require __DIR__ . '/footer.php'; ?>
