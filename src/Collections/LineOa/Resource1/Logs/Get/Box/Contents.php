<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineOa\Resource1\Logs\Get\Box;

use \InfobipSDK\DTOs\{LineButton, LineImage, Spacer};
use \InfobipSDK\DTOs\LineOa\Resource1\Logs\Get\{Box, Filler, Icon, Separator, Span, Text};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Contents extends TypedCollection
{
    #[Discriminator('type', ['BOX' => Box::class, 'BUTTON' => LineButton::class, 'FILLER' => Filler::class, 'ICON' => Icon::class, 'IMAGE' => LineImage::class, 'SEPARATOR' => Separator::class, 'SPACER' => Spacer::class, 'SPAN' => Span::class, 'TEXT' => Text::class])]
    protected Filler|Icon|LineButton|LineImage|Separator|Spacer|Span|Text|Box $type;
}
