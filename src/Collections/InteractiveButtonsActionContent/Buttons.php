<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\InteractiveButtonsActionContent;

use \InfobipSDK\DTOs\InteractiveReplyButtonContent;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['REPLY' => InteractiveReplyButtonContent::class])]
    protected InteractiveReplyButtonContent $type;
}
