<?php
/**
 * Signature of the identity of a customer.
 *
 * This file does not depend on PrestaShop, so that it can be tested on its own.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Signs "campaign.customer.timestamp" with the secret of the campaign.
 *
 * @param string $campaignId Campaign ID
 * @param string $playerId Customer ID in the store
 * @param int $issuedAt Unix timestamp, in seconds
 * @param string $secret Signing secret copied from the Spinocchio console
 *
 * @return string HMAC-SHA256, in hexadecimal
 */
function spinocchiopromo_sign($campaignId, $playerId, $issuedAt, $secret)
{
    return hash_hmac('sha256', $campaignId . '.' . $playerId . '.' . $issuedAt, $secret);
}
