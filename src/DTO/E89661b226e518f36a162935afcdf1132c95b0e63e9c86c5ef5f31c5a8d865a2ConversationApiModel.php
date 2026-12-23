<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority, Status8};
use \SDKRuntime\Attributes\{Length, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationApiModel extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $agentId;

    #[ResponseOnly]
    public string $closedAt;

    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2ConversationPriority $priority;

    #[Length(min: 0, max: 255)]
    public string $queueId;

    public Status8 $status;

    #[Length(min: 0, max: 4000)]
    public string $summary;

    #[Length(min: 0, max: 1000)]
    public string $topic;

    #[ResponseOnly]
    public string $updatedAt;
}
