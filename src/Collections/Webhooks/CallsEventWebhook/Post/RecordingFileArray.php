<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\CallsEventWebhook\Post;

use \InfobipSDK\DTOs\Webhooks\CallsEventWebhook\Post\RecordingFile;
use \TypedArray\TypedCollection;

final class RecordingFileArray extends TypedCollection
{
    protected RecordingFile $type;
}
