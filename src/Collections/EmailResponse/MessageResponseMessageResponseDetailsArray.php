<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\EmailResponse;

use \InfobipSDK\DTOs\EmailResponse\MessageResponseMessageResponseDetails;
use \TypedArray\TypedCollection;

final class MessageResponseMessageResponseDetailsArray extends TypedCollection
{
    protected MessageResponseMessageResponseDetails $type;
}
