<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class RcsMediaSizeInfo extends DTO
{
    public int $compressedSize;

    public int $totalSize;
}
