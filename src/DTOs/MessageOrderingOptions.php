<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessageOrderingOptions extends DTO
{
    public bool $respectOrder;

    public bool $stopOnFailure;
}
