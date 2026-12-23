<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ContactField;
use \TypedArray\TypedCollection;

final class PaymentConfigurationRequiredBillingFields extends TypedCollection
{
    protected ContactField $type;
}
