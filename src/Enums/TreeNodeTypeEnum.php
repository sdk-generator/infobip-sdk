<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the tree node.
 *
 * Used by:
 * - 09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1ed.TreeNodeType
 */
enum TreeNodeTypeEnum: string
{
    case ARTICLE = 'ARTICLE';
    case CATEGORY = 'CATEGORY';
    case FOLDER = 'FOLDER';
}
