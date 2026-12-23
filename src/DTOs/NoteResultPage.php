<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NoteResultPageNotes;
use \SDKRuntime\Models\DTO;

final class NoteResultPage extends DTO
{
    public NoteResultPageNotes $notes;

    public Pagination $pagination;
}
