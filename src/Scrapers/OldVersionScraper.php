<?php
namespace MegaFinder\Scrapers;

use MegaFinder\Interfaces\ScraperInterface;
use GuzzleHttp\Client;

class OldVersionScraper implements ScraperInterface
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => (int)($_ENV['HTTP_TIMEOUT'] ?? 30)]);
    }

    public function search(string $query): array
    {
        // Placeholder implementation:
        // OldVersion has search pages; implement real parsing for production.
        $url = 'https://www.oldversion.com/?s=' . urlencode($query);
        $res = $this->http->get($url);
        $html = (string)$res->getBody();

        $results = [];
        // naive regex to find <a href="/...">Name</a> - adjust for real site
        if (preg_match_all('#<a\s+href="([^"]+)"[^>]*>([^<]+)</a>#i', $html, $m)) {
            foreach ($m[1] as $i => $href) {
                if (strpos($href, '/download/') !== false) {
                    $results[] = [
                        'source' => 'oldversion',
                        'url' => (strpos($href, 'http') === 0) ? $href : 'https://www.oldversion.com' . $href,
                        'title' => trim($m[2][$i]),
                    ];
                }
            }
        }
        return $results;
    }

    public function download(string $url, string $destPath): bool
    {
        // If $url is a page with a download link, resolve it
        $res = $this->http->get($url);
        $html = (string)$res->getBody();
        // naive: find first link to .zip or .exe
        if (preg_match('#https?://[^\s"\']+\.(zip|exe|msi|tar\.gz)#i', $html, $m)) {
            $fileUrl = $m[0];
            $this->saveToFile($fileUrl, $destPath);
            return file_exists($destPath);
        }
        return false;
    }

    protected function saveToFile(string $fileUrl, string $destPath): void
    {
        $client = $this->http;
        $resp = $client->get($fileUrl, ['sink' => $destPath, 'timeout' => 0]);
    }
}