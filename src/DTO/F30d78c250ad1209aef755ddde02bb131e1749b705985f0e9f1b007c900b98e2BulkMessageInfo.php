<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2BulkMessageInfoMessages;
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2BulkMessageInfo extends DTO
{
    public string $bulkId;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2BulkMessageInfoMessages $messages;
}
