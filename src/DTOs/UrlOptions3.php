<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UrlOptions3 extends DTO
{
    public string $customDomain;

    public bool $removeProtocol;

    public bool $shortenUrl;

    public bool $trackClicks;

    public string $trackingUrl;
}
