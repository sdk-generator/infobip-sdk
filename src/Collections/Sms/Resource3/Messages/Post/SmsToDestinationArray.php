<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Sms\Resource3\Messages\Post;

use \InfobipSDK\DTOs\Sms\Resource3\Messages\Post\SmsToDestination;
use \TypedArray\TypedCollection;

final class SmsToDestinationArray extends TypedCollection
{
    protected SmsToDestination $type;
}
