<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageOptionsCustomPayload;
use \InfobipSDK\Enums\{
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppExpirationTimeUnit,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundContentOptionsInboxM6dcfd9adfd2332d6
};
use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageOptions extends DTO
{
    #[Format('int32')]
    public int $badge;

    #[Length(min: 0, max: 255)]
    public string $campaignReferenceId;

    public string $category;

    public bool $contentAvailable;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushUnificationMessageOptionsCustomPayload $customPayload;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742DeliveryTimeWindow $deliveryTimeWindow;

    public int $inboxMessageExpirationPeriod;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushOutboundContentOptionsInboxM6dcfd9adfd2332d6 $inboxMessageExpirationTimeUnit;

    public string $inboxTopic;

    public bool $isSilent;

    public string $mirroredPushDismissTitle;

    #[Range(min: 0)]
    public int $mirroredPushExpirationPeriod;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppExpirationTimeUnit $mirroredPushExpirationTimeUnit;

    public string $mirroredPushOpenTitle;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742InAppStyle $mirroredPushStyle;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PrimaryButtonAction $onTapButtonAction;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742Platform $platform;

    public string $sendAt;

    public bool $showMirroredPush;

    public bool $soundEnabled;

    public string $soundName;

    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742ValidityPeriod $validityPeriod;

    public bool $vibrationEnabled;
}
