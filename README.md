
# Réponses TP 4 – POO PHP

## Partie 0
0.3 Non. Chaque objet possède ses propres propriétés. Modifier $v1 ne modifie pas $v2.

## Partie 1
1.1 Les propriétés privées (cin et dateNaissance) et la méthode privée getAge() ne sont pas accessibles depuis l'extérieur.
1.2 Le CIN est une information personnelle. Le rendre public permettrait de le modifier ou de le consulter directement.
1.3 Non. Une méthode de la classe peut appeler getAge().
1.4 Non. Depuis l'extérieur, protected reste inaccessible.

## Partie 2
2.1.a new Voiture("Noire") fonctionne. new Voiture(120) provoque une erreur de type.
2.1.b La promotion de propriétés permet de déclarer et initialiser les propriétés directement dans le constructeur.
2.2.a PHP n'autorise pas deux constructeurs portant le même nom dans une classe.
2.2.b Utiliser un seul constructeur avec des valeurs par défaut.
2.2.c Une méthode statique de fabrique crée un objet et retourne cet objet.
2.3.a Création, destruction, puis Fin du script.
2.3.b Sans unset(), la destruction se produit à la fin du script.
2.3.c Les objets sont détruits dans l'ordre inverse de leur création.
2.3.d Le destructeur est appelé lorsque l'objet est détruit.

## Partie 3
3.1 Les quatre méthodes magiques permettent de lire, modifier, vérifier et réinitialiser les propriétés privées.
3.2 Sans __set(), l'accès provoque une erreur. Avec __set(), on peut contrôler la modification.
3.3 Oui. Il faut vérifier et valider les valeurs reçues.
3.4 Le nom doit être non vide et contenir au moins deux caractères.

## Partie 4
4.1 Parce que __toString() appartient à la même classe que getAge().
4.2 PHP exige que __toString() retourne une chaîne.
4.3 Elle permet d'afficher directement un objet avec echo et facilite sa représentation textuelle.

## Partie 5
5.1 Non, le mot de passe n'apparaît pas dans la chaîne sérialisée.
5.2 Sans __serialize(), les propriétés peuvent être sérialisées, y compris le mot de passe privé.
5.3 Le mot de passe est réinitialisé à une chaîne vide.
5.4 unserialize() sur des données non fiables peut provoquer une PHP Object Injection. On peut utiliser JSON avec json_encode() et json_decode() pour échanger des données simples.

## Partie 6
6.1.a La classe Chat hérite de Animal et possède la méthode miauler().
6.1.b Non. Chien n'hérite pas de Chat.
6.2.a Sans parent::__construct(), le constructeur parent n'est pas exécuté.
6.2.b protected permet aux classes filles d'accéder à la propriété.
6.3.a
- Une méthode final ne peut pas être redéfinie.
- Une classe final ne peut pas être héritée.
- Une propriété readonly ne peut pas être modifiée après son initialisation.
6.3.b readonly est utile pour un identifiant. final est utile pour empêcher la modification d'une méthode importante.
6.4.a Une méthode private n'est pas accessible dans une classe fille. Il faut utiliser protected.
6.4.b Une propriété private appartient uniquement à la classe Personne.
6.4.c Cela évite de répéter le code déjà écrit dans la classe mère.

## Partie 7
7.1 L'expression de multiplication dans un_an() contient une erreur de syntaxe.
7.2 La formule correcte est : montant = montant * (1 + taux / 100).
7.3 Non. L'ordre devrait être montant initial puis intérêt. Un mauvais ordre peut inverser les valeurs.
7.4 Les deux résultats attendus après 10 ans sont :
- Compte 1 : environ 1 037,50 DH.
- Compte 2 : environ 4 072,24 DH.

## Questions de synthèse
1. Une classe est un modèle. Un objet est une instance de cette classe.
2. Réutilisation du code, organisation et facilité de maintenance.
3. Pour protéger les données et contrôler leur modification.
4. private est accessible uniquement dans la classe. protected est aussi accessible dans les classes filles.
5. Les méthodes magiques sont généralement publiques. Certaines exceptions historiques existent selon la méthode et la version de PHP.
