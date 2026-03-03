# Dev Environments – Fertige Dev Container für den Unterricht

Dieses Repository stellt vorkonfigurierte **Dev Container**-Umgebungen für Visual Studio Code bereit. Jeder Ordner enthält ein vollständiges Setup, das per Docker automatisch eine einheitliche Entwicklungsumgebung für alle Schüler erzeugt.

---

## Voraussetzungen

Folgende Software muss auf dem Rechner installiert sein:

- *Docker Desktop* (Windows/macOS) oder *Docker Engine* (Linux)
- *Visual Studio Code*
- Die VS Code Extension *Dev Containers* (*ms-vscode-remote.remote-containers*)

---

## So startest du eine Umgebung

1. Klone dieses Repository oder lade es als ZIP herunter.
2. Öffne den gewünschten Ordner (z.B. *php-mysql*) in VS Code.
3. Drücke *Strg+Shift+P* und wähle *Dev Containers: Reopen in Container*.
4. Warte, bis Docker alle Container gebaut und gestartet hat.
5. Die Entwicklungsumgebung ist bereit – alle Tools und Extensions sind vorinstalliert.

> Beim ersten Start kann der Build einige Minuten dauern, da Docker-Images heruntergeladen werden. Danach startet der Container in wenigen Sekunden.

---

## Verfügbare Umgebungen

### 1. PHP Web-Stack

| Eigenschaft       | Wert                                           |
| ----------------- | ---------------------------------------------- |
| *Ordner*          | *php-mysql/*                                   |
| *Sprache*         | PHP 8.3 mit Apache                             |
| *Datenbank*       | MariaDB 11                                     |
| *DB-Verwaltung*   | phpMyAdmin                                     |
| *DB-Hostname*     | *db*                                           |
| *DB-Name*         | *devdb*                                        |
| *DB-Benutzer*     | *devuser* / *devpassword*                      |
| *DB-Root-Passwort*| *rootpassword*                                 |

**Ports:**

| Port   | Dienst             | Zugriff im Browser      |
| ------ | ------------------ | ----------------------- |
| *80*   | Apache Webserver   | *http://localhost*      |
| *3306* | MariaDB            | SQLTools / mysql-Client |
| *8080* | phpMyAdmin         | *http://localhost:8080* |

**PHP-Verbindung zur Datenbank:**

```php
$pdo = new PDO("mysql:host=db;dbname=devdb", "devuser", "devpassword");
```

---

### 2. C# / .NET

| Eigenschaft       | Wert                                           |
| ----------------- | ---------------------------------------------- |
| *Ordner*          | *csharp-dotnet/*                               |
| *Framework*       | .NET 9.0 SDK                                   |
| *Datenbank*       | Microsoft SQL Server 2022                      |
| *DB-Hostname*     | *db*                                           |
| *DB-Benutzer*     | *sa* / *Dev@Password123*                       |
| *Tools*           | Entity Framework Core CLI vorinstalliert       |

**Ports:**

| Port   | Dienst             | Zugriff im Browser          |
| ------ | ------------------ | --------------------------- |
| *5000* | .NET App (HTTP)    | *http://localhost:5000*     |
| *5001* | .NET App (HTTPS)   | *https://localhost:5001*    |
| *1433* | MSSQL Server       | SQLTools / sqlcmd           |

**Connection String:**

```
Server=db,1433;Database=devdb;User Id=sa;Password=Dev@Password123;TrustServerCertificate=True
```

---

### 3. Java / Spring Boot

| Eigenschaft       | Wert                                           |
| ----------------- | ---------------------------------------------- |
| *Ordner*          | *java-spring/*                                 |
| *JDK*             | OpenJDK 21                                     |
| *Build-Tools*     | Maven + Gradle                                 |
| *Datenbank*       | PostgreSQL 16                                  |
| *DB-Hostname*     | *db*                                           |
| *DB-Name*         | *devdb*                                        |
| *DB-Benutzer*     | *devuser* / *devpassword*                      |

**Ports:**

| Port   | Dienst             | Zugriff im Browser          |
| ------ | ------------------ | --------------------------- |
| *8080* | Spring Boot App    | *http://localhost:8080*     |
| *5432* | PostgreSQL         | SQLTools / psql             |

**Spring Boot Konfiguration (application.properties):**

```properties
spring.datasource.url=jdbc:postgresql://db:5432/devdb
spring.datasource.username=devuser
spring.datasource.password=devpassword
```

---

### 4. Python Data Science

| Eigenschaft       | Wert                                           |
| ----------------- | ---------------------------------------------- |
| *Ordner*          | *python-datascience/*                          |
| *Python*          | 3.12                                           |
| *Pakete*          | pandas, numpy, matplotlib, seaborn, scikit-learn, plotly |
| *Jupyter*         | JupyterLab + Notebook vorinstalliert           |

**Ports:**

| Port   | Dienst             | Zugriff im Browser          |
| ------ | ------------------ | --------------------------- |
| *8888* | Jupyter Notebook   | *http://localhost:8888*     |

**Vorinstallierte Pakete:** Siehe *python-datascience/requirements.txt* für die vollständige Liste.

---

## Ordnerstruktur

```
dev-environments/
├── README.md
├── php-mysql/
│   ├── .devcontainer/
│   │   ├── devcontainer.json
│   │   ├── docker-compose.yml
│   │   └── Dockerfile
│   └── index.php                (Testseite mit DB-Verbindungstest)
├── csharp-dotnet/
│   ├── .devcontainer/
│   │   ├── devcontainer.json
│   │   ├── docker-compose.yml
│   │   └── Dockerfile
├── java-spring/
│   ├── .devcontainer/
│   │   ├── devcontainer.json
│   │   ├── docker-compose.yml
│   │   └── Dockerfile
└── python-datascience/
    ├── .devcontainer/
    │   ├── devcontainer.json
    │   ├── docker-compose.yml
    │   └── Dockerfile
    ├── requirements.txt
    └── starter.ipynb            (Starter-Notebook zum Testen)
```

---

## Tipps & Fehlerbehebung

- **Container neu bauen:** *Strg+Shift+P* → *Dev Containers: Rebuild Container*
- **Logs anzeigen:** *Strg+Shift+P* → *Dev Containers: Show Container Log*
- **Docker prüfen:** Stelle sicher, dass Docker läuft, bevor du den Container startest.
- **Port-Konflikte:** Falls ein Port bereits belegt ist, stoppe den konfliktverursachenden Dienst oder passe die Ports in der *docker-compose.yml* an.
- **Daten zurücksetzen:** Lösche die Docker-Volumes über *docker volume prune*, um Datenbanken zurückzusetzen.

---

## Lizenz

Dieses Repository steht frei zur Nutzung im Unterricht zur Verfügung.
