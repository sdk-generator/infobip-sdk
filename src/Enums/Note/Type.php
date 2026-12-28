<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Note;

enum Type: string
{
    case ATTACHMENT = 'ATTACHMENT';
    case INTERNAL = 'INTERNAL';
    case JIRACOMMENT = 'JIRA_COMMENT';
}
