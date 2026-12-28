<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ImageType;
use \SDKRuntime\Models\DTO;

final class ImageResponse extends DTO
{
    public string $id;

    public string $name;

    public int $size;

    public ImageType $type;
}
