<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicPhoneNumber;
use \TypedArray\TypedCollection;

final class HiyaPhoneNumberPageResults extends TypedCollection
{
    protected PublicPhoneNumber $type;
}
