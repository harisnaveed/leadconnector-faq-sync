# leadconnector-faq-sync ⚡

An end-to-end PHP & Web toolkit for managing, parsing, downloading, uploading, and visualizing GoHighLevel (LeadConnector) Knowledge Base FAQs.

---

## 💻 Tech Stack

- **PHP 8.x** (CLI Scripting & cURL REST API Integrations)
- **HTML5 & Vanilla CSS3** (Modern Dark Mode & Glassmorphism Design System)
- **Vanilla JavaScript (ES6+)** (Real-time Filtering, DOM Manipulation, Clipboard API)
- **GoHighLevel / LeadConnector REST API v3** (`https://services.leadconnectorhq.com`)
- **JSON & CSV** Data Structures

---

## 📥 How to Clone This Repository

Run these commands in your **Terminal / Command Prompt / PowerShell / Git Bash**:

```bash
git clone https://github.com/harisnaveed/leadconnector-faq-sync.git
cd leadconnector-faq-sync
```

---

## 📁 Directory & File Overview

| File | Description |
| :--- | :--- |
| **`data.csv`** | Source CSV file containing device model repair pricing. |
| **`generate_faqs_from_file.php`** | PHP CLI script that parses `data.csv` and outputs `faqs.json`. |
| **`faqs.json`** | Generated array of clean Question & Answer objects. |
| **`get_faqs.php`** | Interactive CLI script to download existing FAQs from GHL LeadConnector API. |
| **`post_faqs.php`** | Interactive CLI script to upload `faqs.json` into GHL Knowledge Base. |
| **`index.php`** | Interactive Web Visualizer Dashboard to search, filter, and inspect FAQs. |
| **`.gitignore`** | Git configuration file ignoring temporary backup files (`old_faqs_*.json`). |
| **`README.md`** | Complete project documentation. |

---

## 🚀 How to Run (CLI Terminal Usage)

You can run these scripts in your **Terminal**, **Command Prompt (cmd)**, **PowerShell**, or **Git Bash** on your computer.

### 1. Generate `faqs.json` from `data.csv`
```bash
php generate_faqs_from_file.php
```

### 2. Download Existing FAQs from GoHighLevel
Run interactively:
```bash
php get_faqs.php
```
The terminal will prompt you to enter:
- **Knowledge Base ID**
- **Location ID**
- **Authorization Bearer Token**

Or pass parameters directly on the command line:
```bash
php get_faqs.php <knowledgeBaseId> <locationId> <token>
```
*Output*: Saves a timestamped backup file like `old_faqs_08-13-2026_03-23-52_AM_count_181.json`.

### 3. Upload `faqs.json` to GoHighLevel Knowledge Base
Run interactively:
```bash
php post_faqs.php
```
Or pass parameters directly on the command line:
```bash
php post_faqs.php <knowledgeBaseId> <locationId> <token>
```

---

## 🌐 Web Visualizer Dashboard

To visually inspect, search, filter, or copy FAQs:
1. Place the project folder inside your local web server root (e.g. `c:\xampp\htdocs\leadconnector-faq-sync\`).
2. Open your browser and navigate to:
   ```text
   http://localhost/leadconnector-faq-sync/index.php
   ```

Features:
- **Live Instant Search**: Filter by model name or repair service.
- **Category Tabs**: Filter by iPhones, Samsung, Pixel, Moto, iPads, Consoles.
- **1-Click Copy**: Copy individual Q&A pairs or the complete JSON array.

---

## 📄 License

MIT License
