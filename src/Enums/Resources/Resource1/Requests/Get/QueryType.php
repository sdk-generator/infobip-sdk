<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Resources\Resource1\Requests\Get;

enum QueryType: string
{
    case ALPHANUMERICREGISTRATION = 'ALPHANUMERIC_REGISTRATION';
    case NUMBERPURCHASE = 'NUMBER_PURCHASE';
    case RCSSENDERLAUNCH = 'RCS_SENDER_LAUNCH';
}
