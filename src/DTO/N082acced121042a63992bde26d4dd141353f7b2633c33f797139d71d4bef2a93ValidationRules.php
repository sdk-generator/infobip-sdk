<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93ValidationRules extends DTO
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
