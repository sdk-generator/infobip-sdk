<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488TemplateUpdateRequest extends DTO
{
    #[Required, Pattern('^[\\p{L}0-9 ]*$'), Length(min: 0, max: 64)]
    public string $name;
}
