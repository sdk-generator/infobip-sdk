<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundCustomInteractiveContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    #[Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?')]
    public string $appIcon;

    public string $appId;

    public string $appName;

    #[Pattern('^com\\.apple\\.messages\\.MSMessageExtensionBalloonPlugin:[A-Z0-9]{10}:[-A-Za-z0-9.]+$')]
    public string $bundleIdentifier;

    public AppleMfbOutboundCustomInteractiveContentReceivedMessage $receivedMessage;

    public AppleMfbOutboundCustomInteractiveContentReplyMessage $replyMessage;

    public string $url;

    public bool $useLiveLayout;
}
