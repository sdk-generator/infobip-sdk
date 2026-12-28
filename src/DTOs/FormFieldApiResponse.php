<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FieldConditionApiResponseArray;
use \SDKRuntime\Models\DTO;

final class FormFieldApiResponse extends DTO
{
    public FieldConditionApiResponseArray $conditions;

    public FieldApiResponse $field;

    public bool $isRequired;
}
