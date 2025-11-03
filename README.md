# 🚀 Clinic Management System API  

### 💡 Description  
I developed a complete **backend API system** designed for clinics and medical centers to manage doctors, secretaries, and patient data efficiently.  
Each doctor has a private section to register patients, record diagnoses, write prescriptions, and manage appointments — all while ensuring full data privacy and security.  
The system automates reporting, scheduling, and backups, improving performance and reducing manual work by over 80%.  

---

### ⚙️ Tech Stack  
- **Backend:** Laravel (REST API)  
- **Database:** PostgreSQL  
- **Authentication:** Laravel Sanctum  
- **Tools:** Laragon / VS Code / Postman  

---

### 📦 Features  
✅ Role-based access for doctors and secretaries  
✅ Secure patient registration with medical history tracking  
✅ Automatic generation of appointments and prescription lists  
✅ Device-based code system for daily data backups  
✅ Protection against data loss or deletion  
✅ Optional notification feature for new patient visits  

---

### 🧠 How to Run  
```bash
# install dependencies
composer install

# create and configure environment file
cp .env.example .env

# run database migrations
php artisan migrate

# start local development server
php artisan serve
