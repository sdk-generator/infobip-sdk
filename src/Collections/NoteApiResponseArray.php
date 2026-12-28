<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NoteApiResponse;
use \TypedArray\TypedCollection;

final class NoteApiResponseArray extends TypedCollection
{
    protected NoteApiResponse $type;
}
