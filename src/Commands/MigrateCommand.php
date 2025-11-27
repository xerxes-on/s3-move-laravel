<?php

declare(strict_types=1);

namespace Xerxes\S3Move\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Finder\SplFileInfo;
use Xerxes\S3Move\Events\S3MigrationCompleted;
use Xerxes\S3Move\Exceptions\InvalidAwsCredentials;
use Xerxes\S3Move\Facades\FileCollector;
use Xerxes\S3Move\Facades\S3Migrator;

/**
 * Class MigrateCommand.
 */
class MigrateCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 's3:move
                            {--F|force : Will not prompt for user confirmation}
                            {--delete : Delete local files after successful migration}
                            {--overwrite : Overwrite existing files on S3 (default: skip duplicates)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate your local storage files to an AWS S3 bucket';

    /**
     * Execute the console command.
     *
     * @throws InvalidAwsCredentials
     */
    public function handle(): int
    {
        $this->verifyAwsCredentials();

        $files = $this->getFiles();

        if ($files->isEmpty()) {
            $this->info('No files found to migrate.');

            return self::SUCCESS;
        }

        $confirmed = $this->option('force')
            ? true
            : $this->confirm('You are about to migrate ' . $files->count() . ' files to S3. Continue?', 'yes');

        if ($confirmed) {
            $this->info('Running Migration...');
            $skipDuplicates = ! $this->option('overwrite');

            if ($skipDuplicates) {
                $this->info('Checking for existing files on S3 (duplicates will be skipped)...');
            }

            $migrated = collect();
            $skipped = collect();

            $this->withProgressBar($files, function (SplFileInfo $file) use (&$migrated, &$skipped, $skipDuplicates) {
                $result = S3Migrator::run($file, $skipDuplicates);

                if ($result === false) {
                    $skipped->push($file);
                } else {
                    $migrated->push($file);
                }

                return $file;
            });

            $this->newLine(2);
            $this->displayStatistics($files->count(), $migrated->count(), $skipped->count());

            if ($migrated->isNotEmpty()) {
                event(new S3MigrationCompleted($migrated));

                if ($this->option('delete')) {
                    $this->deleteLocalFiles($migrated);
                }
            }

            return self::SUCCESS;
        }

        $this->error('Migration cancelled');

        return self::FAILURE;
    }

    /**
     * Verify AWS credentials are configured.
     *
     * @throws InvalidAwsCredentials
     */
    protected function verifyAwsCredentials(): void
    {
        if (! config('filesystems.disks.s3.key') || ! config('filesystems.disks.s3.secret')) {
            throw new InvalidAwsCredentials;
        }
    }

    /**
     * Get files to migrate from local storage.
     */
    protected function getFiles()
    {
        return FileCollector::fromLocalStorage()->filter(function (SplFileInfo $file) {
            return in_array($file->getExtension(), config('s3move.extensions'));
        });
    }

    /**
     * Display migration statistics.
     */
    protected function displayStatistics(int $total, int $migrated, int $skipped): void
    {
        $this->info('═══════════════════════════════════════');
        $this->info('          Migration Summary            ');
        $this->info('═══════════════════════════════════════');

        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Files', $total],
                ['✓ Migrated', '<fg=green>' . $migrated . '</>'],
                ['⊘ Skipped (Already Exist)', '<fg=yellow>' . $skipped . '</>'],
            ]
        );

        if ($migrated > 0) {
            $this->info('✓ Migration completed successfully!');
        }

        if ($skipped > 0) {
            $this->warn("⊘ {$skipped} file(s) were skipped because they already exist on S3");
            $this->line('  Use --overwrite flag to replace existing files');
        }
    }

    /**
     * Delete local files after successful migration.
     */
    protected function deleteLocalFiles($files): void
    {
        $this->info('Deleting local files...');

        $deleted = 0;
        foreach ($files as $file) {
            if (file_exists($file->getPathname())) {
                unlink($file->getPathname());
                $deleted++;
            }
        }

        $this->info("✓ Deleted {$deleted} local files");
    }
}
