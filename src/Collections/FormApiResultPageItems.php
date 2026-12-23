<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormApiResponse;
use \TypedArray\TypedCollection;

final class FormApiResultPageItems extends TypedCollection
{
    protected FormApiResponse $type;
}
