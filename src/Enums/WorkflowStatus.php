<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum WorkflowStatus: string
{
    case DRAFT = 'DRAFT';
    case PUBLISHED = 'PUBLISHED';
}
