
# Fix My Bus Ride - Setup Guide

## 1. Requirements
- XAMPP (Apache and MySQL)
- Python 3.11 or compatible version
- Git (optional)

## 2. Project Setup
- Copy the project folder into `C:\xampp\htdocs\`
- Open XAMPP Control Panel.
- Start Apache and MySQL.

## 3. Database Setup
- Open `http://localhost/phpmyadmin`
- Create a database using the name configured in `app/config/database.php`.
- Import the project's SQL database file.
- Configure your local database username and password.

## 4. Python Setup
Open Git Bash or CMD inside the project folder.

Create virtual environment:

```bash
py -m venv ai/venv
```

Install required libraries:

```bash
ai/venv/Scripts/python.exe -m pip install -r requirements.txt
```

## 5. YOLO Model
- Keep the `yolov8n.pt` model inside the `ai` folder.
- The model is required for AI image detection.
- Download the official YOLOv8n model if it is not included with the project.

## 6. Run Project
- Start Apache and MySQL in XAMPP.
- Open the project in your browser:

`http://localhost/fixMyBusRide/`

## 7. AI Image Detection
- Upload an image while submitting a complaint.
- The Python YOLO model detects objects in the image.
- AI tags and priority are saved in the database.

## 8. Important
- Do not upload `ai/venv/` to GitHub.
- Configure database credentials on each laptop.
- Install Python dependencies using `requirements.txt`.
