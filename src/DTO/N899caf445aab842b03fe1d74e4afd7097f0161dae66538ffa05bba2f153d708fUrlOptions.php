<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fUrlOptions extends DTO
{
    public string $customDomain;

    public bool $removeProtocol;

    public bool $shortenUrl;

    public bool $trackClicks;

    public string $trackingUrl;
}
