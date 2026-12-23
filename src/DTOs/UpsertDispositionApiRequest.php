<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpsertDispositionApiRequestFields;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UpsertDispositionApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public UpsertDispositionApiRequestFields $fields;
}
