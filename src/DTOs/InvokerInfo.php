<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Type9;
use \SDKRuntime\Models\DTO;

final class InvokerInfo extends DTO
{
    public string $email;

    public string $id;

    public string $name;

    public Type9 $type;
}
