<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineOaOutboundImagemapContent;

use \InfobipSDK\DTOs\{MessageImagemapAction, UriImagemapAction};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Actions extends TypedCollection
{
    #[Discriminator('type', ['MESSAGE' => MessageImagemapAction::class, 'URI' => UriImagemapAction::class])]
    protected MessageImagemapAction|UriImagemapAction $type;
}
