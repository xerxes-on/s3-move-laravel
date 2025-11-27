<?php

declare(strict_types=1);

namespace Xerxes\S3Move\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Illuminate\Support\Collection fromLocalStorage()
 *
 * @see \Xerxes\S3Move\FileCollector
 */
class FileCollector extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'file-collector';
    }
}
