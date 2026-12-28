<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ContentSource: string
{
    case CONFLUENCE = 'CONFLUENCE';
    case CSV = 'CSV';
    case SHAREPOINT = 'SHAREPOINT';
    case WEBCRAWLER = 'WEB_CRAWLER';
}
