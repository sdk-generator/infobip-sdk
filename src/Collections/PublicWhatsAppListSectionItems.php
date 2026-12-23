<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PublicWhatsAppListItem;
use \TypedArray\TypedCollection;

final class PublicWhatsAppListSectionItems extends TypedCollection
{
    protected PublicWhatsAppListItem $type;
}
