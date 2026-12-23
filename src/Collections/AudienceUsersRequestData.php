<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\AudienceUser;
use \TypedArray\TypedCollection;

final class AudienceUsersRequestData extends TypedCollection
{
    protected AudienceUser $type;
}
