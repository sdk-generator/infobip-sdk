<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\Verification;
use \TypedArray\TypedCollection;

final class VerificationResponseVerifications extends TypedCollection
{
    protected Verification $type;
}
