<?php
require_once __DIR__ . '/../vendor/autoload.php';

use MegaFinder\Bootstrap;
use MegaFinder\Scanner;
use MegaFinder\DownloadManager;

Bootstrap::init();

// Example automated run: searches for a list of queries and downloads first result
$queries = [
    $argv[1] ?? 'example-software 1.0',
];
$scanner = new Scanner();
$dm = new DownloadManager();

foreach ($queries as $q) {
    $results = $scanner->search($q);
    if (!empty($results)) {
        $first = $results[0];
        $source = $first['source'] ?? 'unknown';
        $url = $first['url'] ?? '';
        $title = $first['title'] ?? basename(parse_url($url, PHP_URL_PATH) ?: 'download.bin');
        // pick scraper by source to call its download directly:
        $scrapperMap = [
            'oldversion' => \MegaFinder\Scrapers\OldVersionScraper::class,
            'uptodown' => \MegaFinder\Scrapers\UptodownScraper::class,
            'internet-archive' => \MegaFinder\Scrapers\InternetArchiveScraper::class,
            'wayback' => \MegaFinder\Scrapers\WaybackMachineScraper::class,
        ];
        $scraperObj = null;
        if (isset($scrapperMap[$source])) {
            $cl = $scrapperMap[$source];
            $scraperObj = new $cl();
        } else {
            // fallback to internet archive scraper
            $scraperObj = new \MegaFinder\Scrapers\InternetArchiveScraper();
        }

        $destFilename = preg_replace('/[^A-Za-z0-9._-]/', '_', $title);
        $ok = $dm->downloadWithScraper(function ($dest) use ($scraperObj, $url) {
            return $scraperObj->download($url, $dest);
        }, $destFilename);

        echo ($ok ? "Downloaded: {$destFilename}\n" : "Failed: {$url}\n");
    } else {
        echo "No results for {$q}\n";
    }
}