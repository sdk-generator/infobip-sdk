<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamMessage extends DTO
{
    #[Discriminator('type', ['BUTTON_LIST' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundButtonListContent::class, 'IMAGE' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundImageContent::class, 'TERMINATE_SESSION' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundTerminateSessionContent::class, 'TEXT' => N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundTextContent::class]), Required]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundButtonListContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundImageContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundTerminateSessionContent|N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundTextContent $content;

    #[Required, Items(min: 1)]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamMessageDestinations $destinations;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215NonMsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215Webhooks $webhooks;
}
