<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \InfobipSDK\DTOs\LineMessage\{MsisdnMessageFailoverOptions, Webhooks};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class LineMessage extends DTO
{
    #[Discriminator('type', ['LINE_NOTIFICATION' => LineOutboundNotificationContent::class]), Required]
    public LineOutboundNotificationContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public MsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
