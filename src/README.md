# WebFolio Lou du Poitou

Code source du WebFolio de Lou Chevalier

## Development

Pour lancer le site en développement, placez vous dans le répertoire `src/public` puis exécutez :

```bash
php -S localhost:8000
```

Vous pourrez alors accéder au site sur votre navigateur à l'URL :  
http://localhost:8000

## Build

Pour construire la version en production du site, placez-vous à la `racine du projet` et exécutez :

```bash
gulp
```

Les fichiers construits du site seront dans le répertoire `dist` (par défaut)  
Pour plus d'informations lisez le `README.md` du bundler.