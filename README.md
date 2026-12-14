# medialib-waf

Application PHP **volontairement vulnérable** de la séance 7 (WAF et ModSecurity), avec son environnement Docker. Le site n'est publié que sur `127.0.0.1` : ne jamais changer cette adresse.

## Contenu

| Chemin | Rôle |
| ------ | ---- |
| `compose.yaml` | les deux services : `web` (Apache, PHP, ModSecurity) et `db` (MariaDB) |
| `web/Dockerfile` | image du conteneur `web` : ModSecurity et la CRS sont installés mais **désactivés** |
| `sql/medialib.sql` | base `medialib` (livres, adhérents, avis) et compte applicatif `web`, chargée au premier démarrage |
| `www/catalogue.php` | recherche dans le catalogue : injection SQL, XSS |
| `www/couverture.php` | fiche de couverture : traversée de chemin |
| `www/api/avis.php` | API JSON de dépôt d'avis (code correct) |
| `www/couvertures/` | fiches de couverture |
| `waf/` | vos règles ModSecurity (vide au départ) |

## Démarrer

```bash
docker compose up -d --build
docker compose ps                 # db : healthy, web : running
docker compose exec web bash      # un terminal dans le conteneur web
```

En cas de `TLS handshake timeout` au téléchargement des images (réseau filtré), configurer le miroir `mirror.gcr.io` dans `/etc/docker/daemon.json` (Docker Desktop : *Settings* → *Docker Engine*), puis redémarrer Docker :

```json
{ "registry-mirrors": ["https://mirror.gcr.io"] }
```

Le site est aussi visible depuis le navigateur du poste : <http://localhost:8080/catalogue.php?titre=Prince>.

## Remettre à zéro

```bash
docker compose down -v            # supprime les conteneurs ET la base
docker compose up -d
```

Cela remet la base et la configuration du WAF à leur état de départ. Les dossiers `www/` et `waf/` sont sur votre poste : ils ne sont **pas** remis à zéro (les restaurer avec `git restore www waf`).
