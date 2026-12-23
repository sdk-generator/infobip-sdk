<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MessageOrderingOptions extends DTO
{
    public bool $respectOrder;

    public bool $stopOnFailure;
}
