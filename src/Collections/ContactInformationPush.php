<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PushApiInstance;
use \TypedArray\TypedCollection;

final class ContactInformationPush extends TypedCollection
{
    protected PushApiInstance $type;
}
