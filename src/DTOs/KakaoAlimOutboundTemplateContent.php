<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimOutboundTemplateContent\Buttons;
use \InfobipSDK\Enums\KakaoAlimOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimOutboundTemplateContent extends DTO
{
    public KakaoAlimOutboundContentType $type;

    #[Length(min: 0, max: 5)]
    public Buttons $buttons;

    public string $groupKey;

    #[Required, Length(min: 0, max: 30)]
    public string $templateCode;

    #[Required, Length(min: 0, max: 1000)]
    public string $text;

    #[Length(min: 0, max: 50)]
    public string $title;
}
