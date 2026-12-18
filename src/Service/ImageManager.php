<?php

namespace App\Service;

use Symfony\Component\Filesystem\Exception\IOExceptionInterface;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\String\Slugger\SluggerInterface;

class ImageManager
{
    public function __construct(
        private string $targetDirectory,
        private SluggerInterface $slugger,
        private Filesystem $filesystem,
    ) {}

    public function upload(UploadedFile $file): string
    {
        $originalFilename = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $sluggedFilename = $this->slugger->slug($originalFilename);
        $finalFilename = $sluggedFilename . '_' . uniqid() . '_' . $file->guessExtension();

        try {
            $file->move($this->getTargetDirectory(), $finalFilename);
        } catch (FileException $e) {
            throw new \RuntimeException('Image could not be saved.');
        }

        return $finalFilename;
    }

    public function delete(?string $fileName): void
    {
        if (!isset($fileName)) {
            return;
        }

        $filePath = rtrim($this->getTargetDirectory(), '/') . '/' . basename($fileName);

        try {
            $this->filesystem->remove($filePath);
        } catch (IOExceptionInterface $e) {
            throw new \RuntimeException('Image could not be deleted.');
        }
    }

    public function getTargetDirectory(): string
    {
        return $this->targetDirectory;
    }
}
