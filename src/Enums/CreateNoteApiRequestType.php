<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CreateNoteApiRequestType: string
{
    case ATTACHMENT = 'ATTACHMENT';
    case INTERNAL = 'INTERNAL';
}
