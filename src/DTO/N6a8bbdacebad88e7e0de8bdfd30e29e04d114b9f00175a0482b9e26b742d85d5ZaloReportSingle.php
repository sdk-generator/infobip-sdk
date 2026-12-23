<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloReportSingle extends DTO
{
    public string $applicationId;

    #[Required]
    public string $bulkId;

    public string $callbackData;

    #[Required]
    public string $channel;

    public string $doneAt;

    public string $entityId;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ErrorReport $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    #[Required]
    public string $messageId;

    public N270617dafe939f994767f4b01223addd34979b1c67bb145186dac4c5c875ab19Price $price;

    public string $sentAt;

    public N270617dafe939f994767f4b01223addd34979b1c67bb145186dac4c5c875ab19Status $status;

    #[Required]
    public string $to;
}
