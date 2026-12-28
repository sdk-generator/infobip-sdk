<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushUnificationMessageOptions\CustomPayload;
use \InfobipSDK\DTOs\PushUnificationMessageOptions\{DeliveryTimeWindow, ValidityPeriod};
use \InfobipSDK\Enums\{
    PushOutboundContentOptionsInAppExpirationTimeUnit, PushOutboundContentOptionsInAppStyle,
    PushOutboundContentOptionsInboxMessageExpirationTimeUnit
};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class PushUnificationMessageOptions extends DTO
{
    #[Format('int32')]
    public int $badge;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public string $category;

    public bool $contentAvailable;

    public CustomPayload $customPayload;

    public DeliveryTimeWindow $deliveryTimeWindow;

    public int $inboxMessageExpirationPeriod;

    public PushOutboundContentOptionsInboxMessageExpirationTimeUnit $inboxMessageExpirationTimeUnit;

    public string $inboxTopic;

    public bool $isSilent;

    public string $mirroredPushDismissTitle;

    #[Range(min: 0)]
    public int $mirroredPushExpirationPeriod;

    public PushOutboundContentOptionsInAppExpirationTimeUnit $mirroredPushExpirationTimeUnit;

    public string $mirroredPushOpenTitle;

    public PushOutboundContentOptionsInAppStyle $mirroredPushStyle;

    public PrimaryButtonAction $onTapButtonAction;

    public Platform $platform;

    public string $sendAt;

    public bool $showMirroredPush;

    public bool $soundEnabled;

    public string $soundName;

    public ValidityPeriod $validityPeriod;

    public bool $vibrationEnabled;
}
