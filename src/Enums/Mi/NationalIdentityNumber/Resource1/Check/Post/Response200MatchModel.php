<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Mi\NationalIdentityNumber\Resource1\Check\Post;

enum Response200MatchModel: string
{
    case MATCHED = 'MATCHED';
    case NOTMATCHED = 'NOT_MATCHED';
}
