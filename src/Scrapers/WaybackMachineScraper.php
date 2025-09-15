<?php
namespace MegaFinder\Scrapers;

use MegaFinder\Interfaces\ScraperInterface;
use GuzzleHttp\Client;

class WaybackMachineScraper implements ScraperInterface
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => (int)($_ENV['HTTP_TIMEOUT'] ?? 30)]);
    }

    public function search(string $query): array
    {
        // Wayback doesn't provide full-text search of file contents; you can search snapshots by URL
        // For placeholder, we'll attempt to search for snapshots of domains or file names
        $encoded = urlencode($query);
        $url = "http://web.archive.org/cdx/search/cdx?url=*{$encoded}*&output=json&filter=statuscode:200&limit=50";
        try {
            $res = $this->http->get($url);
            $json = json_decode((string)$res->getBody(), true);
            $results = [];
            if (is_array($json) && count($json) > 1) {
                foreach (array_slice($json, 1, 20) as $row) {
                    // row format: [original, timestamp, ...] - adapt as needed
                    $original = $row[2] ?? $row[0] ?? null;
                    if ($original) {
                        $results[] = [
                            'source' => 'wayback',
                            'url' => 'http://web.archive.org/web/' . ($row[1] ?? '') . '/' . $original,
                            'title' => $original,
                        ];
                    }
                }
            }
            return $results;
        } catch (\Throwable $e) {
            return [];
        }
    }

    public function download(string $url, string $destPath): bool
    {
        // Wayback archive pages often directly serve the captured file if it's a binary snapshot.
        try {
            $this->http->get($url, ['sink' => $destPath, 'timeout' => 0]);
            return file_exists($destPath);
        } catch (\Throwable $e) {
            return false;
        }
    }
}