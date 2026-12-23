<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{Box2, Filler2, Icon2, LineButton, LineImage, Separator2, Spacer, Span2, Text2};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Box2Contents extends TypedCollection
{
    #[Discriminator('type', ['BOX' => Box2::class, 'BUTTON' => LineButton::class, 'FILLER' => Filler2::class, 'ICON' => Icon2::class, 'IMAGE' => LineImage::class, 'SEPARATOR' => Separator2::class, 'SPACER' => Spacer::class, 'SPAN' => Span2::class, 'TEXT' => Text2::class])]
    protected Filler2|Icon2|LineButton|LineImage|Separator2|Spacer|Span2|Text2|Box2 $type;
}
