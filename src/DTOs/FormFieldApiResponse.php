<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FormFieldApiResponseConditions;
use \SDKRuntime\Models\DTO;

final class FormFieldApiResponse extends DTO
{
    public FormFieldApiResponseConditions $conditions;

    public FieldApiResponse $field;

    public bool $isRequired;
}
