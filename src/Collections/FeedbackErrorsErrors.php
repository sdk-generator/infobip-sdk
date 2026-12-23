<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FeedbackError;
use \TypedArray\TypedCollection;

final class FeedbackErrorsErrors extends TypedCollection
{
    protected FeedbackError $type;
}
