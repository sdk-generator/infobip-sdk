<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineNotificationContainer\Box;

use \InfobipSDK\DTOs\Button;
use \InfobipSDK\DTOs\LineNotificationContainer\{Box, Filler, Icon, Image, Separator, Span, Text};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Contents extends TypedCollection
{
    #[Discriminator('type', ['BOX' => Box::class, 'BUTTON' => Button::class, 'FILLER' => Filler::class, 'ICON' => Icon::class, 'IMAGE' => Image::class, 'SEPARATOR' => Separator::class, 'SPAN' => Span::class, 'TEXT' => Text::class])]
    protected Button|Filler|Icon|Separator|Span|Text|Box|Image $type;
}
