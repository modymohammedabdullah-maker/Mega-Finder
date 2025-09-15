<?php
namespace MegaFinder\Scrapers;

use MegaFinder\Interfaces\ScraperInterface;
use GuzzleHttp\Client;

class UptodownScraper implements ScraperInterface
{
    protected Client $http;

    public function __construct()
    {
        $this->http = new Client(['timeout' => (int)($_ENV['HTTP_TIMEOUT'] ?? 30)]);
    }

    public function search(string $query): array
    {
        // Uptodown has structured pages and often JSON endpoints; here is a placeholder
        $url = 'https://en.uptodown.com/search?q=' . urlencode($query);
        $res = $this->http->get($url);
        $html = (string)$res->getBody();

        $results = [];
        if (preg_match_all('#<a[^>]+class="app-link"[^>]+href="([^"]+)"[^>]*>([^<]+)</a>#i', $html, $m)) {
            foreach ($m[1] as $i => $href) {
                $results[] = [
                    'source' => 'uptodown',
                    'url' => (strpos($href, 'http') === 0) ? $href : 'https://en.uptodown.com' . $href,
                    'title' => trim($m[2][$i]),
                ];
            }
        }
        return $results;
    }

    public function download(string $url, string $destPath): bool
    {
        // For Uptodown, navigate to release page and find direct download link
        $res = $this->http->get($url);
        $html = (string)$res->getBody();
        // naive pattern for direct file link
        if (preg_match('#https?://[^\s"\']+\.(apk|zip|exe|msi|tar\.gz)#i', $html, $m)) {
            $fileUrl = $m[0];
            $this->http->get($fileUrl, ['sink' => $destPath, 'timeout' => 0]);
            return file_exists($destPath);
        }
        return false;
    }
}