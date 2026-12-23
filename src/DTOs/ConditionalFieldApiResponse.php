<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConditionalFieldApiResponse extends DTO
{
    public FieldApiResponse $field;

    public bool $isRequired;
}
