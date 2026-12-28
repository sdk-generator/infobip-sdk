<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\KakaoSangdamMessageDestinationArray;
use \InfobipSDK\DTOs\KakaoAlimMessage\{MsisdnMessageFailoverOptions, Webhooks};
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoAlimMessage extends DTO
{
    #[Discriminator('type', ['TEMPLATE' => KakaoAlimOutboundTemplateContent::class]), Required]
    public KakaoAlimOutboundTemplateContent $content;

    #[Required, Length(min: 1)]
    public KakaoSangdamMessageDestinationArray $destinations;

    public MsisdnMessageFailoverOptions $options;

    #[Required, Length(min: 1)]
    public string $sender;

    public Webhooks $webhooks;
}
