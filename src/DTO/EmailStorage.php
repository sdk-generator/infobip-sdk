<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EmailStorage extends DTO
{
    public bool $skipActive;

    public bool $skipPassive;
}
