<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\Verification;
use \TypedArray\TypedCollection;

final class VerificationResponseVerifications extends TypedCollection
{
    protected Verification $type;
}
