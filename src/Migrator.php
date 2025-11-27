<?php

declare(strict_types=1);

namespace Xerxes\S3Move;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\Finder\SplFileInfo;

/**
 * Class Migrator.
 */
class Migrator
{
    /**
     * @var SplFileInfo
     */
    protected $file;

    /**
     * Migrator constructor.
     */
    public function __construct()
    {
        $this->setBucket();
    }

    /**
     * Run the migration for a file.
     *
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function run(?SplFileInfo $file = null, bool $skipDuplicates = true): string|false
    {
        $this->file = $file ?? $this->file;

        // Check if file already exists on S3
        if ($skipDuplicates && $this->exists()) {
            return false; // Return false to indicate file was skipped
        }

        $path = Storage::disk('s3')
            ->putFileAs($this->getFullPath(), $this->file, $this->file->getFilename());

        return $path;
    }

    /**
     * Check if the file already exists on S3.
     */
    public function exists(): bool
    {
        $s3Path = $this->getFullPath() . $this->file->getFilename();

        return Storage::disk('s3')->exists($s3Path);
    }

    /**
     * Sets the S3 bucket config.
     */
    public function setBucket(): void
    {
        config(['filesystems.disks.s3.bucket' => config('s3move.aws_bucket')]);
    }

    /**
     * Get the full S3 path for the file.
     */
    public function getFullPath(): string
    {
        return Str::of(config('s3move.aws_bucket_path'))
            ->finish('/')
            ->append($this->file->getRelativePath())
            ->finish('/')
            ->toString();
    }
}
