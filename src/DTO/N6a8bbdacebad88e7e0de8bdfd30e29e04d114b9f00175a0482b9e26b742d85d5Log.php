<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Log extends DTO
{
    public string $bulkId;

    public string $doneAt;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Error $error;

    public string $from;

    public string $mccMnc;

    public string $messageId;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Price $price;

    public string $sentAt;

    #[Format('int32')]
    public int $smsCount;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5Status $status;

    public string $text;

    public string $to;
}
