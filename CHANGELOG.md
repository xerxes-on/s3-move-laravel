# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2025-01-XX

### Added
- Initial release
- Laravel 10, 11, and 12 support
- PHP 8.1+ support
- Smart duplicate detection - automatically skips files that already exist on S3
- `--overwrite` flag to replace existing files on S3
- `--delete` flag to remove local files after successful migration
- `--force` flag to skip confirmation prompt
- Progress bar for migration tracking
- Detailed migration statistics (migrated, skipped, total)
- `S3MigrationCompleted` event fired after migration
- Configurable file extensions filter
- Configurable local paths to scan
- Support for S3-compatible storage (DigitalOcean Spaces, MinIO, etc.)

