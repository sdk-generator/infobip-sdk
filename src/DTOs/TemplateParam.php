<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TemplateParam extends DTO
{
    #[Required, Length(min: 0, max: 125)]
    public string $example;

    #[Required, Length(min: 0, max: 50)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'TEXT';
}
