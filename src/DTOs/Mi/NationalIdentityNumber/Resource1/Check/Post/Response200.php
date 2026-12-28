<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Mi\NationalIdentityNumber\Resource1\Check\Post;

use \InfobipSDK\Enums\Mi\NationalIdentityNumber\Resource1\Check\Post\Response200MatchModel;
use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public Response200MatchModel $match;

    public string $token;
}
