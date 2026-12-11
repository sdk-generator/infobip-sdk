<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of tax identification number provided. Value depend on selected taxId issuing country. For US it can be only EIN.
 * Not required for sole proprietor brands.
 *
 * Used by:
 * - 2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77a.BusinessRegistrationType
 */
enum BusinessRegistrationTypeEnum: string
{
    case ABN = 'ABN';
    case ACN = 'ACN';
    case BRN = 'BRN';
    case CBN = 'CBN';
    case CIF = 'CIF';
    case CNPJ = 'CNPJ';
    case CRN = 'CRN';
    case EIN = 'EIN';
    case NEQ = 'NEQ';
    case NIF = 'NIF';
    case NZBN = 'NZBN';
    case OTHER = 'OTHER';
    case PROVINCIALNUMBER = 'PROVINCIAL_NUMBER';
    case SIREN = 'SIREN';
    case SIRET = 'SIRET';
    case UID = 'UID';
    case USTIDNR = 'UST_IDNR';
    case VAT = 'VAT';
}
