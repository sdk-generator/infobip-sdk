<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NetworkView extends DTO
{
    public string $mccNnc;

    public string $networkName;
}
