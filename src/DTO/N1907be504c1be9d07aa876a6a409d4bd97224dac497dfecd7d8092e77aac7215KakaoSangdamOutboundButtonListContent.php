<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundButtonListContentButtons;
use \InfobipSDK\Enums\N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundButtonListContent extends DTO
{
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundContentType $type;

    #[Items(min: 1, max: 5)]
    public N1907be504c1be9d07aa876a6a409d4bd97224dac497dfecd7d8092e77aac7215KakaoSangdamOutboundButtonListContentButtons $buttons;

    #[Length(min: 0, max: 1000)]
    public string $text;
}
