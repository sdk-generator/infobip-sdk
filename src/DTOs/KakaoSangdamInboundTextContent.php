<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\KakaoSangdamInboundContentType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class KakaoSangdamInboundTextContent extends DTO
{
    public KakaoSangdamInboundContentType $type;

    #[Pattern('')]
    public string $attachmentUrl;

    public string $extra;

    #[Required]
    public string $sentAt;

    #[Required, Length(min: 0, max: 4000)]
    public string $text;
}
