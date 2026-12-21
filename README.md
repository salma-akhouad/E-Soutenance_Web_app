# E-Soutenance — Cloud Deployment on Microsoft Azure

E-Soutenance is a web application designed to manage doctoral thesis defenses. This project focuses on containerizing the existing application, migrating its database to the cloud, and deploying it on Microsoft Azure using managed cloud services.

The objective is to provide a portable, reproducible deployment environment that operates independently of the local development machine.

## Technologies

| Technology | Purpose |
| --- | --- |
| Laravel | Backend framework |
| PHP 8.4 | Application runtime |
| Apache | Web server |
| MySQL 8.4 | Relational database |
| Composer | PHP dependency management |
| Node.js and Vite | Frontend asset compilation |
| Docker | Application containerization |
| Azure CLI | Cloud resource management |
| Azure Container Registry | Docker image registry |
| Azure Container Apps | Container hosting |
| Azure Database for MySQL | Managed relational database |
| Azure Monitor | Infrastructure monitoring |

## 1. Application Containerization

The application was containerized using Docker to provide a consistent execution environment across development and cloud infrastructure.

A multi-stage Dockerfile was implemented to separate frontend compilation from application execution.

The build process includes:

- Installing frontend dependencies using Node.js.
- Compiling frontend assets with Vite.
- Configuring PHP and Apache.
- Installing the required PHP extensions.
- Installing Laravel dependencies through Composer.
- Configuring Apache URL rewriting and document root.
- Setting the required filesystem permissions.

A `.dockerignore` file excludes unnecessary files and sensitive configuration from the Docker build context.

## 2. Local Docker Environment

The local environment consists of two independent containers.

| Container | Responsibility |
| --- | --- |
| `e-soutenance-app` | Laravel application and Apache web server |
| `e-soutenance-db` | MySQL database server |

Both containers communicate through a dedicated Docker bridge network.

A named Docker volume ensures database persistence across container replacements.

| Configuration | Value |
| --- | --- |
| Network | `e-soutenance-network` |
| Volume | `e-soutenance-data` |
| Application port | `8888:80` |
| Database port | `3306` |

The local application is accessible at `http://localhost:8888`.

## 3. Docker Image Management

The application image was built locally and published to a private Azure Container Registry (ACR).

Image versioning was used to track deployment changes.

| Version | Description |
| --- | --- |
| `v1` | Initial containerized application |
| `v2` | First cloud deployment |
| `v3` | Updated HTTPS and reverse proxy configuration |

The deployed image was selected using its Linux AMD64 manifest digest to identify the exact image content.

## 4. Azure Cloud Infrastructure

All application resources were deployed in the Spain Central region and organized within a dedicated Azure resource group.

| Resource | Azure Service |
| --- | --- |
| `rg-e-soutenance` | Resource Group |
| `esoutenancecloud26` | Azure Container Registry |
| `env-e-soutenance` | Azure Container Apps Environment |
| `e-soutenance-app` | Azure Container Apps |
| `mysql-esoutenance26` | Azure Database for MySQL Flexible Server |
| `id-e-soutenance` | User-Assigned Managed Identity |

The infrastructure was provisioned and configured using Azure CLI and Azure Cloud Shell.

## 5. Application Deployment

Azure Container Apps hosts the application using the Docker image published to Azure Container Registry.

The platform manages container execution and incoming HTTP traffic without requiring manual virtual machine administration.

### Container configuration

| Parameter | Value |
| --- | --- |
| CPU | 0.25 vCPU |
| Memory | 0.5 GiB |
| Minimum replicas | 1 |
| Maximum replicas | 1 |
| Target port | 80 |
| Public access | HTTPS |

Production environment variables are injected at runtime, allowing the same application image to be configured independently of the deployment environment.

## 6. Database Migration

The local MySQL database was migrated to Azure Database for MySQL Flexible Server.

The migration process involved:

1. Exporting the local database using `mysqldump`.
2. Provisioning a managed MySQL server on Azure.
3. Creating the target database.
4. Importing the SQL dump.
5. Verifying the database structure and record counts.
6. Creating a dedicated database user.
7. Validating Laravel database connectivity and migration status.

### Database configuration

| Parameter | Value |
| --- | --- |
| Database engine | MySQL 8.4 |
| Service tier | Burstable |
| Compute | Standard_B1ms |
| Allocated disk | 32 GiB |
| Connection port | 3306 |

The database operates independently of the application container, allowing application updates without replacing the database.

## 7. Security and Access Management

Several security mechanisms were implemented throughout the deployment.

### Managed Identity and RBAC

A User-Assigned Managed Identity was associated with Azure Container Apps and granted the `AcrPull` role on Azure Container Registry.

This allows the application to retrieve private Docker images without embedding registry credentials.

### Secret Management

Sensitive configuration values are managed through Azure Container Apps secrets and referenced through environment variables.

These include:

- Laravel application encryption key.
- Database password.

### Database Security

The application uses a dedicated MySQL account with restricted permissions.

- `SELECT`
- `INSERT`
- `UPDATE`
- `DELETE`

Database access is controlled through firewall rules and encrypted connections using TLS.

### HTTPS Configuration

Laravel was configured to recognize forwarded HTTPS requests from the Azure ingress layer, ensuring that generated URLs and authentication forms use HTTPS.

### Resource Protection

A `CanNotDelete` resource lock was applied to the resource group to prevent accidental deletion of Azure infrastructure.

## 8. Monitoring with Azure Monitor

A dedicated monitoring dashboard was configured using Azure Monitor to observe application activity and resource consumption.

| Metric | Aggregation | Purpose |
| --- | --- | --- |
| Requests | Sum | Monitor incoming traffic |
| CPU Usage | Average | Track processor consumption |
| Memory Working Set Bytes | Average | Observe memory consumption |
| Replica Count | Maximum | Monitor running application instances |

Application logs are directed to the container's standard error stream and can be accessed through Azure Container Apps log streaming.

## 9. Deployment Validation

The deployment was validated through HTTP requests, database connectivity checks and functional testing.

| Endpoint | HTTP Status |
| --- | --- |
| `/` | 200 OK |
| `/login` | 200 OK |
| `/soutenances` | 200 OK |
| `/up` | 200 OK |

Additional validations included:

- Database connectivity from the application container.
- Laravel migration status verification.
- HTTPS form submission.
- User authentication.
- Access to protected application pages.
- Retrieval of migrated database records.

## 10. Live Application

[Access E-Soutenance on Microsoft Azure](https://e-soutenance-app.ashyriver-f57bba58.spaincentral.azurecontainerapps.io)

Availability depends on the Azure hosting environment and active subscription.

## 11. Future Improvements

- Automated image builds and deployment through GitHub Actions.
- Private networking between the application and database.
- Horizontal autoscaling based on incoming traffic.
- Automated monitoring alerts.
- Infrastructure provisioning using Terraform.
- Automated integration and load testing.

## Documentation

Detailed technical reports covering the containerization process, cloud architecture, deployment configuration and monitoring are available in the [docs](./docs/) directory.
