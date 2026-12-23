<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\NoteResultPageNotes;
use \SDKRuntime\Models\DTO;

final class NoteResultPage extends DTO
{
    public NoteResultPageNotes $notes;

    public Pagination $pagination;
}
