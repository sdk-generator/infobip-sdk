<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.MmsOutboundSegmentType
 * - faad2f34157fead7bc36bdf18ea6d8be6674c0ceb93de05135894a2bf0f2aa1b.MmsOutboundSegmentType
 */
enum MmsOutboundSegmentTypeEnum: string
{
    case LINK = 'LINK';
    case SMIL = 'SMIL';
    case TEXT = 'TEXT';
    case UPLOADEDREFERENCE = 'UPLOADED_REFERENCE';
}
