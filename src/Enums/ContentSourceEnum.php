<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * External source of the node, if imported.
 *
 * Used by:
 * - 09ef6171198229ad9a73a413d2271afa3ba31b9abbd6cd8a0cc9563fd721f1ed.ContentSource
 */
enum ContentSourceEnum: string
{
    case CONFLUENCE = 'CONFLUENCE';
    case CSV = 'CSV';
    case SHAREPOINT = 'SHAREPOINT';
    case WEBCRAWLER = 'WEB_CRAWLER';
}
