<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimMessage extends DTO
{
    #[Discriminator('type', ['TEMPLATE' => N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContent::class]), Required]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimOutboundTemplateContent $content;

    #[Required, Items(min: 1)]
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454KakaoAlimMessageDestinations $destinations;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454MsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454Webhooks $webhooks;
}
