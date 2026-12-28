<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamToDestinationArray;
use \InfobipSDK\DTOs\KakaoSangdam\Resource1\Messages\Post\{NonMsisdnMessageFailoverOptions, Webhooks};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamMessage extends DTO
{
    #[Discriminator('type', ['BUTTON_LIST' => KakaoSangdamOutboundButtonListContent::class, 'IMAGE' => KakaoSangdamOutboundImageContent::class, 'TERMINATE_SESSION' => KakaoSangdamOutboundTerminateSessionContent::class, 'TEXT' => KakaoSangdamOutboundTextContent::class]), Required]
    public KakaoSangdamOutboundButtonListContent|KakaoSangdamOutboundImageContent|KakaoSangdamOutboundTerminateSessionContent|KakaoSangdamOutboundTextContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamToDestinationArray $destinations;

    public NonMsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
