<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\FieldConditionApiResponseFields;
use \SDKRuntime\Models\DTO;

final class FieldConditionApiResponse extends DTO
{
    public FieldConditionApiResponseFields $fields;

    public string $id;

    public string $value;
}
