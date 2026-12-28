# Spinocchio pour PrestaShop

[English version](README.md)

Ce module affiche une roue cadeau [Spinocchio](https://www.spinocchio.com/fr/promo-wheel/prestashop) dans votre boutique PrestaShop. Vos clients la lancent depuis leur compte et gagnent un code promo à usage unique, déjà créé dans vos règles panier.

> [!IMPORTANT]
> **Un abonnement Spinocchio est nécessaire : formule Gold ou Team.** Le module est gratuit, mais il ne fonctionne qu’avec le service Spinocchio, qui héberge la roue, tire les lots et remet les codes. Voir la [page Tarifs](https://www.spinocchio.com/fr/pricing).

![La roue dans une page de la boutique, sur ordinateur et sur téléphone](docs/images/wheel-fr.png)

## Ce qu’il fait

- **Quatre emplacements, ou la page de votre choix.** Page d’accueil, sous le panier, après une commande ou au-dessus du pied de page. Vous pouvez aussi écrire `[spinocchio_promo]` dans une page à vous (Apparence, Pages).
- **Des essais comptés par client.** Votre serveur signe l’identifiant du client connecté. Effacer les données de son navigateur ne donne pas d’essai en plus.
- **Une invitation pour les autres.** Un visiteur non connecté est invité à se connecter, puis revient à la même page. Vous pouvez réécrire le message.
- **Un seul code à la fois.** Un code gagné sur la roue ne se cumule pas avec un autre code, et le client sait pourquoi. Vos promotions automatiques, celles qui n’ont pas de code, continuent de s’appliquer, sauf si vous avez interdit leur cumul avec d’autres règles panier. Ne changez pas la description des règles panier créées par Spinocchio : le module y reconnaît ses codes.
- **Aucune adresse e-mail demandée** à vos clients.
- **Hors des caches de page.** Les pages qui portent la roue demandent aux caches de ne pas les garder, car chacune est signée pour un seul client.

Les réglages et les textes lus par vos clients sont disponibles en allemand, anglais, arabe, chinois (simplifié et traditionnel), espagnol, français, hindi, italien, japonais, portugais (Brésil et Portugal), russe et turc. Dans une autre langue, ils s’affichent en anglais.

| Le lot et son code | La réduction dans le panier |
| --- | --- |
| ![Le lot et le code promo après un lancer](docs/images/prize-fr.png) | ![La réduction dans le panier PrestaShop](docs/images/cart-fr.png) |

![Six roues : Black Friday, Noël, couleurs d’une marque, romance, soldes d’été et luxe](docs/images/themes-fr.png)

## Compatibilité

- PrestaShop 1.7.8, 8 et 9. Les versions plus anciennes ne sont pas prises en charge.
- HTTPS et l’URL simplifiée sont indispensables (Paramètres de la boutique, Trafic et SEO).
- En multiboutique, un code vaut dans toutes les boutiques de l’installation.
- Avec un module de cache de page, préférez une page dédiée à un emplacement présent partout.

## Installation

1. **Créez votre campagne** et ses lots dans la [console Spinocchio](https://www.spinocchio.com/fr/promo).
2. **Reliez votre boutique.** Dans PrestaShop, sous Paramètres avancés, Webservice, activez le service, ajoutez une clé, cliquez sur Générer et activez la clé. Cochez GET et POST pour `cart_rules`, et rien d’autre. GET pour `products` est facultatif : il permet de mettre l’image d’un produit sur la roue. Enregistrez la clé. Puis, dans l’onglet Intégrations de la console, choisissez PrestaShop et collez l’adresse de la boutique et la clé.
3. **Activez les codes.** Dans la campagne, pour chaque lot qui donne une réduction, activez la création des codes dans votre boutique et réglez la remise. Les premiers codes arrivent en quelques minutes.
4. **Installez le module.** Téléchargez `spinocchiopromo.zip` depuis la [dernière version](../../releases/latest). Dans PrestaShop, ouvrez Modules, Gestionnaire de modules, Installer un module.
5. **Configurez-le.** Cliquez sur Configurer, collez l’identifiant de campagne et le secret de signature affichés dans la console, puis choisissez l’emplacement.
6. **Autorisez votre domaine** dans la console, activez la campagne, puis lancez la roue une fois depuis un compte client.

Prenez le fichier joint à la version, et non les archives « Source code » : PrestaShop attend un dossier nommé `spinocchiopromo`.

![Les réglages du module](docs/images/settings-fr.png)

### Mettre à jour et désinstaller

Pour mettre à jour, installez le nouveau `spinocchiopromo.zip` de la même façon. Vos réglages sont gardés.

Désinstaller le module efface ses réglages, secret compris. Pour couper aussi la création de codes, déliez la boutique dans la console et supprimez la clé dans PrestaShop.

### Si une page d’erreur s’affiche à la place de la roue

Le domaine de la boutique ne fait pas partie des domaines autorisés de la campagne, la campagne n’est pas active, ou l’identifiant de campagne est faux.

## Ce qui est transmis à Spinocchio

**Rien pour les visiteurs non connectés.** Rien non plus tant qu’un identifiant de campagne et un secret de signature ne sont pas enregistrés. Votre administration ne contacte pas le service.

**Quand un client connecté ouvre une page qui porte la roue**, son navigateur charge un script et un cadre depuis www.spinocchio.com. Spinocchio reçoit :

- l’identifiant de campagne, la langue de la page et l’adresse de votre site ;
- le numéro de client PrestaShop, l’heure et une signature, calculée sur votre serveur ;
- l’adresse IP et les informations du navigateur, comme pour toute page web.

**Quand le client lance la roue**, Spinocchio garde :

- le lot, le code éventuellement attribué, la date et le domaine de votre boutique ;
- une empreinte irréversible du numéro de client, pour compter les essais ;
- le numéro de client chiffré, déchiffré seulement au moment de vous livrer le gain.

Ces données sont gardées tant que la campagne tourne, car elles servent à compter les essais. Une fois la campagne terminée, elles sont effacées à l’échéance de la durée de conservation que vous avez fixée, 365 jours au maximum.

Une empreinte de l’adresse IP sert à limiter les abus, pendant une heure au plus. En cas d’erreur, et pour une partie des visites, un rapport technique est envoyé à notre propre serveur ; le numéro de client n’y figure pas.

**Ce qui n’est jamais transmis :** le nom, l’adresse e-mail, les commandes et le contenu du panier. Le secret de signature reste sur votre serveur.

La clé de webservice que vous créez permet à Spinocchio de lire et d’ajouter des règles panier dans votre boutique, et de lire les produits si vous l’autorisez. Une clé qui donne aussi accès aux clients ou aux commandes est refusée.

- [Politique de confidentialité](https://www.spinocchio.com/fr/privacy)
- [Conditions d’utilisation](https://www.spinocchio.com/fr/terms)

## Pour les développeurs

- Dans un thème, `{widget name='spinocchiopromo'}` affiche la roue.
- Le hook `actionSpinocchioPromoPlayerId` reçoit `customer`, et `playerId` par référence : modifiez `playerId` pour remplacer l’identifiant transmis. Une valeur vide, ou de plus de 190 caractères, masque la roue. La valeur doit rester la même pour une même personne : la changer rend leurs essais à tous les clients.
- `SPINOCCHIO_PROMO_URL`, dans `config/defines_custom.inc.php`, vise une autre instance de Spinocchio.

## Aide et contributions

- **Un défaut du module :** [ouvrez un ticket](../../issues/new/choose). Ne collez jamais votre secret de signature ni votre clé de webservice.
- **Votre compte, votre abonnement ou la console :** [écrivez-nous](https://www.spinocchio.com/fr/contact).
- **Une faille de sécurité :** voir [SECURITY.md](SECURITY.md).

Les changements sont dans [CHANGELOG.md](CHANGELOG.md), en anglais. Les propositions de code sont bienvenues : celles que nous acceptons partent avec la version suivante.

## Licence et marques

[Academic Free License 3.0](LICENSE). Copyright Atelier Demi-Lune. La licence couvre le module, pas le service, le nom ni le logo Spinocchio.

PrestaShop est une marque déposée de PrestaShop SA. Elle n’est citée ici que pour dire avec quoi le module fonctionne. Ce module est publié par Atelier Demi-Lune, sans lien avec PrestaShop SA ni approbation de sa part.
