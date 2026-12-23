<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NoteType2: string
{
    case ATTACHMENT = 'ATTACHMENT';
    case INTERNAL = 'INTERNAL';
    case JIRACOMMENT = 'JIRA_COMMENT';
}
