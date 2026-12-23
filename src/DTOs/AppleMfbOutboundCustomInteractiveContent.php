<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\AppleMfbOutboundCustomInteractiveContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundCustomInteractiveContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundCustomInteractiveContent extends DTO
{
    public AppleMfbOutboundCustomInteractiveContentType $type;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?')]
    public string $appIcon;

    public string $appId;

    public string $appName;

    #[Pattern('^com\\.apple\\.messages\\.MSMessageExtensionBalloonPlugin:[A-Z0-9]{10}:[-A-Za-z0-9.]+$')]
    public string $bundleIdentifier;

    public ReceivedMessage $receivedMessage;

    public ReplyMessage $replyMessage;

    public string $url;

    public bool $useLiveLayout;
}
