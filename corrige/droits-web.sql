-- droits-web.sql - moindre privilège pour le compte applicatif (TP, partie 5.3)
-- À lancer en root dans le conteneur db : docker compose exec db mariadb -u root -p medialib
REVOKE SELECT, INSERT ON medialib.* FROM 'web'@'%';
GRANT SELECT ON medialib.livres TO 'web'@'%';
GRANT INSERT ON medialib.avis TO 'web'@'%';
