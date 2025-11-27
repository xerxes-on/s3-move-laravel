<?php

declare(strict_types=1);

namespace Xerxes\S3Move;

use Illuminate\Filesystem\FilesystemManager;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;

/**
 * Class FileCollector.
 */
class FileCollector
{
    /**
     * @var Collection
     */
    protected $files;

    /**
     * @var FilesystemManager
     */
    protected $fileSystem;

    /**
     * FileCollector constructor.
     */
    public function __construct(FilesystemManager $fileSystem)
    {
        $this->fileSystem = $fileSystem;
    }

    /**
     * Collect files from local storage paths.
     */
    public function fromLocalStorage(): Collection
    {
        $files = [];

        foreach (config('s3move.local_paths') as $path) {
            if (is_dir($path)) {
                foreach (File::allFiles($path) as $file) {
                    $files[] = $file;
                }
            }
        }

        return Collection::make($files);
    }
}
