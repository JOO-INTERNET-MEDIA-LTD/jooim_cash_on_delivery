# Paiement à la livraison

Proposez du paiement à la livraison avec des frais configurables et des limites de commande par transporteur, zone de livraison et devise.

[English](README.md) · [Slovenčina](README.sk.md) · [Čeština](README.cs.md) · [Deutsch](README.de.md) · [Français](README.fr.md) · [Polski](README.pl.md) · [Español](README.es.md)

[Italiano](README.it.md) · [Português](README.pt.md) · [Nederlands](README.nl.md) · [Dansk](README.da.md) · [Svenska](README.sv.md) · [Norsk bokmål](README.nb.md) · [Suomi](README.fi.md)

[Українська](README.uk.md) · [Български](README.bg.md) · [Hrvatski](README.hr.md) · [Slovenščina](README.sl.md) · [Magyar](README.hu.md) · [Română](README.ro.md) · [Ελληνικά](README.el.md)

[Eesti](README.et.md) · [Latviešu](README.lv.md) · [Lietuvių](README.lt.md) · [Íslenska](README.is.md) · [Lëtzebuergesch](README.lb.md) · [Gaeilge](README.ga.md) · [Malti](README.mt.md)

`jooim_cash_on_delivery` · `v1.00.01`

## Présentation

Paiement à la livraison avec des frais conservés lors des modifications de commande.

## Fonctionnalités

La première règle correspondante s’applique. Les montants utilisent la devise par défaut de la boutique. Les limites de disponibilité utilisent les produits après remises produit et panier, taxes comprises, sans livraison, emballage cadeau ni frais de contre remboursement. Le calcul des frais et Sans frais à partir de utilisent le total complet du panier avant les frais de contre remboursement. PrestaShop applique les coupons nativement ; les envois fractionnés restent non pris en charge.

## Versions prises en charge

PrestaShop 8.x · PrestaShop 9.x

## Installation

Sauvegardez et testez en préproduction. Téléchargez le ZIP d’installation et SHA256 des pièces jointes GitHub, vérifiez la somme et importez via le gestionnaire de modules. N’utilisez pas le Source code ZIP automatique.

[GitHub Releases · ZIP / SHA-256](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery/releases/latest)

## Configuration

Chaque boutique possède ses propres règles et produits de frais. Sélectionnez une boutique pour configurer le paiement à la livraison.

**Paramètres → Règles du paiement à la livraison → Ajouter une règle**

- **Ajouter une règle**. Ajouter une règle ouvre un formulaire vide distinct et masque le tableau.
- **Transporteur**. Choisissez le transporteur auquel cette règle s’applique. Sa référence est conservée lorsque PrestaShop crée une nouvelle version du transporteur. Créez des règles distinctes pour les différents transporteurs.
- **Zone du transporteur**. Choisissez la zone géographique de l’adresse de livraison. Le transporteur et la zone doivent tous deux correspondre ; la première règle active correspondante est retenue.
- **Devises autorisées**. Sélectionnez les devises actives dans lesquelles cette règle peut être proposée. Au moins une devise doit être sélectionnée ; une sélection vide ne correspond à aucune devise. Les seuils monétaires utilisent toujours la devise par défaut de la boutique.
- **Actif**. Activé rend cette règle admissible. Désactivé la conserve mais l’exclut de la sélection lors de la commande. Vérifiez l’ordre des règles lorsque plusieurs correspondent.

- **Type de frais**. Choisissez des frais fixes ou un pourcentage. La base est le montant total du panier après remises, taxes, livraison et emballage cadeau compris, hors frais de contre-remboursement ; les seuils de disponibilité concernent séparément les produits seuls. Les frais nominaux sont affichés directement à côté du paiement contre remboursement dans la commande. La commande est confirmée avec le bouton habituel de la boutique, sans page de confirmation supplémentaire du module.
  - **Montant fixe**. Ajoutez le montant des frais saisi.
  - **Pourcentage**. Calculez le pourcentage saisi de la base admissible du panier ; 2 signifie deux pour cent.
- **Montant des frais**. Saisissez un montant positif ou nul pour Montant fixe, ou un pourcentage de 0 à 100 pour Pourcentage. Jusqu’à six décimales sont acceptées.
- **Groupe de règles fiscales des frais**. Sélectionnez le groupe de règles de taxes PrestaShop existant pour les frais ; Aucune taxe n’applique aucun groupe. Les règles fiscales déterminent la taxe résultante sur les frais, pas ce manuel.
- **Les frais saisis incluent les taxes**. Activé considère les frais saisis comme TTC. Désactivé les considère comme HT. Choisissez le groupe de règles de taxes correspondant et vérifiez le prix obtenu lors de la commande.

- **Proposer à partir de**. Total minimal des produits pour proposer le contre remboursement, taxes comprises et après remises produit natives et coupons de panier. La livraison, l’emballage cadeau et les produits de service de contre remboursement sont exclus. Saisissez le montant dans la devise par défaut de la boutique sélectionnée. Le minimum exact est accepté ; zéro désactive une limite inférieure positive. Exemple : avec un minimum de 15 EUR et des produits remisés valant 10 EUR, le contre remboursement n’est pas proposé même si la livraison augmente le total de commande.
- **Proposer jusqu’à (0 = illimité)**. Total maximal des produits pour proposer le contre remboursement, sur la même base de produits seuls remisés et taxes comprises que le minimum. Le maximum exact est accepté ; un montant supérieur masque le contre remboursement. Saisissez le montant dans la devise par défaut de la boutique. Zéro signifie illimité ; un maximum positif ne doit pas être inférieur au minimum. Les limites et coupons sont revérifiés à la confirmation de commande.
- **Gratuit à partir de (0 = désactivé)**. À ce montant total du panier après remises, taxes, livraison et emballage cadeau compris, hors frais de contre-remboursement, la règle correspondante ne facture aucun frais de contre-remboursement. Zéro désactive le seuil de gratuité, pas la règle.

- **Enregistrer**. Enregistrer vérifie la règle ouverte, l’enregistre pour la boutique sélectionnée et affiche à nouveau le tableau. Modifier uniquement des champs ou des interrupteurs n’enregistre rien. Retour aux règles abandonne les modifications non enregistrées.
- **Modifier**. L’icône crayon dans la ligne d’une règle ouvre son formulaire prérempli sans le tableau. Enregistrer met cette règle à jour à sa position actuelle, sans créer de copie. Si un autre administrateur modifie la liste, actualisez-la avant d’enregistrer.
- **Supprimer la règle sélectionnée**. L’icône de suppression de la ligne sélectionnée ouvre une boîte de confirmation. La confirmation supprime définitivement cette seule règle de la boutique sélectionnée ; Annuler ou la touche Échap la laisse inchangée. Les autres règles conservent leur ordre. Actualisez la liste si elle a changé dans un autre onglet du navigateur.
- **Retour aux règles**. Retour aux règles affiche à nouveau le tableau sans enregistrer le formulaire ouvert. Les modifications non enregistrées sont abandonnées.

**Manuel**. Retrouvez le même onglet et le même nom de réglage que dans le formulaire de configuration. Chaque entrée explique son effet, la valeur à saisir et les choix disponibles. Modifiez les réglages d’une boutique, puis utilisez le bouton Enregistrer de la section concernée.

## Utilisation

Réglez le montant total de la commande au transporteur lors de la livraison.

**Statut initial de la commande non payée**. Le module utilise automatiquement le statut Commande contre remboursement pour chaque commande concernée, y compris les règles existantes. La commande est confirmée sans être marquée payée. Les notifications au client sont activées avec le modèle système order_conf. Aucun autre statut ne peut être choisi ici. Ce statut est partagé entre boutiques ; les commandes existantes restent inchangées.

## Tests et vérification

Dans une boutique de test, passez une commande avec paiement à la livraison en tant qu’invité, puis une autre avec un compte client. Testez les seuils exacts, un bon de réduction, un panier sous le minimum et un panier sans frais. Vérifiez le total, la ligne de frais, le statut non payé, la facture et les e-mails.

## Dépannage

Si le paiement à la livraison manque, vérifiez la boutique, l’activation et l’ordre des règles, le transporteur, la zone, la devise et le montant des produits remisés. Si la commande échoue, rechargez la page de paiement et réessayez avec le panier à jour. Consultez la dernière entrée du module sous Paramètres avancés → Logs.

## Mises à jour

Sauvegardez, testez le ZIP validé et répétez la recette. La vérification des versions n’installe pas automatiquement les mises à jour.

## Licence

[MIT License](LICENSE)

Module PrestaShop par [joobox.eu](https://joobox.eu/)

## Auteur et assistance

Ce module GitHub gratuit ne comprend pas d’assistance technique individuelle. Installation, configuration, tests en production, mises à jour et dépannage relèvent des services payants Joobox PrestaShop Cloud ou convenus expressément avec JOO INTERNET MEDIA LTD.

[Joobox PrestaShop Cloud](https://support.joobox.eu) · [GitHub](https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_cash_on_delivery)

[English · Technical reference](README.md#technical-reference)
