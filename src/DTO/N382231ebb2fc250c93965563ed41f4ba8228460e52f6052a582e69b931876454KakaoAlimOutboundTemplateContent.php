<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContentButtons;
use \InfobipSDK\Enums\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContent extends DTO
{
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundContentType $type;

    #[Items(min: 0, max: 5)]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContentButtons $buttons;

    public string $groupKey;

    #[Length(min: 0, max: 30)]
    public string $templateCode;

    #[Length(min: 0, max: 1000)]
    public string $text;

    #[Length(min: 0, max: 50)]
    public string $title;
}
