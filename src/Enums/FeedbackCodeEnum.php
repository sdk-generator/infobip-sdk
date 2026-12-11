<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Code of the feedback.
 *
 * Used by:
 * - c8df889022018062dfcb44e930a391e7e1c8e669bd11a10a717da508b9ae3dcf.FeedbackCode
 */
enum FeedbackCodeEnum: string
{
    case RESREQFEEDFORMAT = 'RES_REQ_FEED_FORMAT';
    case RESREQFEEDLENGTHOOR = 'RES_REQ_FEED_LENGTH_OOR';
    case RESREQFEEDOTHER = 'RES_REQ_FEED_OTHER';
    case RESREQFEEDREQUIRED = 'RES_REQ_FEED_REQUIRED';
    case RESREQFEEDVALUEOOR = 'RES_REQ_FEED_VALUE_OOR';
}
