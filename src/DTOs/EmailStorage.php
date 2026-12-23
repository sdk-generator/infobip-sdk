<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EmailStorage extends DTO
{
    public bool $skipActive;

    public bool $skipPassive;
}
