<?php

declare(strict_types=1);

return [

    /**
     * Local Paths.
     *
     * These are paths on your local instance where the s3-move
     * package should look for files to migrate.
     */
    'local_paths' => [
        storage_path('app/public'),
        public_path('img'),
        public_path('images'),
    ],

    /**
     * Extensions.
     *
     * Define the file type extensions that should be migrated.
     * Any extension not in this list will be ignored.
     */
    'extensions' => [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp',
        'svg',
        'pdf',
        'mp4',
        'mov',
        'avi',
        'doc',
        'docx',
        'xls',
        'xlsx',
        'zip',
    ],

    /**
     * AWS Bucket Name.
     *
     * This is the AWS S3 bucket where the local files will be saved to.
     */
    'aws_bucket' => env('AWS_BUCKET'),

    /**
     * AWS S3 Bucket Path.
     *
     * This is the path in the S3 bucket where the assets
     * will be transferred to.
     */
    'aws_bucket_path' => env('AWS_BUCKET_PATH', '/'),
];
