<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class F6fe07754dbab8be58eaa18cf7a5d306bd0a320e1642529931d05084863a1fb3TemplateParam extends DTO
{
    #[Required, Length(min: 0, max: 125)]
    public string $example;

    #[Required, Length(min: 0, max: 50)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'TEXT';
}
