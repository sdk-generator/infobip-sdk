<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateRequest extends DTO
{
    public bool $blind;

    public bool $deaf;

    public bool $muted;
}
