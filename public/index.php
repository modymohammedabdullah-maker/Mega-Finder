<?php
require_once __DIR__ . '/../vendor/autoload.php';

use MegaFinder\Bootstrap;
use MegaFinder\Scanner;
use MegaFinder\DownloadManager;

Bootstrap::init();

$scanner = new Scanner();
$query = $_GET['q'] ?? '';

$results = [];
if ($query) {
    $results = $scanner->search($query);
}

?><!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Mega Finder</title>
  <style>body{font-family:Arial,Helvetica,sans-serif;padding:20px}form{margin-bottom:20px}</style>
</head>
<body>
  <h1>Mega Finder</h1>
  <form method="get">
    <input name="q" placeholder="search term (e.g., 'foobar 1.2')" value="<?=htmlspecialchars($query)?>" size="60">
    <button>Search</button>
  </form>

  <?php if ($results): ?>
    <h2>Results (<?=count($results)?>)</h2>
    <ul>
      <?php foreach ($results as $r): ?>
        <li>
          <strong><?=htmlspecialchars($r['title'] ?? $r['url'])?></strong>
          <div><small>source: <?=htmlspecialchars($r['source'])?> — <?=htmlspecialchars($r['url'])?></small></div>
          <div>
            <form method="post" action="download.php" style="display:inline">
              <input type="hidden" name="url" value="<?=htmlspecialchars($r['url'])?>">
              <input type="hidden" name="title" value="<?=htmlspecialchars($r['title'] ?? '')?>">
              <button>Download</button>
            </form>
          </div>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php elseif ($query): ?>
    <p>No results.</p>
  <?php endif; ?>
</body>
</html>