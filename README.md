# Spinocchio for PrestaShop

[Version française](README.fr.md)

This module shows a [Spinocchio](https://www.spinocchio.com/promo-wheel/prestashop) prize wheel in your PrestaShop store. Customers spin it from their account and win a single-use discount code, already created in your cart rules.

> [!IMPORTANT]
> **A Spinocchio subscription is required: Gold or Team plan.** The module is free, but it only works with the Spinocchio service, which hosts the wheel, picks the prizes and gives out the codes. See the [Pricing page](https://www.spinocchio.com/pricing).

![The wheel on a store page, on a computer and on a phone](docs/images/wheel-en.png)

## What it does

- **Four placements, or any page.** Home page, below the cart, after an order, or above the footer. You can also write `[spinocchio_promo]` in a page of your own (Design, Pages).
- **Attempts counted per customer.** Your server signs the identifier of the logged-in customer. Clearing their browser data does not give them extra attempts.
- **An invitation for everyone else.** Visitors who are not logged in are invited to log in, then return to the same page. You can rewrite the message.
- **One code at a time.** A code won on the wheel cannot be combined with another code, and the customer is told why. Your automatic promotions, the ones without a code, still apply, unless you set them not to be combined with other cart rules. Do not change the description of the cart rules created by Spinocchio: the module recognizes its codes by it.
- **No email address requested** from your customers.
- **Kept out of page caches.** Pages with the wheel tell caches not to store them, because each one is signed for a single customer.

The settings and the texts read by your customers are available in Arabic, Chinese (simplified and traditional), English, French, German, Hindi, Italian, Japanese, Portuguese (Brazil and Portugal), Russian, Spanish and Turkish. In another language, they appear in English.

| The prize and its code | The discount in the cart |
| --- | --- |
| ![The prize and the discount code after a spin](docs/images/prize-en.png) | ![The discount in the PrestaShop cart](docs/images/cart-en.png) |

![Six wheels: Black Friday, Christmas, brand colors, romance, summer sale and luxury](docs/images/themes-en.png)

## Compatibility

- PrestaShop 1.7.8, 8 and 9. Older versions are not supported.
- HTTPS and friendly URLs are required (Shop Parameters, Traffic & SEO).
- With multistore, a code works in every store of the installation.
- If you use a page cache module, prefer a dedicated page to a placement shown everywhere.

## Installation

1. **Create your campaign** and its prizes in the [Spinocchio console](https://www.spinocchio.com/promo).
2. **Connect your store.** In PrestaShop, under Advanced Parameters, Webservice, enable the service, add a key, click Generate and enable the key. Check GET and POST for `cart_rules`, and nothing else. GET for `products` is optional: it lets you put a product image on the wheel. Save the key. Then, in the Integrations tab of the console, choose PrestaShop and paste the store address and the key.
3. **Turn on the codes.** In the campaign, for each prize that gives a discount, turn on the creation of codes in your store and set the discount. The first codes arrive within a few minutes.
4. **Install the module.** Download `spinocchiopromo.zip` from the [latest release](../../releases/latest). In PrestaShop, open Modules, Module Manager, Upload a module.
5. **Configure it.** Click Configure, paste the campaign ID and the signing secret shown in the console, and choose the placement.
6. **Allow your domain** in the console, activate the campaign, then spin the wheel once from a customer account.

Use the file attached to the release, not the "Source code" archives: PrestaShop expects a folder named `spinocchiopromo`.

![The settings of the module](docs/images/settings-en.png)

### Update and uninstall

To update, upload the new `spinocchiopromo.zip` the same way. Your settings are kept.

Uninstalling erases the settings of the module, including the secret. To stop the creation of codes as well, disconnect the store in the console and delete the key in PrestaShop.

### If an error page appears instead of the wheel

The domain of the store is not among the allowed domains of the campaign, the campaign is not active, or the campaign ID is wrong.

## What is sent to Spinocchio

**Nothing for visitors who are not logged in.** Nothing is sent either until a campaign ID and a signing secret are saved. Your administration pages do not contact the service.

**When a logged-in customer opens a page with the wheel**, their browser loads a script and a frame from www.spinocchio.com. Spinocchio receives:

- the campaign ID, the language of the page and the address of your site;
- the PrestaShop ID of the customer, the time and a signature, computed on your server;
- the IP address and the browser information, as with any web page.

**When the customer spins**, Spinocchio keeps:

- the prize, the code given if any, the date and the domain of your store;
- an irreversible fingerprint of the customer ID, to count attempts;
- the customer ID in encrypted form, decrypted only when the prize is delivered to you.

These records are kept as long as the campaign is running, since attempts are counted from them. Once it has ended, they are deleted when the retention period you set is over, 365 days at most.

A fingerprint of the IP address is used to limit abuse, for one hour at most. When an error occurs, and for a portion of visits, a technical report is sent to our own server; the customer ID is not in it.

**What is never sent:** the name, the email address, the orders and the contents of the cart. The signing secret stays on your server.

The webservice key you create lets Spinocchio read and add cart rules in your store, and read products if you allow it. A key that also gives access to customers or orders is rejected.

- [Privacy policy](https://www.spinocchio.com/privacy)
- [Terms of use](https://www.spinocchio.com/terms)

## For developers

- In a theme, `{widget name='spinocchiopromo'}` shows the wheel.
- The `actionSpinocchioPromoPlayerId` hook receives `customer`, and `playerId` by reference: change `playerId` to replace the identifier that is sent. An empty value, or one longer than 190 characters, hides the wheel. The value must stay the same for a given person: changing it gives every customer their attempts back.
- `SPINOCCHIO_PROMO_URL`, in `config/defines_custom.inc.php`, points to another Spinocchio instance.

## Help and contributions

- **A bug in the module:** [open an issue](../../issues/new/choose). Never paste your signing secret or your webservice key.
- **Your account, your subscription or the console:** [contact us](https://www.spinocchio.com/contact).
- **A security issue:** see [SECURITY.md](SECURITY.md).

Changes are listed in [CHANGELOG.md](CHANGELOG.md). Pull requests are welcome: accepted changes ship with the next release.

## License and trademarks

[Academic Free License 3.0](LICENSE). Copyright Atelier Demi-Lune. The license covers the module, not the Spinocchio service, name or logo.

PrestaShop is a registered trademark of PrestaShop SA. It is mentioned here only to say what the module works with. This module is published by Atelier Demi-Lune and is neither affiliated with nor endorsed by PrestaShop SA.
