<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\EmailMessage;
use \TypedArray\TypedCollection;

final class EmailRequestMessages extends TypedCollection
{
    protected EmailMessage $type;
}
