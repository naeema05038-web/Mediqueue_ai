# 🏥 MediQueue AI: Smart Clinic Queue System

**MediQueue AI** is an intelligent, web-based walk-in queue management system designed specifically for clinics (like Medicu Clinic). It replaces the traditional chaotic, first-come-first-served paper token system with an **Agentic AI-driven triage queue**. This ensures urgent cases are seen first, reduces waiting room overcrowding, and provides real-time wait-time updates directly to patients' phones.

---

## 🚨 The Problem
In traditional walk-in clinics, patients wait for hours in crowded rooms with zero visibility on when their turn will come. The queue is strictly first-come, first-served—meaning a patient with severe chest pain might sit behind someone with a minor cold. Reception staff also waste valuable time managing physical paper tokens.

## 💡 The Solution
Patients can join the queue from their own devices. Our **Agentic AI Assistant** reads the patient's symptoms, generates dynamic follow-up questions, scores the medical urgency (1-5), and autonomously creates the queue token. Clinic staff remain in ultimate control, with the ability to call patients and override AI decisions if necessary, while every action is securely logged in an audit trail.

---

## ✨ Key Features

### 🧑‍⚕️ For Patients
*   **Agentic AI Intake:** Interact with an AI assistant (powered by Google Gemini LLM) that asks dynamic, relevant follow-up questions.
*   **Live Queue Status:** View real-time position in the queue and estimated wait time.
*   **Real-time Notifications:** Receive instant alerts on the device when it's their turn.
*   **Privacy-First Public Screen:** The "Now Serving" display never shows names or symptoms, only token numbers and room numbers.

### 👩‍⚕️ For Staff
*   **Live Staff Panel:** View the prioritized queue, strictly ordered by medical urgency, then arrival time.
*   **Call & Done Actions:** Effortlessly call the next patient and mark consultations as complete to keep the queue moving.
*   **Human-in-the-Loop Override:** Manually adjust a patient's urgency if the AI made an incorrect assessment, with a mandatory reason logged for accountability.

### 🛡️ For Admin
*   **Analytics Dashboard:** Visualize clinic load using Chart.js (visits by urgency, average wait times, total overrides).
*   **Staff Management:** Create and manage secure staff accounts.
*   **Data Export:** Export daily queue logs and audit trails to CSV for offline record-keeping.
*   **Role-Based Access Control:** Secure access ensuring only authorized personnel can view sensitive data.

---

## 🛠️ Technology Stack
*   **Backend:** PHP 8+ (Object-Oriented, modular architecture)
*   **Database:** MySQL (PDO with prepared statements for SQL injection prevention)
*   **Frontend:** HTML5, CSS3, Bootstrap 5 (Responsive design), Vanilla JavaScript (Fetch API for AJAX)
*   **AI Integration:** Google Gemini API (LLM for dynamic form generation & triage reasoning)
*   **Architecture Concept:** MCP (Model Context Protocol) inspired tool-calling layer for AI-driven database actions.

---

## 🧠 Agentic AI & MCP Architecture
Unlike a standard chatbot, the AI in MediQueue uses a **Hybrid Agentic Architecture**:
1.  **Reasoning:** The Gemini LLM analyzes the patient's text and generates dynamic follow-up questions.
2.  **Tool Calling (MCP):** The AI doesn't directly write to the database. Instead, it uses approved "Tools" (`MCP_Server.php`) to execute actions like `create_token`.
3.  **Safety Fallback:** If the LLM fails or times out, a deterministic Rule-Based Engine (`UrgencyScorer.php`) takes over to guarantee the clinic never stops operating.

---

## ⚙️ Local Setup Instructions

### Prerequisites
*   XAMPP / WAMP / MAMP installed (PHP 8.0 or higher).
*   A Google Gemini API Key (Free tier available at [Google AI Studio](https://aistudio.google.com/)).

### Installation Steps
1.  **Clone the repository:**
    ```bash
    git clone https://github.com/your-username/Mediqueue_ai.git
    Move to your local server directory:
Place the folder inside C:\xampp\htdocs\ (Windows) or /Applications/MAMP/htdocs/ (Mac).

Set up the Database:

Open phpMyAdmin and create a database named mediqueue.

Import the sql/schema.sql file.

Import the sql/seed.sql file (creates demo services).

Configure Environment Variables:

Create a .env file in the root directory.

Add your database credentials and Gemini API key:
DB_HOST=localhost
DB_NAME=mediqueue
DB_USER=root
DB_PASS=
GEMINI_API_KEY=your_actual_api_key_here
Run the Application:

Start Apache and MySQL in XAMPP.

Open your browser and navigate to: http://localhost/Mediqueue_ai/public/login.php

## 🔐 Demo Access & Credentials

*(For security reasons, passwords are not published in this public repository. Please refer to the setup below.)*

### 🛡️ Admin Access
*   **Email:** `admin@mediqueue.com`
*   *(Password must be set locally via the database or a setup script before running the demo).*

### 👩‍⚕️ Staff Access
*   **Email:** `staff@mediqueue.com`
*   **How it works:** The **Admin** logs into the dashboard, navigates to the **Users** page, and creates a new Staff account with a custom email and password. The staff member then uses those exact credentials to log in.

### 🧑‍⚕️ Patient Access
*   Patients create their own accounts by clicking **Sign Up** on the login page.
*   They can choose their own email and password, which is securely hashed (`password_hash`) before being stored in the database.
  
## 🧑‍💻 Development Note: Feature Built Without AI
In accordance with the project guidelines, I want to highlight that the **Queue Ordering Logic** (`classes/Queue.php`) was developed entirely by me without AI assistance. 

I wrote the SQL query logic (`ORDER BY urgency DESC, created_at ASC`) to ensure that patients with the highest medical urgency are always prioritized at the top of the queue. If two patients have the same urgency, the system falls back to their arrival time (first-come, first-served). I am prepared to modify this logic live during the evaluation.

### 📁 Project Folder Structure

```text
Mediqueue_ai/
│
├── ai/                      # AI and Rule-based logic
│   ├── MCP_Server.php       # Secure tool-calling server for AI
│   ├── PromptEngine.php     # System prompts for the AI
│   └── UrgencyScorer.php    # Fallback rule-based triage engine
│
├── api/                     # JSON APIs for Fetch (AJAX) calls
│   ├── generate_form.php    # Connects to Gemini LLM API
│   ├── queue.php            # Handles Call, Done, Override, Cancel
│   └── ...
│
├── classes/                 # PHP OOP Classes
│   ├── Auth.php             # Login, Signup, Password Hashing
│   ├── Queue.php            # Queue ordering logic (Urgency DESC)
│   ├── Token.php            # Token creation and management
│   └── ...
│
├── config/                  # Configuration files
│   └── database.php         # PDO Database connection
│
├── public/                  # Public web root (Document Root)
│   ├── css/                 # Custom stylesheets
│   ├── js/                  # JavaScript files (Fetch/AJAX)
│   ├── includes/            # Header, Footer, init.php (Sessions, CSRF)
│   ├── index.php            # Home Page
│   ├── login.php            # Login Page
│   ├── signup.php           # Patient Signup Page
│   ├── join.php             # AI Intake Form (Patient)
│   ├── token.php            # Live Token Status (Patient)
│   ├── queue.php            # Staff Queue Dashboard
│   ├── serving.php          # Public Now Serving Screen
│   ├── dashboard.php        # Admin Analytics Dashboard
│   ├── users.php            # Admin: Manage Users
│   ├── services.php         # Admin: Manage Services
│   └── ...
│
├── sql/                     # Database files
│   ├── schema.sql           # Database tables creation
│   └── seed.sql             # Demo data insertion
│
├── .env                     # Environment variables (DB credentials, API Key)
├── .gitignore               # Files to ignore in Git (.env)
├── README.md                # Project documentation
├── design.md                # UI/UX and Architecture details
└── AI_LOG.md                # AI usage tracking log
```
