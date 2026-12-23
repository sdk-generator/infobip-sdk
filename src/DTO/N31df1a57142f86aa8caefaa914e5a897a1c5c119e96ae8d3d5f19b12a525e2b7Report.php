<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, RequestOnly};
use \SDKRuntime\Models\DTO;

final class N31df1a57142f86aa8caefaa914e5a897a1c5c119e96ae8d3d5f19b12a525e2b7Report extends DTO
{
    #[RequestOnly]
    public string $bulkId;

    #[RequestOnly]
    public N0b5f1ca361e90fa0a3f8b907dc53fa34f06ccd85fde4d07f80394e60f5f23c99DlrContact $contact;

    #[RequestOnly]
    public string $doneAt;

    #[RequestOnly]
    public N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Error $error;

    #[RequestOnly, Format('int32')]
    public int $messageCount;

    #[RequestOnly]
    public string $messageId;

    #[RequestOnly]
    public N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Price $price;

    #[RequestOnly]
    public string $sentAt;

    #[RequestOnly]
    public N3307df001c42dd833d79f33c79b6946b4d01c30ce33030254141df9a2298b3c8Status $status;

    #[RequestOnly]
    public string $to;
}
