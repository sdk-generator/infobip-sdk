<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFieldApiRequest extends DTO
{
    #[Required]
    public bool $isEnabled;

    public Strings $options;

    public string $regex;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
