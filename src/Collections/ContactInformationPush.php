<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PushApiInstance;
use \TypedArray\TypedCollection;

final class ContactInformationPush extends TypedCollection
{
    protected PushApiInstance $type;
}
