<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFormFieldApiRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFormApiRequest extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public CreateFormFieldApiRequestArray $fields;

    public bool $isDefault;

    public bool $isEnabled;

    #[Required, Length(min: 0, max: 100)]
    public string $title;
}
