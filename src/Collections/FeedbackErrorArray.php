<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\FeedbackError;
use \TypedArray\TypedCollection;

final class FeedbackErrorArray extends TypedCollection
{
    protected FeedbackError $type;
}
