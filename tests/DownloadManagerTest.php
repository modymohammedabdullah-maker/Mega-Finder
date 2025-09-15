<?php
use PHPUnit\Framework\TestCase;
use MegaFinder\DownloadManager;

final class DownloadManagerTest extends TestCase
{
    public function testSaveTemporaryFilenameCreatesPath()
    {
        $dm = new DownloadManager(sys_get_temp_dir());
        $fn = $dm->saveTemporaryFilename('testfile.bin');
        $this->assertStringContainsString('testfile.bin', $fn);
    }
}