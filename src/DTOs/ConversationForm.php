<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ConversationForm extends DTO
{
    public string $id;

    public string $name;
}
