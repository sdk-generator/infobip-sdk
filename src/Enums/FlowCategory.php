<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FlowCategory: string
{
    case APPOINTMENTBOOKING = 'APPOINTMENT_BOOKING';
    case CONTACTUS = 'CONTACT_US';
    case CUSTOMERSUPPORT = 'CUSTOMER_SUPPORT';
    case LEADGENERATION = 'LEAD_GENERATION';
    case OTHER = 'OTHER';
    case SHOPPING = 'SHOPPING';
    case SIGNIN = 'SIGN_IN';
    case SIGNUP = 'SIGN_UP';
    case SURVEY = 'SURVEY';
    case UNKNOWN = 'UNKNOWN';
}
