<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\InteractiveReplyButtonContent;
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class InteractiveButtonsActionContentButtons extends TypedCollection
{
    #[Discriminator('type', ['REPLY' => InteractiveReplyButtonContent::class])]
    protected InteractiveReplyButtonContent $type;
}
