<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpsertDispositionFieldApiRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $fieldId;

    #[Required, Length(min: 0, max: 5000)]
    public string $value;
}
