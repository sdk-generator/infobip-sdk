<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicWhatsAppListItem;
use \TypedArray\TypedCollection;

final class PublicWhatsAppListSectionItems extends TypedCollection
{
    protected PublicWhatsAppListItem $type;
}
