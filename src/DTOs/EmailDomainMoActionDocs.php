<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\MoActionType;
use \SDKRuntime\Models\DTO;

final class EmailDomainMoActionDocs extends DTO
{
    public MoActionType $type;
}
