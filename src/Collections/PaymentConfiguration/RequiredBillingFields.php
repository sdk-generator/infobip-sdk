<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\PaymentConfiguration;

use \InfobipSDK\Enums\ContactField;
use \TypedArray\TypedCollection;

final class RequiredBillingFields extends TypedCollection
{
    protected ContactField $type;
}
