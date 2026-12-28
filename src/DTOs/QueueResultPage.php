<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\QueueApiModelArray;
use \SDKRuntime\Models\DTO;

final class QueueResultPage extends DTO
{
    public Pagination $pagination;

    public QueueApiModelArray $queues;
}
