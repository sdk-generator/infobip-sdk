<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\ContactField;
use \TypedArray\TypedCollection;

final class PaymentConfigurationRequiredShippingFields extends TypedCollection
{
    protected ContactField $type;
}
