<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TreeNodeType: string
{
    case ARTICLE = 'ARTICLE';
    case CATEGORY = 'CATEGORY';
    case FOLDER = 'FOLDER';
}
