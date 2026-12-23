{*
 * Invitation to log in: this module counts attempts per customer account.
 *
 * @author    Atelier Demi-Lune
 * @copyright Atelier Demi-Lune
 * @license   https://opensource.org/licenses/AFL-3.0 Academic Free License 3.0 (AFL-3.0)
 *}
<p class="spinocchio-promo-guest{if $spinocchio.container} container{/if}">
  {if $spinocchio.message}{$spinocchio.message|escape:'htmlall':'UTF-8'}{else}{l s='Log in to your account to spin the wheel.' d='Modules.Spinocchiopromo.Shop'}{/if}
  <a href="{$spinocchio.login_url|escape:'htmlall':'UTF-8'}">{l s='Log in' d='Modules.Spinocchiopromo.Shop'}</a>
</p>
