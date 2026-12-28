<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\CallLinkStatusWebhook\Post;

use \InfobipSDK\DTOs\Webhooks\CallLinkStatusWebhook\Post\File;
use \TypedArray\TypedCollection;

final class FileArray extends TypedCollection
{
    protected File $type;
}
