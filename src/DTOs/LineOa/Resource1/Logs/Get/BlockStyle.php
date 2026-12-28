<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\LineOa\Resource1\Logs\Get;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class BlockStyle extends DTO
{
    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $backgroundColor;

    public bool $separator;

    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $separatorColor;
}
