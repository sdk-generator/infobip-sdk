<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CallType: string
{
    case PHONECALL = 'PHONE_CALL';
    case ROOMCALL = 'ROOM_CALL';
    case VIBERCALL = 'VIBER_CALL';
    case WEBRTCCALL = 'WEBRTC_CALL';
    case WHATSAPPCALL = 'WHATSAPP_CALL';
}
