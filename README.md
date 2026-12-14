# ⏱️ Micro Break Timer

A smart productivity and wellness web application designed to help students and professionals stay focused, take regular breaks, and maintain a healthy work routine.

## 🚀 About the Project

Micro Break Timer helps users manage their work sessions using a focus timer with short and long breaks. It also tracks productivity and encourages users to monitor their well-being through wellness check-ins.

The application provides a simple, modern, and responsive interface with user authentication and MySQL database integration.

## ✨ Features

- **User Authentication:** Register and log in securely.
- **Focus Timer:** Start and manage focused work sessions.
- **Short Breaks:** Take small breaks between focus sessions.
- **Long Breaks:** Take longer breaks after extended work.
- **Session History:** View previously completed focus sessions.
- **Productivity Statistics:** Track focus time and session activity.
- **Customizable Settings:** Adjust timer durations.
- **Wellness Check-ins:** Record your wellness status.
- **Database Integration:** Store user details, settings, sessions, and wellness records.
- **Responsive Design:** Use the application on different screen sizes.

## 🛠️ Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML5 | Website structure |
| CSS3 | Styling and responsive design |
| JavaScript | Timer and interactive functionality |
| PDO | PHP database connectivity |
| XAMPP | Local development server |
| Visual Studio Code | Code editor |

## 📂 Project Structure

```text
micro-break-timer/
│
├── index.php
├── config.php
├── db.php
├── helpers.php
├── schema.sql
│
├── api/
│   └── index.php
│
├── assets/
│   ├── style.css
│   └── app.js
│
└── README.md
```

## ⚙️ Installation and Setup

### 1. Install Requirements

- Download and install [XAMPP](https://www.apachefriends.org/).
- Install [Visual Studio Code](https://code.visualstudio.com/).
- Start Apache and MySQL from the XAMPP Control Panel.

### 2. Download the Project

Clone the repository:

```bash
git clone YOUR_GITHUB_REPOSITORY_URL
```

Or download and extract the ZIP file.

### 3. Move the Project

Place the project folder inside:

```text
C:\xampp\htdocs\micro-break-timer
```

### 4. Create the Database

1. Open `http://localhost/phpmyadmin/`.
2. Select the Import option.
3. Choose the project's `schema.sql` file.
4. Click Import.

The database and required tables will be created.

### 5. Configure Database

Open `config.php` and update the database credentials if required.

Typical local XAMPP configuration:

```php
const DB_HOST = 'localhost';
const DB_NAME = 'micro_break_timer';
const DB_USER = 'root';
const DB_PASS = '';
```

### 6. Run the Project

Open this URL in your browser:

```text
http://localhost/micro-break-timer/
```

Your Micro Break Timer application should now be running!

## 🗄️ Database

The project uses MySQL with the following main tables:

- `users` – User account information.
- `user_settings` – Individual timer settings.
- `focus_sessions` – Completed focus sessions.
- `wellness_logs` – Wellness check-in records.

## 🎯 Project Objective

The main objective of Micro Break Timer is to improve productivity while encouraging healthy work habits. It helps users balance focused work and regular breaks, reducing continuous screen-time fatigue.

## 🔮 Future Improvements

- Daily and weekly productivity reports.
- Notifications for focus and break sessions.
- Customizable themes.
- Productivity goals and achievements.
- Mobile-friendly enhancements.

## 👩‍💻 Author

**Developed as a productivity and wellness web development project.**

## 📄 License

This project is available for educational and personal learning purposes. Add a suitable open-source license if you intend to permit reuse and redistribution.
