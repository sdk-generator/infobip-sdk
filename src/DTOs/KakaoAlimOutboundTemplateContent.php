<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimOutboundTemplateContentButtons;
use \InfobipSDK\Enums\KakaoAlimOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class KakaoAlimOutboundTemplateContent extends DTO
{
    public KakaoAlimOutboundContentType $type;

    #[Items(min: 0, max: 5)]
    public KakaoAlimOutboundTemplateContentButtons $buttons;

    public string $groupKey;

    #[Length(min: 0, max: 30)]
    public string $templateCode;

    #[Length(min: 0, max: 1000)]
    public string $text;

    #[Length(min: 0, max: 50)]
    public string $title;
}
