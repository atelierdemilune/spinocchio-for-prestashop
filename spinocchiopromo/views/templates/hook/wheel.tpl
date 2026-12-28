{*
 * Container of the wheel, filled in by the Spinocchio script.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}
<div class="spinocchio-promo"
     data-spinocchio-promo="{$spinocchio.campaign_id|escape:'htmlall':'UTF-8'}"
     data-player-id="{$spinocchio.player_id|escape:'htmlall':'UTF-8'}"
     data-issued-at="{$spinocchio.issued_at|intval}"
     data-signature="{$spinocchio.signature|escape:'htmlall':'UTF-8'}"
     data-display="{$spinocchio.display|escape:'htmlall':'UTF-8'}"
     data-title="{l s='Promotional wheel' d='Modules.Spinocchiopromo.Shop'}"
     {if $spinocchio.locale}data-locale="{$spinocchio.locale|escape:'htmlall':'UTF-8'}"{/if}></div>
<script src="{$spinocchio.script_url|escape:'htmlall':'UTF-8'}" async></script>
