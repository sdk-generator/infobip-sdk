<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MessagesApi\Resource1\Messages\Post;

use \SDKRuntime\Models\DTO;

final class UrlOptions extends DTO
{
    public string $customDomain;

    public bool $removeProtocol;

    public bool $shortenUrl;

    public bool $trackClicks;

    public string $trackingUrl;
}
