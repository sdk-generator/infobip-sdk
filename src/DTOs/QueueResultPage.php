<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QueueResultPageQueues;
use \SDKRuntime\Models\DTO;

final class QueueResultPage extends DTO
{
    public Pagination $pagination;

    public QueueResultPageQueues $queues;
}
