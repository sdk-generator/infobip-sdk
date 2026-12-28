<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Line\Resource1\Messages\Post;

use \SDKRuntime\Models\DTO;

final class BlockStyle extends DTO
{
    public string $backgroundColor;

    public bool $separator;

    public string $separatorColor;
}
