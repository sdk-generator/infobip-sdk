<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\NationalIdentityNumber\Resource1\Check\Post;

use \InfobipSDK\Enums\MatchModel;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public MatchModel $match;

    public string $token;
}
