<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CreateTreeNodeRequestType: string
{
    case CATEGORY = 'CATEGORY';
    case FOLDER = 'FOLDER';
}
