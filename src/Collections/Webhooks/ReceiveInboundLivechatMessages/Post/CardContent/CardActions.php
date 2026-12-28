<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveInboundLivechatMessages\Post\CardContent;

use \InfobipSDK\DTOs\{PostbackCardAction, URLCardAction};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class CardActions extends TypedCollection
{
    #[Discriminator('type', ['POSTBACK_DATA' => PostbackCardAction::class, 'URL' => URLCardAction::class])]
    protected PostbackCardAction|URLCardAction $type;
}
