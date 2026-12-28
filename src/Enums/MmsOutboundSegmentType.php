<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MmsOutboundSegmentType: string
{
    case LINK = 'LINK';
    case SMIL = 'SMIL';
    case TEXT = 'TEXT';
    case UPLOADEDREFERENCE = 'UPLOADED_REFERENCE';
}
