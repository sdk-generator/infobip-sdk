<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TemplateProperty extends DTO
{
    public bool $acceptNull;

    #[Format('int32')]
    public int $maxLength;

    #[Format('int32')]
    public int $minLength;

    public string $name;

    public bool $required;

    public string $sampleValue;

    public string $type;
}
