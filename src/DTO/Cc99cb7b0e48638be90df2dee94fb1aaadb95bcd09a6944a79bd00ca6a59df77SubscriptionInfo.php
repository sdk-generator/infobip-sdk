<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77SubscriptionInfo extends DTO
{
    #[Format('int32')]
    public int $numSubscribersInvalidEntries;

    #[Format('int32')]
    public int $numSubscribersReceived;
}
