<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicWhatsAppListSection;
use \TypedArray\TypedCollection;

final class WhatsAppListMessageContentSections extends TypedCollection
{
    protected PublicWhatsAppListSection $type;
}
