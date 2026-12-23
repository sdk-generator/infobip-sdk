<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FormField extends DTO
{
    public string $id;

    public string $name;

    public string $value;
}
