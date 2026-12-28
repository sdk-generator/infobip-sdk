<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\CallsEventWebhook\Post;

use \InfobipSDK\DTOs\Webhooks\CallsEventWebhook\Post\CallRecording;
use \TypedArray\TypedCollection;

final class CallRecordingArray extends TypedCollection
{
    protected CallRecording $type;
}
