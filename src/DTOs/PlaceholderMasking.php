<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PlaceholderMasking extends DTO
{
    public string $delimiter;

    public string $maskChar;

    #[Required]
    public string $name;

    public string $side;

    public Strings $skipChars;

    #[Format('int32')]
    public int $visibleChars;
}
