<?php
namespace MegaFinder\Interfaces;

interface ScraperInterface
{
    /**
     * Search a query and return an array of results.
     * Each result must be an associative array with at least:
     * - url: direct download page or file URL
     * - title: human friendly title (optional)
     * - source: source identifier
     *
     * @param string $query
     * @return array
     */
    public function search(string $query): array;

    /**
     * If given a result URL, try to resolve a direct file URL and download it to $destPath.
     *
     * @param string $url
     * @param string $destPath
     * @return bool success
     */
    public function download(string $url, string $destPath): bool;
}