<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PaymentTransaction;
use \TypedArray\TypedCollection;

final class PaymentTransactionArray extends TypedCollection
{
    protected PaymentTransaction $type;
}
