<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TextRequirementValidation extends DTO
{
    #[Format('int32')]
    public int $maxLength;

    #[Format('int32')]
    public int $minLength;

    public string $pattern;
}
