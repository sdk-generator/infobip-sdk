<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5TemplateProperty extends DTO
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
