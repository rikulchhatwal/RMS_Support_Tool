# RMS\_Support\_Tool – Punjab State Civil Supplies Corporation Limited (PUNSUP)

## 📌 Overview

**RMS\_Support\_Tool** is a backend and reporting solution for **Punjab State Civil Supplies Corporation Limited (PUNSUP)** to manage **Wheat Procurement and Lifting Operations** during the Rabi Marketing Season (RMS).
It is built on a **legacy PHP 5.6 & MySQL 5.7** stack, optimized for Apache-based WAMP/XAMPP environments, and supports the operational workflow from **purchase centers → mandis → wheat lifting**.

The system provides:

* Wheat procurement tracking from **Purchase Centers → Mandis → Lifting**.
* Real-time reporting for operational and audit purposes.

---

## 📂 Modules & Database Structure

### **Procurement & Lifting**

* **purchase\_status** – Daily wheat procurement, lifting, arrivals, and farmer count.
* **lifting\_status** – Wheat lifted from mandis with truck details.

### **Masters**

* **mandi\_info** – Mandi details linked to purchase centers.
* **purchase\_center\_info** – Procurement center master list.

---

## ⚙️ Technology Stack

* **Backend:** PHP 5.6 (Full PHP tags, procedural style)
* **Database:** MySQL 5.7 (No window functions, compatible queries)
* **Server:** Apache (WAMP/XAMPP)
* **Frontend:** HTML, Bootstrap, minimal JavaScript
* **Reports:** TCPDF/FPDF (PDF generation), CSV Export

---

## 📜 Features

* **Real-time procurement entry** with verification.
* **Lifting status tracking** for wheat from mandi to storage points.
* **Location-linked data** for Mandis and Purchase Centers.
* **Role-based access** for district, mandi, and head office users.
* **Reports:**

  * Daily/Monthly wheat procurement
  * Lifting summaries

---

## 🔄 RMS Procurement Flow

```mermaid
flowchart LR
    PC[Purchase Center] --> Mandi[Mandi Procurement]
    Mandi -->|Daily Entry| PS[Purchase Status]
    PS --> Lifting[Lifting Status]
    Lifting --> Storage[Storage/Depot]
```

---

## 🗄 Database Relationship Diagram

```mermaid
erDiagram
    purchase_center_info ||--o{ mandi_info : "linked by pcid"
    mandi_info ||--o{ purchase_status : "linked by mid as rid"
    mandi_info ||--o{ lifting_status : "linked by mid as rid"
    purchase_status ||--o{ lifting_status : "date-wise operations"
    
    purchase_center_info {
        int pcid PK
        string pur_center
        int did
    }
    mandi_info {
        int mid PK
        string mandi_name
        int pcid FK
    }
    purchase_status {
        int id PK
        int rid FK
        decimal day_pur
        date date
    }
    lifting_status {
        int lid PK
        int rid FK
        decimal day_lif
        date date
    }
```

---

## 🚀 Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/your-org/RMS_Support_Tool.git
   ```
2. Configure database connection in **`db_connect.php`**.
3. Import SQL schema from `sql/` folder into MySQL 5.7.
4. Place the project inside Apache’s `htdocs/` or `www/` directory.
5. Access via browser:

   ```
   http://localhost/RMS_Support_Tool/
   ```

---

## 🛠 Development Notes

* All SQL queries are optimized for MySQL 5.7 (no CTEs or window functions).
* Uses **AUTO\_INCREMENT** keys for indexing.
* Enforces **unique constraints** for data integrity (e.g., mandi-date uniqueness).
* Compatible with both **district-level** and **centralized** deployments.

---

## 📄 License

This project is internal to **PUNSUP** and is not for public distribution.

