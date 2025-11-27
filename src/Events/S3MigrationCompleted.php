<?php

declare(strict_types=1);

namespace Xerxes\S3Move\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Class S3MigrationCompleted.
 */
class S3MigrationCompleted
{
    use Dispatchable, SerializesModels;

    /**
     * @var Collection
     */
    public $migratedFiles;

    /**
     * Create a new event instance.
     */
    public function __construct(Collection $migratedFiles)
    {
        $this->migratedFiles = $migratedFiles;
    }
}
