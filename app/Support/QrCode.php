<?php

namespace App\Support;

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\SvgWriter;

final class QrCode
{
    public static function svg(string $data, int $size = 300): string
    {
        return (new Builder(writer: new SvgWriter, data: $data, size: $size))->build()->getString();
    }
}
