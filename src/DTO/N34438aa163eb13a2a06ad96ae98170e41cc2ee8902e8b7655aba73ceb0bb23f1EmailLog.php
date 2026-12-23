<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailLog extends DTO
{
    public string $applicationId;

    public string $bulkId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Content $content;

    public string $doneAt;

    public string $entityId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Error $error;

    public string $from;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Price $price;

    public string $sentAt;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1Status $status;

    public string $text;

    public string $to;
}
