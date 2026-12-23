<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RcsMessageOrderingOptions extends DTO
{
    public bool $respectOrder;

    public bool $stopOnFailure;
}
