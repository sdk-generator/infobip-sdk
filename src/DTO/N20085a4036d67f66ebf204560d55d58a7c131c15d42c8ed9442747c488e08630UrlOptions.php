<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630UrlOptions extends DTO
{
    public string $customDomain;

    public bool $removeProtocol;

    public bool $shortenUrl;

    public bool $trackClicks;

    public string $trackingUrl;
}
