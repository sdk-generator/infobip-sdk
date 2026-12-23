<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NcLog extends DTO
{
    public string $bulkId;

    public string $doneAt;

    public NcError $error;

    public string $mccMnc;

    public string $messageId;

    public NcLogPrice $price;

    public string $sentAt;

    public NcStatus $status;

    public string $to;
}
