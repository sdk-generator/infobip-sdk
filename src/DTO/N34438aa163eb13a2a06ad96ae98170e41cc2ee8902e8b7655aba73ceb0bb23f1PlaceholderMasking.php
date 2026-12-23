<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1PlaceholderMasking extends DTO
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
