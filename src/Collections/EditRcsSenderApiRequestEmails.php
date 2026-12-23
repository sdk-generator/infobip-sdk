<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Email4;
use \TypedArray\TypedCollection;

final class EditRcsSenderApiRequestEmails extends TypedCollection
{
    protected Email4 $type;
}
