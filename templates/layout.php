<?php
// Simple template example; used by the web UI if you expand it.
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($title ?? 'Mega Finder')?></title>
</head>
<body>
  <?= $content ?? '' ?>
</body>
</html>