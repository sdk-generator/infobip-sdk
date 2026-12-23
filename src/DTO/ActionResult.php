<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ActionResult extends DTO
{
    public string $data;

    public string $type;
}
