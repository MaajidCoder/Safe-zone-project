# 🛡️ SafeZone - Connected Community Safety

**SafeZone** is a modern, community-driven platform designed to enhance neighborhood safety through real-time incident reporting, verified alerts, and coordinated response efforts. By connecting citizens, local authorities, and volunteers, SafeZone fosters a proactive environment for a safer community.

---

## 🚀 Key Features

- **Real-time Incident Reporting**: Instantly report safety concerns with geolocation, descriptions, and photo evidence.
- **Verified Safety Alerts**: Receive trustworthy notifications directly from local law enforcement and community leads.
- **Role-Based Dashboards**: Tailored interfaces for Citizens, Administrators, and Law Enforcement to ensure efficient communication and action.
- **Emergency Contact Management**: Save and quickly access emergency contacts for rapid response.
- **Safety Analytics**: Visualize local safety trends and incident reports on an interactive dashboard.

---

## 🛠️ Tech Stack

- **Backend**: PHP 8.x
- **Database**: MySQL (via XAMPP)
- **Frontend**: HTML5, CSS3 (Vanilla), FontAwesome
- **Tools**: XAMPP, PHPMyAdmin

---

## 📁 Project Structure

```text
/safe zone new
├── api/                # Backend API endpoints for incidents, users, etc.
├── assets/             # CSS, JS, and image assets
├── dashboards/         # Role-specific UI components
├── includes/           # Shared PHP logic and DB connection utilities
├── setup_db.php        # Database initialization script
├── index.html          # Landing page
├── login.html          # User authentication
├── register.html       # User signup
└── README.md           # Project documentation
```

---

## ⚙️ Setup & Installation

### Prerequisites
- [XAMPP](https://www.apachefriends.org/index.html) installed on your system.
- MySQL running on port **3307** (as configured in the project).

### Steps to Run
1. **Clone/Move Project**: Place the project folder inside your XAMPP `htdocs` directory.
   - Path: `C:\xampp\htdocs\safe zone new`
2. **Start Apache & MySQL**: Open XAMPP Control Panel and start both modules.
   - *Note: Ensure your MySQL port is set to 3307.*
3. **Initialize Database**:
   - Open your browser and navigate to `http://localhost/safe zone new/setup_db.php`.
   - This script will create the `safezone_db` database and all necessary tables.
4. **Access the App**:
   - Go to `http://localhost/safe zone new/index.html` to start using SafeZone.

---

## 🔑 Default Credentials (for testing)

- **Admin Login**:
  - **Email**: `admin@safezone.com`
  - **Password**: `admin123`

---

## 📜 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

> [!IMPORTANT]
> **For life-threatening emergencies, always dial 911 or your local emergency number first before reporting on SafeZone.**
