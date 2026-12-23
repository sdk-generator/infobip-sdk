<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoWebhookRequestResults;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoWebhookRequest extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public N62b589527d7474f21f086ddb07e8698e9fcfbbe16400c91718f1ab58d998c3f1MMSMoWebhookRequestResults $results;
}
