<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PublicTerminationType;
use \SDKRuntime\Models\DTO;

final class DtmfTermination extends DTO
{
    public PublicTerminationType $type;

    public string $terminator;
}
