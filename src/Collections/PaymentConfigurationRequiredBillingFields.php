<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\MessagesApiMessageApplePayPaymentConfigurationContactField;
use \TypedArray\TypedCollection;

final class PaymentConfigurationRequiredBillingFields extends TypedCollection
{
    protected MessagesApiMessageApplePayPaymentConfigurationContactField $type;
}
