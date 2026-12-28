<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpsertDispositionFieldApiRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpsertDispositionApiRequest extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public UpsertDispositionFieldApiRequestArray $fields;
}
