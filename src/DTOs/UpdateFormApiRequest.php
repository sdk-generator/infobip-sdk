<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFormFieldApiRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFormApiRequest extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public UpdateFormFieldApiRequestArray $fields;

    public bool $isDefault;

    #[Required]
    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
