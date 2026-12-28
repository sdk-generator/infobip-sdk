<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveInboundLivechatMessages\Post;

use \InfobipSDK\Collections\Webhooks\ReceiveInboundLivechatMessages\Post\CardContent\CardActions;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CardContent extends DTO
{
    #[Length(min: 0, max: 4)]
    public CardActions $cardActions;

    #[Required, Length(min: 1, max: 2000)]
    public string $description;

    public string $imageUrl;

    #[Length(min: 1, max: 200)]
    public string $title;
}
