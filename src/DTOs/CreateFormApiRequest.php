<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFormApiRequestFields;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFormApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public CreateFormApiRequestFields $fields;

    public bool $isDefault;

    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
