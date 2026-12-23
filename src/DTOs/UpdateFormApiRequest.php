<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFormApiRequestFields;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFormApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public UpdateFormApiRequestFields $fields;

    public bool $isDefault;

    #[Required]
    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
