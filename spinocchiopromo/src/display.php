<?php
/**
 * How the campaign is displayed: in the page, in a window or in a drawer.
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
 * Keeps only what the script of the module can read.
 *
 * @param mixed $data Answer of Spinocchio
 *
 * @return array<string, mixed>|null Null for a wheel displayed in the page
 */
function spinocchiopromo_display($data)
{
    $mode = is_array($data) && isset($data['mode']) ? $data['mode'] : '';
    if ('NONE' === $mode) {
        return ['mode' => 'NONE'];
    }
    if (!in_array($mode, ['MODAL', 'DRAWER'], true) || !isset($data['texts']) || !is_array($data['texts'])) {
        return null;
    }
    $texts = [];
    foreach (['close', 'code', 'copied', 'copy', 'guestText', 'guestTitle', 'login', 'open', 'won'] as $name) {
        if (!isset($data['texts'][$name]) || !is_string($data['texts'][$name])) {
            return null;
        }
        $texts[$name] = strip_tags($data['texts'][$name]);
    }
    $colors = [];
    foreach (isset($data['colors']) && is_array($data['colors']) ? $data['colors'] : [] as $color) {
        if (is_string($color) && preg_match('/^#[0-9a-f]{6}$/iD', $color)) {
            $colors[] = $color;
        }
    }

    return [
        'mode' => $mode,
        'side' => isset($data['side']) && 'RIGHT' === $data['side'] ? 'RIGHT' : 'LEFT',
        'delay' => isset($data['delay']) && is_int($data['delay']) ? $data['delay'] : null,
        'colors' => $colors,
        'texts' => $texts,
    ];
}
