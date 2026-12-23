<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FeedbackCode: string
{
    case RESREQFEEDFORMAT = 'RES_REQ_FEED_FORMAT';
    case RESREQFEEDLENGTHOOR = 'RES_REQ_FEED_LENGTH_OOR';
    case RESREQFEEDOTHER = 'RES_REQ_FEED_OTHER';
    case RESREQFEEDREQUIRED = 'RES_REQ_FEED_REQUIRED';
    case RESREQFEEDVALUEOOR = 'RES_REQ_FEED_VALUE_OOR';
}
