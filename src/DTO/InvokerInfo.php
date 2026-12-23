<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type5;
use \SDKRuntime\Models\DTO;

final class InvokerInfo extends DTO
{
    public string $email;

    public string $id;

    public string $name;

    public Type5 $type;
}
