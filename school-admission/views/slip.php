<h2>Admission Slip</h2>
<table>
<?php foreach ($row as $field => $value): ?>
  <tr><th><?= e(ucfirst($field)) ?></th><td><?= e($value) ?></td></tr>
<?php endforeach; ?>
</table>
<button onclick="window.print()">Print / Save as PDF</button>
