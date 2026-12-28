# Spinocchio for PrestaShop

Adds your Spinocchio promotional wheel to your store, with attempts counted per customer account.

- Show the wheel at a place you choose, or write `[spinocchio_promo]` in a page (Design, Pages). Theme developers can use `{widget name='spinocchiopromo'}`.
- Each logged-in customer is identified by a signature computed on your server, so clearing their browser data does not give them extra attempts.
- Visitors who are not logged in see an invitation to log in, which you can rewrite. After logging in, they return to the page with the wheel.
- A code given by the wheel cannot be combined with another code. Your automatic discounts, which have no code, still apply, unless you set them not to be combined with other cart rules. Do not change the description of the cart rules created by Spinocchio: the module recognizes its codes by it.
- Pages with the wheel tell caches not to store them.

The settings and the texts your customers read are available in Arabic, Chinese (simplified and traditional), English, French, German, Hindi, Italian, Japanese, Portuguese (Brazil and Portugal), Russian, Spanish and Turkish. In another language, they appear in English.

PrestaShop 1.7.8 to 9. You need a Spinocchio account whose plan includes promotional wheels, and a campaign in the Spinocchio console.

## Installation

1. In the Spinocchio console, create a campaign, connect your store in the Integrations tab, then turn on the creation of codes for the prizes that give a discount.
2. In PrestaShop, open Modules, Module Manager, Upload a module, and choose the .zip file.
3. Click Configure, then paste the campaign ID and the signing secret from the Spinocchio console.
4. In the console, add your store's domain to the allowed domains of the campaign.
5. Choose where the wheel appears, or write the shortcode in a page.

If an error page appears instead of the wheel, the domain is not among the allowed domains, the campaign is not active, or the campaign ID is wrong.

## External service

This module relies on Spinocchio (https://www.spinocchio.com). Where you place the wheel, and only for logged-in customers, the browser loads `https://www.spinocchio.com/embed/promo.js`, which shows the wheel in a frame. When the campaign opens in a window or a drawer, the frame is loaded only once it opens, and the scripts shown to visitors who are not logged in come from your store.

Every five minutes at most, your server asks `www.spinocchio.com` how the campaign is displayed. It sends the campaign ID and the language of the page, and nothing about the visitor. With a window or a drawer, the browser remembers that it was closed, so as not to reopen by itself for seven days, and the code that was won, until the end of the visit.

Spinocchio receives the campaign ID, the language of the page, the address of your site, the customer's PrestaShop ID, the time and a signature, as well as the IP address and browser information sent with any web page. The name, the email address, the orders and the contents of the cart are never sent. The signing secret stays on your server. The privacy policy says what is kept, and for how long.

- Terms of use: https://www.spinocchio.com/terms
- Privacy policy: https://www.spinocchio.com/privacy

## For developers

- The `actionSpinocchioPromoPlayerId` hook receives `customer`, and `playerId` by reference: change `playerId` to replace the identifier that is sent. The value must stay the same for the same person. Changing it gives every customer their attempts back.
- Define `SPINOCCHIO_PROMO_URL` in `config/defines_custom.inc.php` to use another Spinocchio instance.

## Changelog

### 1.2.0

- The wheel can open in a window, or in a drawer that shows half of it. Choose the format in the Spinocchio console. To offer it everywhere, choose the placement above the footer: nothing opens during checkout.
- Your server asks Spinocchio for the format of the campaign, with the campaign ID and the language only.

### 1.1.1

- The comments in the code are in English.
- The PHP files of the module can no longer be requested directly on Apache servers.
- Sharper icon in the module list.

### 1.1.0

- The settings and the texts your customers read are translated into 10 more languages.
- The wheel follows the language of the store for Brazilian Portuguese, traditional Chinese, Canadian French and Latin American Spanish.
- After an update, PHP no longer keeps running the previous version of the module.
- The campaign and its secret are saved together. If one is wrong or missing, both previous values are kept, and the settings page says so.
- In the Hummingbird theme, the invitation to log in no longer touches the edge of the screen.

### 1.0.0

- First version.

## License

Academic Free License 3.0 (AFL-3.0): https://opensource.org/licenses/AFL-3.0
