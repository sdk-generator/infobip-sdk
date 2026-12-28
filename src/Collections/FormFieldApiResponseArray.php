<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FormFieldApiResponse;
use \TypedArray\TypedCollection;

final class FormFieldApiResponseArray extends TypedCollection
{
    protected FormFieldApiResponse $type;
}
