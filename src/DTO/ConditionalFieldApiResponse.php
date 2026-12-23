<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConditionalFieldApiResponse extends DTO
{
    public FieldApiResponse $field;

    public bool $isRequired;
}
