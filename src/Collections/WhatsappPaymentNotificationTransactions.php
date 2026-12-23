<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\WhatsappPaymentTransactionNotification;
use \TypedArray\TypedCollection;

final class WhatsappPaymentNotificationTransactions extends TypedCollection
{
    protected WhatsappPaymentTransactionNotification $type;
}
