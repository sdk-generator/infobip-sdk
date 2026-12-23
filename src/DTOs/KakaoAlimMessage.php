<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoAlimMessageDestinations;
use \SDKRuntime\Attributes\{Discriminator, Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimMessage extends DTO
{
    #[Discriminator('type', ['TEMPLATE' => KakaoAlimOutboundTemplateContent::class]), Required]
    public KakaoAlimOutboundTemplateContent $content;

    #[Required, Items(min: 1)]
    public KakaoAlimMessageDestinations $destinations;

    public MsisdnMessageFailoverOptions2 $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks5 $webhooks;
}
