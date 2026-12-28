<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimData\Buttons;
use \InfobipSDK\Enums\Omni\Resource1\Advanced\Post\TimeUnit;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class KakaoAlimData extends DTO
{
    #[RequestOnly]
    public Buttons $buttons;

    #[RequestOnly]
    public string $groupKey;

    #[RequestOnly]
    public string $templateCode;

    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public string $title;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit $validityPeriodTimeUnit;
}
