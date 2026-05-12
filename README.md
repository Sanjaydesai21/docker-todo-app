# 🚀 Docker Multi-Container Todo App

A complete multi-container Todo application using:

- Nginx
- PHP-FPM
- MySQL
- Docker Compose
- AWS ECR

This project demonstrates real-world DevOps concepts including containerization, networking, persistent storage, and multi-service architecture.

---

# 📌 Architecture

Browser
↓
Nginx Container
↓
PHP Container
↓
MySQL Container

---

# 🛠 Technologies Used

- Docker
- Docker Compose
- Nginx
- PHP 8.2
- MySQL 8
- AWS ECR

---

# 📂 Project Structure

todo-app/
│
├── docker-compose.yml
│
├── nginx/
│ └── Dockerfile
│
├── php/
│ └── Dockerfile
│
├── mysql/
│ └── init.sql
│
└── app/
├── index.php
├── db.php
└── style.css

---

# 🚀 Features

✅ Multi-container application  
✅ Docker networking  
✅ Persistent MySQL storage  
✅ Custom Nginx configuration  
✅ PHP-FPM integration  
✅ MySQL database connection  
✅ Beautiful UI design  
✅ AWS ECR image push support

---

# ⚙️ Setup Instructions

## 1️⃣ Clone Repository

```bash
git clone <YOUR_GITHUB_REPO_URL>
```

## 2️⃣ Go to Project Folder

```bash
cd todo-app
```

## 3️⃣ Start Containers

```bash
docker compose up --build
```

---

# 🌐 Access Application

Open browser:

```text
http://localhost:8080
```

---

# 🐳 Docker Images

This project contains:

| Service | Purpose |
|---|---|
| nginx | Web Server |
| php | PHP Application |
| mysql | Database |

---

# ☁ AWS ECR Deployment

Images were pushed to AWS ECR repositories.

Example:

- todo-app-nginx
- todo-app-php
- todo-app-mysql

---

# 🔥 DevOps Concepts Learned

- Docker Images
- Docker Containers
- Docker Networking
- Docker Volumes
- Docker Compose
- AWS ECR
- Multi-container Architecture
- Container Deployment

---

# 📸 Future Improvements

- Authentication System
- Task Priority
- Redis Cache
- CI/CD Pipeline
- Kubernetes Deployment
- ECS Deployment
- Terraform Automation

---

# 👨‍💻 Author

Sanjay Desai

DevOps Learning Project 🚀
