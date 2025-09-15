<?php
namespace MegaFinder;

class DownloadManager
{
    protected string $storagePath;
    protected int $maxConcurrent;

    public function __construct(string $storagePath = null, int $maxConcurrent = null)
    {
        $this->storagePath = $storagePath ?? ($_ENV['STORAGE_PATH'] ?? 'storage/downloads');
        $this->maxConcurrent = $maxConcurrent ?? (int)($_ENV['MAX_CONCURRENT_DOWNLOADS'] ?? 4);
    }

    /**
     * Save content stream to a destination file name (non-blocking wrapper).
     */
    public function saveTemporaryFilename(string $name): string
    {
        $path = rtrim($this->storagePath, '/\\') . '/' . basename($name);
        return $path;
    }

    /**
     * Perform a download using the scraper's download method (wrapper).
     */
    public function downloadWithScraper(callable $downloadCallable, string $targetFilename): bool
    {
        $destPath = $this->saveTemporaryFilename($targetFilename);
        return (bool)call_user_func($downloadCallable, $destPath);
    }
}