<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N4033c81feb806caaa02f9cef553f79f0137a7aaa85d200d9d5e6449874c43c3dNcLog extends DTO
{
    public string $bulkId;

    public string $doneAt;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcError $error;

    public string $mccMnc;

    public string $messageId;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcLogPrice $price;

    public string $sentAt;

    public N20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630NcStatus $status;

    public string $to;
}
