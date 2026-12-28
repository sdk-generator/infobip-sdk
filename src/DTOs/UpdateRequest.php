<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateRequest extends DTO
{
    public bool $blind;

    public bool $deaf;

    public bool $muted;
}
