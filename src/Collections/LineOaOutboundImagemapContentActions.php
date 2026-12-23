<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{MessageImagemapAction, UriImagemapAction};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class LineOaOutboundImagemapContentActions extends TypedCollection
{
    #[Discriminator('type', ['MESSAGE' => MessageImagemapAction::class, 'URI' => UriImagemapAction::class])]
    protected MessageImagemapAction|UriImagemapAction $type;
}
