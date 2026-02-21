# HomePark — Guide d'installation complet
## Debian 13 (Trixie) + Apache 2.4 + PHP 8.3

---

## Sommaire

1. [Prérequis](#1-prérequis)
2. [Mise à jour du système](#2-mise-à-jour-du-système)
3. [Installation d'Apache](#3-installation-dapache)
4. [Installation de PHP](#4-installation-de-php)
5. [Activation des modules Apache](#5-activation-des-modules-apache)
6. [Déploiement des fichiers](#6-déploiement-des-fichiers)
7. [Configuration du Virtual Host](#7-configuration-du-virtual-host)
8. [Permissions](#8-permissions)
9. [HTTPS avec Let's Encrypt](#9-https-avec-lets-encrypt)
10. [Vérification finale](#10-vérification-finale)
11. [Multi-domaines](#11-multi-domaines)
12. [Dépannage](#12-dépannage)

---

## 1. Prérequis

- Serveur Debian 13 (Trixie) fraîchement installé
- Accès root ou sudo
- Un nom de domaine pointant vers l'IP du serveur (enregistrement DNS A configuré)
- Port 80 et 443 ouverts dans le pare-feu

Vérifier la version de Debian :

```bash
cat /etc/os-release
```

---

## 2. Mise à jour du système

Toujours commencer par une mise à jour complète :

```bash
sudo apt update && sudo apt upgrade -y
```

---

## 3. Installation d'Apache

```bash
sudo apt install -y apache2
```

Démarrer et activer Apache au boot :

```bash
sudo systemctl enable --now apache2
```

Vérifier que Apache tourne :

```bash
sudo systemctl status apache2
# ou depuis le navigateur : http://IP_DU_SERVEUR
```

---

## 4. Installation de PHP

### Option A — Module Apache (recommandé pour ce projet)

C'est la solution la plus simple pour une page statique/légère.

```bash
sudo apt install -y php libapache2-mod-php
```

Packages installés automatiquement :
| Package | Rôle |
|---|---|
| `php` | PHP CLI + métapackage |
| `php8.3` | PHP 8.3 (version de Debian 13) |
| `libapache2-mod-php8.3` | Module PHP pour Apache |
| `php8.3-common` | Fonctions de base PHP |
| `php8.3-cli` | PHP en ligne de commande |
| `php8.3-opcache` | Cache d'opcodes (performance) |

### Option B — PHP-FPM (pour un serveur de production multi-sites)

```bash
sudo apt install -y php-fpm libapache2-mod-fcgid
```

> Pour ce projet (page de réservation légère), **l'option A est suffisante**.

Vérifier la version PHP installée :

```bash
php -v
```

---

## 5. Activation des modules Apache

Activer tous les modules nécessaires en une seule commande :

```bash
sudo a2enmod rewrite headers deflate expires
```

| Module | Utilité |
|---|---|
| `rewrite` | Réécriture d'URL (requis par `.htaccess`) |
| `headers` | Headers de sécurité HTTP |
| `deflate` | Compression Gzip |
| `expires` | Cache navigateur |

Si vous utilisez PHP-FPM (option B uniquement) :

```bash
sudo a2enmod proxy_fcgi setenvif
sudo a2enconf php8.3-fpm
```

Redémarrer Apache pour prendre en compte les modules :

```bash
sudo systemctl restart apache2
```

---

## 6. Déploiement des fichiers

### Créer le dossier de déploiement

```bash
sudo mkdir -p /var/www/homepark
```

### Copier les fichiers du projet

**Depuis le dépôt Git (recommandé) :**

```bash
sudo apt install -y git
git clone https://github.com/cgeoffrey34/HomePark.git /tmp/homepark
sudo cp /tmp/homepark/index.php   /var/www/homepark/
sudo cp /tmp/homepark/.htaccess   /var/www/homepark/
```

**Ou manuellement via SCP depuis votre machine locale :**

```bash
scp index.php .htaccess user@IP_SERVEUR:/var/www/homepark/
```

---

## 7. Configuration du Virtual Host

### Créer le fichier de configuration

```bash
sudo cp /tmp/homepark/vhost.conf /etc/apache2/sites-available/mondomaine.conf
```

Ou créer le fichier directement :

```bash
sudo nano /etc/apache2/sites-available/mondomaine.conf
```

Contenu du fichier (remplacer `mondomaine.tld` par votre domaine) :

```apache
<VirtualHost *:80>
    ServerName   mondomaine.tld
    ServerAlias  www.mondomaine.tld

    DocumentRoot /var/www/homepark

    <Directory /var/www/homepark>
        Options -Indexes -FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog  ${APACHE_LOG_DIR}/homepark_error.log
    CustomLog ${APACHE_LOG_DIR}/homepark_access.log combined
</VirtualHost>
```

### Activer le site et désactiver le site par défaut

```bash
sudo a2ensite mondomaine.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2
```

Tester la configuration Apache avant de recharger :

```bash
sudo apachectl configtest
# Résultat attendu : Syntax OK
```

---

## 8. Permissions

Apache tourne sous l'utilisateur `www-data`. Appliquer les bonnes permissions :

```bash
# Propriétaire des fichiers
sudo chown -R www-data:www-data /var/www/homepark

# Permissions : dossiers 755, fichiers 644
sudo find /var/www/homepark -type d -exec chmod 755 {} \;
sudo find /var/www/homepark -type f -exec chmod 644 {} \;
```

---

## 9. HTTPS avec Let's Encrypt

### Installer Certbot

```bash
sudo apt install -y certbot python3-certbot-apache
```

### Obtenir et installer un certificat SSL

```bash
sudo certbot --apache -d mondomaine.tld -d www.mondomaine.tld
```

Certbot va :
1. Vérifier que le domaine pointe bien vers ce serveur
2. Générer un certificat SSL gratuit
3. Modifier automatiquement le Virtual Host pour HTTPS
4. Mettre en place le renouvellement automatique

### Vérifier le renouvellement automatique

```bash
sudo systemctl status certbot.timer
# ou tester le renouvellement à blanc :
sudo certbot renew --dry-run
```

Les certificats se renouvellent automatiquement avant expiration (90 jours).

---

## 10. Vérification finale

### Checklist

```bash
# Apache actif ?
sudo systemctl status apache2

# PHP fonctionne ?
php -v

# Configuration Apache valide ?
sudo apachectl configtest

# Modules activés ?
sudo apache2ctl -M | grep -E 'rewrite|headers|deflate|php'

# Fichiers en place ?
ls -la /var/www/homepark/

# Logs en temps réel (pour déboguer)
sudo tail -f /var/log/apache2/homepark_error.log
```

### Test depuis le navigateur

```
http://mondomaine.tld         → doit afficher la page
https://mondomaine.tld        → après certbot, redirige en HTTPS
http://www.mondomaine.tld     → doit aussi fonctionner
```

---

## 11. Multi-domaines

Pour héberger plusieurs domaines réservés sur le même serveur, dupliquer la config :

```bash
# Créer un dossier par domaine
sudo mkdir -p /var/www/autredomaine

# Copier les fichiers
sudo cp /var/www/homepark/index.php   /var/www/autredomaine/
sudo cp /var/www/homepark/.htaccess   /var/www/autredomaine/

# Créer un vhost dédié
sudo cp /etc/apache2/sites-available/mondomaine.conf \
        /etc/apache2/sites-available/autredomaine.conf

# Éditer le nouveau vhost (ServerName + DocumentRoot)
sudo nano /etc/apache2/sites-available/autredomaine.conf

# Activer
sudo a2ensite autredomaine.conf
sudo systemctl reload apache2

# Certificat SSL dédié
sudo certbot --apache -d autredomaine.tld
```

---

## 12. Dépannage

### Erreur 403 Forbidden
```bash
# Vérifier AllowOverride All dans le vhost
# Vérifier les permissions
sudo chown -R www-data:www-data /var/www/homepark
```

### .htaccess ignoré (mod_rewrite ne fonctionne pas)
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
# Vérifier que AllowOverride All est bien dans le <Directory>
```

### PHP non interprété (affiche le code source)
```bash
# Option A : vérifier que le module est actif
sudo apache2ctl -M | grep php
sudo a2enmod php8.3
sudo systemctl restart apache2
```

### Port 80/443 bloqué (pare-feu)
```bash
# Avec UFW (pare-feu Debian par défaut)
sudo ufw allow 'Apache Full'
sudo ufw reload
sudo ufw status
```

### Voir les erreurs en direct
```bash
sudo journalctl -u apache2 -f
sudo tail -f /var/log/apache2/error.log
```

---

## Récapitulatif des packages installés

| Package | Version (Debian 13) | Rôle |
|---|---|---|
| `apache2` | 2.4.x | Serveur web |
| `php` | 8.3.x | Moteur PHP |
| `libapache2-mod-php` | 8.3.x | PHP dans Apache |
| `certbot` | 2.x | Client Let's Encrypt |
| `python3-certbot-apache` | 2.x | Plugin Apache pour certbot |
| `git` | 2.x | Cloner le dépôt (optionnel) |

Commande tout-en-un pour installer tout d'un coup :

```bash
sudo apt update && sudo apt install -y \
    apache2 \
    php \
    libapache2-mod-php \
    certbot \
    python3-certbot-apache \
    git
```
