<?php

declare(strict_types=1);

namespace Codemonster\Ui\Assets;

use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use SplFileInfo;

final readonly class AssetPublisher
{
    public function __construct(private AssetManifest $manifest)
    {
    }

    /** @return list<string> Published destination paths. */
    public function publish(string $targetDirectory): array
    {
        $targetDirectory = rtrim($targetDirectory, DIRECTORY_SEPARATOR);
        if ($targetDirectory === '' || in_array(basename($targetDirectory), ['.', '..'], true)) {
            throw new RuntimeException('Provide a release-specific UI asset destination.');
        }

        $artifacts = $this->manifest->artifacts();
        foreach (array_keys($artifacts) as $name) {
            $this->manifest->verify($name);
        }

        $parent = dirname($targetDirectory);
        if (!is_dir($parent) && !@mkdir($parent, 0755, true) && !is_dir($parent)) {
            throw new RuntimeException('Unable to create the UI asset parent directory.');
        }

        $paths = array_values(array_map(static fn (array $artifact): string => $targetDirectory . '/' . $artifact['path'], $artifacts));
        if (file_exists($targetDirectory) || is_link($targetDirectory)) {
            $this->verifyExistingRelease($targetDirectory);
            return $paths;
        }

        $stage = $parent . '/.ui-assets-' . bin2hex(random_bytes(12));
        if (!mkdir($stage, 0755)) {
            throw new RuntimeException('Unable to stage the UI asset release.');
        }

        try {
            foreach ($artifacts as $name => $artifact) {
                $destination = $stage . '/' . $artifact['path'];
                $directory = dirname($destination);
                if ((!is_dir($directory) && !mkdir($directory, 0755, true))
                    || !copy($this->manifest->sourcePath($name), $destination)
                    || hash_file('sha256', $destination) !== $artifact['sha256']) {
                    throw new RuntimeException("Unable to stage UI asset [{$name}].");
                }
            }

            if (!@rename($stage, $targetDirectory)) {
                $this->verifyExistingRelease($targetDirectory);
            }
        } finally {
            if (is_dir($stage)) {
                $files = new RecursiveIteratorIterator(
                    new RecursiveDirectoryIterator($stage, FilesystemIterator::SKIP_DOTS),
                    RecursiveIteratorIterator::CHILD_FIRST,
                );
                /** @var SplFileInfo $file */
                foreach ($files as $file) {
                    $file->isDir() ? rmdir($file->getPathname()) : unlink($file->getPathname());
                }
                rmdir($stage);
            }
        }

        return $paths;
    }

    private function verifyExistingRelease(string $targetDirectory): void
    {
        $root = realpath($targetDirectory);
        if ($root === false || !is_dir($root) || is_link($targetDirectory)) {
            throw new RuntimeException('UI asset destination is not an immutable release directory.');
        }

        $expected = [];
        foreach ($this->manifest->artifacts() as $artifact) {
            $path = $root . '/' . $artifact['path'];
            if (realpath($path) !== $path || !is_file($path) || hash_file('sha256', $path) !== $artifact['sha256']) {
                throw new RuntimeException('UI asset destination already contains a different release.');
            }
            $expected[$path] = true;
        }

        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
        /** @var SplFileInfo $file */
        foreach ($files as $file) {
            if ($file->isLink() || !isset($expected[$file->getPathname()])) {
                throw new RuntimeException('UI asset destination contains an unexpected entry.');
            }
        }
    }
}
