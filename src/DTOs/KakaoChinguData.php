<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoChinguDataButtons;
use \InfobipSDK\Enums\TimeUnit2;
use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class KakaoChinguData extends DTO
{
    #[RequestOnly]
    public KakaoChinguDataButtons $buttons;

    #[RequestOnly]
    public string $imageLink;

    #[RequestOnly]
    public string $imageUrl;

    #[RequestOnly]
    public bool $isPromotional;

    #[RequestOnly]
    public string $text;

    #[RequestOnly, Format('int32')]
    public int $validityPeriod;

    #[RequestOnly]
    public TimeUnit2 $validityPeriodTimeUnit;
}
