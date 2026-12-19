<?php

declare(strict_types=1);

namespace App\Service;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

final class QrCodeService
{
    public function generatePngDataUri(string $payload, int $size = 220): string
    {
        $result = $this->buildPng($payload, $size);

        return $result->getDataUri();
    }

    public function generatePngBinary(string $payload, int $size = 320): string
    {
        $result = $this->buildPng($payload, $size);

        return $result->getString();
    }

    private function buildPng(string $payload, int $size): \Endroid\QrCode\Writer\Result\ResultInterface
    {
        $builder = new Builder(
            writer: new PngWriter(),
            data: $payload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: $size,
            margin: 10,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        return $builder->build();
    }
}