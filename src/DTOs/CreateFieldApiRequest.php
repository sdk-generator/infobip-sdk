<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\FieldTypeApiModel;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFieldApiRequest extends DTO
{
    public bool $isEnabled;

    public Strings $options;

    public string $regex;

    #[Required, Length(min: 0, max: 100)]
    public string $title;

    #[Required]
    public FieldTypeApiModel $type;
}
