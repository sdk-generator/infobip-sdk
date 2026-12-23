<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\NoteApiResponse;
use \TypedArray\TypedCollection;

final class NoteResultPageNotes extends TypedCollection
{
    protected NoteApiResponse $type;
}
