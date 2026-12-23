<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\PaymentTransaction;
use \TypedArray\TypedCollection;

final class PaymentTransactions extends TypedCollection
{
    protected PaymentTransaction $type;
}
