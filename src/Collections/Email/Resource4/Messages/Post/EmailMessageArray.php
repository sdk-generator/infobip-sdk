<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Email\Resource4\Messages\Post;

use \InfobipSDK\DTOs\Email\Resource4\Messages\Post\EmailMessage;
use \TypedArray\TypedCollection;

final class EmailMessageArray extends TypedCollection
{
    protected EmailMessage $type;
}
