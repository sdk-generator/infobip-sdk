<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Camara\KycMatch\V03\MatchModel\Post;

use \SDKRuntime\Models\DTO;

final class ServiceException extends DTO
{
    public string $messageId;

    public string $text;
}
