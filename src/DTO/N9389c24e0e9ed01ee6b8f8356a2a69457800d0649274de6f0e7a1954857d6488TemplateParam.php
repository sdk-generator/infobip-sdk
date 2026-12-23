<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateParam extends DTO
{
    #[Required, Length(min: 0, max: 125)]
    public string $example;

    #[Required, Length(min: 0, max: 50)]
    public string $name;

    #[Wire('type')]
    public const string TYPE = 'TEXT';
}
