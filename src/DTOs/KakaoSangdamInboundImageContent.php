<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UrlDetailsArray;
use \InfobipSDK\Enums\KakaoSangdamInboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundImageContent extends DTO
{
    public KakaoSangdamInboundContentType $type;

    #[Required]
    public string $sentAt;

    #[Required, Pattern(''), Length(min: 1)]
    public string $url;

    #[Required, Length(min: 1)]
    public UrlDetailsArray $urlsDetails;
}
