<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class BlockComponentStyle extends DTO
{
    #[Pattern('^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$')]
    public string $backgroundColor;

    public bool $separator;

    public string $separatorColor;
}
