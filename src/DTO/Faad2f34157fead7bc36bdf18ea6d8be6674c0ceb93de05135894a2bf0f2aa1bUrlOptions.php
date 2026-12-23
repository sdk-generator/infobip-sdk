<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1bUrlOptions extends DTO
{
    public string $customDomain;

    public bool $removeProtocol;

    public bool $shortenUrl;

    public bool $trackClicks;

    public string $trackingUrl;
}
