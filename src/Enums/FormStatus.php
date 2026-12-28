<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FormStatus: string
{
    case ACTIVE = 'ACTIVE';
    case DISABLED = 'DISABLED';
    case DRAFT = 'DRAFT';
}
