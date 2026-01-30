# Three-Tier Blood Bank Management System on AWS

## Introduction
This project demonstrates the implementation of a **Three-Tier Architecture on AWS** using **PHP-based Blood Bank Management System**. The application is designed following industry-standard architecture where the **presentation layer, application layer, and database layer** are deployed separately for better **scalability, security, and maintainability**.

The architecture is deployed inside a custom **Amazon VPC**, using **public and private subnets**, **Nginx as a reverse proxy**, **Apache + PHP for application logic**, and **Amazon Aurora MariaDB (RDS)** for database services.

---

## Project Objective
- Implement a secure three-tier architecture on AWS
- Separate web, application, and database layers
- Use private subnets for sensitive resources
- Enable secure database connectivity using SSL
- Deploy a real-world PHP-based Blood Bank application

---

[![t1.png](https://i.postimg.cc/nz1gpXdC/t1.png)](https://postimg.cc/MMvdYpJS)
## Architecture Flow Explanation

1. Users access the application through the public endpoint.
2. Requests enter the VPC via the Internet Gateway.
3. The Proxy (Nginx) in the public subnet routes traffic to the Application Server.
4. The Application Server (PHP) processes business logic and communicates with the database.
5. The Database tier (Amazon RDS / MariaDB) securely stores and retrieves data.
6. Private subnets use a NAT Gateway for outbound internet access.
7. Security Groups ensure controlled access between all tiers.


---

## Technologies Used
- **Amazon VPC** – Network isolation
- **Public & Private Subnets** – Tier separation
- **Internet Gateway (IGW)** – Internet access
- **NAT Gateway** – Outbound access for private subnets
- **Amazon EC2** – Proxy, App, and DB instances
- **Amazon RDS (Aurora MariaDB)** – Managed database
- **Nginx** – Reverse proxy (Web Tier)
- **Apache + PHP** – Application Tier
- **MariaDB** – Database engine
- **Security Groups** – Network security

---

## Three-Tier Architecture Overview

### Presentation Tier (Web Tier)
- Public subnet
- Nginx reverse proxy
- Handles incoming client requests

### Application Tier
- Private subnet 1
- Apache + PHP
- Contains Blood Bank application logic

### Database Tier
- Private subnet 2
- Amazon Aurora MariaDB (RDS)
- Stores application data securely

---

## Network Architecture Setup

### Step 1: Create VPC
- VPC Name: `three-tier`
- IPv4 CIDR: `10.0.0.0/16`

[![t2.png](https://i.postimg.cc/QCQC4psJ/t2.png)](https://postimg.cc/SYKmjYnn)

---

### Step 2: Create Subnets
1. **Public Subnet** (AZ-1): `10.0.0.0/20`
2. **Private Subnet 1 (App)** (AZ-2): `10.0.16.0/20`
3. **Private Subnet 2 (DB)** (AZ-3): `10.0.32.0/20`

[![t3.png](https://i.postimg.cc/htyj54FH/t3.png)](https://postimg.cc/DSGnWTwg)

---

### Step 3: Enable Auto-Assign Public IP
- Enabled for Public Subnet

---

### Step 4: Create and Attach Internet Gateway
- IGW Name: `three-tier-igw`
- Attached to VPC


[![t4.png](https://i.postimg.cc/Hx5knQJg/t4.png)](https://postimg.cc/KkG2s3rq)

---

### Step 5: Configure Public Route Table
- Route: `0.0.0.0/0`
- Target: Internet Gateway
- Associated with Public Subnet

---

### Step 6: Create NAT Gateway
- Name: `three-tier-nat`
- Availability Mode: Zonal
- Subnet: Public Subnet
- Elastic IP allocated

[![t5.png](https://i.postimg.cc/7LQy4bXR/t5.png)](https://postimg.cc/DWsNdv9Q)

---

### Step 7: Configure Private Route Table
- Route: `0.0.0.0/0`
- Target: NAT Gateway
- Associated with Private Subnet 1 & 2

---

## Security Configuration

### Step 8: Create Security Group
- Name: `three-tier-sg`
- Inbound Rules:
  - SSH (22)
  - HTTP (80)
  - MySQL/Aurora (3306)
  - Custom TCP (8080)

[![t6.png](https://i.postimg.cc/PfDkGXZn/t6.png)](https://postimg.cc/RqvYKzXg)

---

## Database Setup (Amazon RDS)

### Step 9: Create RDS Database
- Engine: Aurora MariaDB
- DB Name: `three-tier-rds-007`
- Password: Auto-generated
- VPC: three-tier
- Availability Zone: AZ-3
- Security Group: three-tier-sg

[![t7.png](https://i.postimg.cc/Ls5rx2R3/t7.png)](https://postimg.cc/DWVjZVSS)

---

## EC2 Instance Deployment

### Step 10: Launch EC2 Instances
1. **Proxy EC2 (Web Tier)**
   - Subnet: Public
   - Role: Nginx Reverse Proxy

2. **App EC2 (Application Tier)**
   - Subnet: Private Subnet 1
   - Role: Apache + PHP

3. **DB EC2 (Utility Access)**
   - Subnet: Private Subnet 2
   - Role: Secure DB access & setup

[![t8.png](https://i.postimg.cc/NFqSGXTw/t8.png)](https://postimg.cc/KkfJJRJ9)

---

## Proxy Server Configuration (Nginx)

### Step 11: Configure Nginx Reverse Proxy
- Installed and enabled Nginx
- Configured reverse proxy to forward traffic to Application Tier
- Restarted Nginx service

This ensures all client traffic flows securely to the private application server.

[![t9.png](https://i.postimg.cc/3xSq4Vpk/t9.png)](https://postimg.cc/WdZ8x95V)

---

## Secure Access to Private Instances

### Step 12: Bastion-Style Access
- Copied key pair to Proxy EC2
- Used Proxy EC2 to SSH into App and DB instances

---

## Application Server Setup

### Step 13: Configure Apache and PHP
- Installed Apache, PHP, and MySQL drivers
- Created Blood Bank application structure
- Developed PHP files for:
  - User Registration
  - Donor Management
  - Dashboard
  - Donation Records

---

## Database Connectivity (SSL)

### Step 14: Secure RDS Connection
- Downloaded RDS CA bundle
- Connected to RDS using SSL
- Stored CA bundle in system path accessible by PHP

---

## Database Schema

### Blood Bank Database
- Database Name: `bloodbank`

Tables:
- `users` – User authentication
- `donors` – Donor details and donation records

---

## Key Features
- Secure three-tier AWS architecture
- Reverse proxy with Nginx
- Private subnets for app and database
- SSL-secured RDS connection
- Real-world PHP application deployment

---

## Advantages of Three-Tier Architecture
- Enhanced security
- Scalability and flexibility
- Fault isolation
- Industry-standard design


[![t10.png](https://i.postimg.cc/ZnSszSkD/t10.png)](https://postimg.cc/YGdzQTC1)

[![t15.png](https://i.postimg.cc/Dy5jHHCF/t15.png)](https://postimg.cc/9rRYq85N)
---

## Conclusion
This project successfully demonstrates a **production-grade three-tier architecture on AWS**. By combining networking, compute, database, and security best practices, the Blood Bank Management System provides a secure, scalable, and maintainable cloud-based solution.

The project reflects real-world enterprise deployment patterns and strongly showcases cloud and DevOps skills.

---

**Project Implemented Using AWS Three-Tier Architecture** ☁️🏗️

