<?php
/**
 * Campaign and secret entered in the settings.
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
 * Decides what is saved. Once both are set, the campaign and the secret change together,
 * or not at all. Before that, a valid campaign can be saved without its secret.
 *
 * A secret left empty stands for the saved one, which the page never shows. It is only
 * valid for its own campaign. An empty campaign stops the wheel and erases both.
 *
 * @param string $savedCampaign Saved campaign
 * @param string $savedSecret Saved secret
 * @param string $campaign Campaign entered
 * @param string $secret Secret entered
 *
 * @return array{campaign: string, secret: string, error: string} The error is empty,
 *                                                                "campaign", "secret" or "missing"
 */
function spinocchiopromo_credentials($savedCampaign, $savedSecret, $campaign, $secret)
{
    $saved = ['campaign' => $savedCampaign, 'secret' => $savedSecret];
    if (!preg_match('/^[A-Za-z0-9_-]{0,80}$/D', $campaign)) {
        return $saved + ['error' => 'campaign'];
    }
    if ('' !== $secret && !preg_match('/^[0-9a-f]{64}$/D', $secret)) {
        // Nothing is set up yet: the campaign cannot be paired with the wrong secret.
        return ('' === $savedSecret ? ['campaign' => $campaign, 'secret' => ''] : $saved) + ['error' => 'secret'];
    }
    if ('' === $secret && '' !== $campaign && $campaign !== $savedCampaign && '' !== $savedSecret) {
        return $saved + ['error' => 'missing'];
    }
    if ('' === $secret && '' !== $campaign) {
        $secret = $savedSecret;
    }

    return ['campaign' => $campaign, 'secret' => $secret, 'error' => ''];
}
