<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\QuickReplyCardActionButton;
use \TypedArray\TypedCollection;

final class QuickReplyMediaCarouselCardButtons extends TypedCollection
{
    protected QuickReplyCardActionButton $type;
}
