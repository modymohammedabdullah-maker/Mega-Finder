<?php
namespace MegaFinder\Scrapers;

use MegaFinder\Interfaces\ScraperInterface;
use GuzzleHttp\Client;

class InternetArchiveScraper implements ScraperInterface
{
    protected Client $http;
    protected string $base = 'https://archive.org';

    public function __construct()
    {
        $this->http = new Client(['timeout' => (int)($_ENV['HTTP_TIMEOUT'] ?? 30)]);
    }

    public function search(string $query): array
    {
        // Use Archive.org's advanced search endpoint: https://archive.org/advancedsearch.php
        $q = 'creator:"" ' . $query;
        $url = $this->base . '/advancedsearch.php?q=' . urlencode($query) . '&fl[]=identifier&rows=20&page=1&output=json';
        try {
            $res = $this->http->get($url);
            $json = json_decode((string)$res->getBody(), true);
            $results = [];
            if (!empty($json['response']['docs'])) {
                foreach ($json['response']['docs'] as $doc) {
                    if (!empty($doc['identifier'])) {
                        $id = $doc['identifier'];
                        $results[] = [
                            'source' => 'internet-archive',
                            'url' => $this->base . '/download/' . $id,
                            'title' => $id,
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
        // Archive download pages often provide direct file URLs; naive approach: try /download/<id>/<file>
        // If the URL already points to /download/<id>, try downloading first .zip/.tar.gz on the page
        $res = $this->http->get($url);
        $html = (string)$res->getBody();
        if (preg_match('#https?://[^\s"\']+\.(zip|tar\.gz|exe|iso)#i', $html, $m)) {
            $fileUrl = $m[0];
            $this->http->get($fileUrl, ['sink' => $destPath, 'timeout' => 0]);
            return file_exists($destPath);
        }
        return false;
    }
}