<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiMessageApplePayPaymentConfiguration;

use \InfobipSDK\Enums\MessagesApiMessageApplePayPaymentConfigurationNetwork;
use \TypedArray\TypedCollection;

final class SupportedNetworks extends TypedCollection
{
    protected MessagesApiMessageApplePayPaymentConfigurationNetwork $type;
}
