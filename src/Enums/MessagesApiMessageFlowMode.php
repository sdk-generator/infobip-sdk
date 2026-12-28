<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiMessageFlowMode: string
{
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
}
