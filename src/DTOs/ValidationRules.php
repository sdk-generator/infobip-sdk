<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ValidationRules extends DTO
{
    public string $datePattern;

    public Strings $forbiddenSymbols;

    #[Format('int32')]
    public int $maxLength;

    public string $maxValue;

    public string $minValue;

    public string $pattern;

    public string $sample;
}
