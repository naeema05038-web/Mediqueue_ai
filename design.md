# 🎨 MediQueue AI: Design & Architecture Document

## 1. UI/UX Design Philosophy
*   **Color Palette:** We used a Dark Navy (`#1e293b`) for the navigation bar to give a professional, clinical feel. The primary buttons use a Teal color (`#0f766e`) which is calm and readable. 
*   **Urgency Color Codes:** Urgency levels are color-coded (Red for Emergency-5, Yellow for Moderate-3, Blue for Low-1) so staff can instantly identify critical patients.
*   **Responsiveness:** The entire application is built with Bootstrap 5, ensuring it works perfectly on mobile phones (for patients) and desktop screens (for staff and admins).
*   **User Feedback:** We included loading spinners on buttons and confirmation pop-ups (e.g., "Are you sure you want to call this patient?") to prevent accidental clicks.

## 2. Database Design (ER Diagram)
*   **Structure:** The system uses a relational database with 8 tables (`users`, `patients`, `services`, `tokens`, `ai_actions`, `overrides`, `notifications`, `mcp_logs`).
*   **Relationships:** A user can have a patient profile. A patient can have multiple tokens. Every AI action and staff override is linked to a specific token using Foreign Keys.

*(Insert your ER Diagram image from dbdiagram.io here)*

## 3. User Flow & System Architecture
*   **Patient Flow:** Patient logs in → Enters symptoms → Gemini AI asks follow-up questions → AI calculates Urgency (1-5) → Token is generated → Patient sees live queue position.
*   **Staff Flow:** Staff logs in → Views prioritized queue → Clicks "Call" (AJAX notification sent to patient) → Clicks "Done" to clear the queue.
*   **Admin Flow:** Admin logs in → Views analytics (Chart.js) → Manages Staff accounts and Clinic Services → Exports CSV reports.

## 4. Key Technical Design Decisions
1.  **Hybrid AI Fallback:** We built a rule-based engine (`UrgencyScorer.php`) as a fallback. If the Gemini API fails or times out, the system still works and triages patients safely.
2.  **Privacy-First Public Screen:** The public waiting room display (`serving.php`) does not show patient names. The SQL query is restricted to only fetch `token_number` and `room` to ensure medical confidentiality.
3.  **Tool Calling (MCP):** The AI does not write directly to the database. It uses a secure `MCP_Server.php` to execute approved functions, preventing SQL injection from AI hallucination.