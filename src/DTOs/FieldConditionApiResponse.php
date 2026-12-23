<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FieldConditionApiResponseFields;
use \SDKRuntime\Models\DTO;

final class FieldConditionApiResponse extends DTO
{
    public FieldConditionApiResponseFields $fields;

    public string $id;

    public string $value;
}
