<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamInboundImageContentUrlsDetails;
use \InfobipSDK\Enums\KakaoSangdamInboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundImageContent extends DTO
{
    public KakaoSangdamInboundContentType $type;

    public string $sentAt;

    #[Pattern(''), Length(min: 1)]
    public string $url;

    #[Items(min: 1)]
    public KakaoSangdamInboundImageContentUrlsDetails $urlsDetails;
}
