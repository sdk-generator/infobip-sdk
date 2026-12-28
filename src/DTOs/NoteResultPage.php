<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NoteApiResponseArray;
use \SDKRuntime\Models\DTO;

final class NoteResultPage extends DTO
{
    public NoteApiResponseArray $notes;

    public Pagination $pagination;
}
