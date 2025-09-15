<?php
namespace MegaFinder;

use MegaFinder\Scrapers\OldVersionScraper;
use MegaFinder\Scrapers\UptodownScraper;
use MegaFinder\Scrapers\InternetArchiveScraper;
use MegaFinder\Scrapers\WaybackMachineScraper;

/**
 * Aggregates multiple scrapers and provides a unified search.
 */
class Scanner
{
    /** @var array<\MegaFinder\Interfaces\ScraperInterface> */
    protected array $scrapers = [];

    public function __construct()
    {
        // instantiate scrapers
        $this->scrapers[] = new OldVersionScraper();
        $this->scrapers[] = new UptodownScraper();
        $this->scrapers[] = new InternetArchiveScraper();
        $this->scrapers[] = new WaybackMachineScraper();
    }

    /**
     * Search all scrapers and return merged results.
     *
     * @param string $query
     * @return array
     */
    public function search(string $query): array
    {
        $out = [];
        foreach ($this->scrapers as $s) {
            try {
                $res = $s->search($query);
                foreach ($res as $r) {
                    // normalize
                    $out[] = array_merge([
                        'source' => $r['source'] ?? 'unknown',
                        'url' => $r['url'] ?? '',
                        'title' => $r['title'] ?? '',
                    ], $r);
                }
            } catch (\Throwable $e) {
                // swallow individual scraper errors
            }
        }
        // simple dedupe by URL
        $seen = [];
        $final = [];
        foreach ($out as $r) {
            if (empty($r['url'])) continue;
            if (isset($seen[$r['url']])) continue;
            $seen[$r['url']] = true;
            $final[] = $r;
        }
        return $final;
    }
}