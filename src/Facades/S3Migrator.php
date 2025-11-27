<?php

declare(strict_types=1);

namespace Xerxes\S3Move\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string|false run(\Symfony\Component\Finder\SplFileInfo $file = null, bool $skipDuplicates = true)
 * @method static bool exists()
 * @method static void setBucket()
 * @method static string getFullPath()
 *
 * @see \Xerxes\S3Move\Migrator
 */
class S3Migrator extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 's3-migrator';
    }
}
