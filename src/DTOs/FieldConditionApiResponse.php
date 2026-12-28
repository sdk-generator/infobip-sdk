<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ConditionalFieldApiResponseArray;
use \SDKRuntime\Models\DTO;

final class FieldConditionApiResponse extends DTO
{
    public ConditionalFieldApiResponseArray $fields;

    public string $id;

    public string $value;
}
