<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NoteType;
use \SDKRuntime\Models\DTO;

final class NoteApiResponse extends DTO
{
    public string $agentId;

    public string $content;

    public string $conversationId;

    public string $createdAt;

    public string $id;

    public NoteType $type;

    public string $updatedAt;
}
