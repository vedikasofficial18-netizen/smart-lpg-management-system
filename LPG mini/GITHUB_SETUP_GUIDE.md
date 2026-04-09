# GitHub Setup Guide - Smart LPG Management System

## Step-by-Step Instructions

### Step 1: Install Git (if not already installed)

**Windows:**
1. Download Git from https://git-scm.com/download/win
2. Run the installer with default settings
3. Open Command Prompt and verify: `git --version`

**Mac:**
```bash
brew install git
```

### Step 2: Create GitHub Repository

1. Go to https://github.com
2. Sign in or create an account
3. Click the "+" icon (top right) and select "New repository"
4. Fill in details:
   - **Repository name**: `smart-lpg-management-system`
   - **Description**: `Smart LPG Management System with Admin Dashboard - PHP, MySQL, Chart.js`
   - **Visibility**: Public (for portfolio)
   - **DO NOT** check "Add a README file" (we already have one)
5. Click "Create repository"

### Step 3: Initialize Git in Your Project

Open Command Prompt/Terminal and navigate to your project folder:

```bash
cd C:\xampp\htdocs\LPG mini
```

### Step 4: Configure Git

```bash
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"
```

### Step 5: Initialize Git Repository

```bash
git init
git add .
git commit -m "Initial commit - Smart LPG Management System"
```

### Step 6: Connect to GitHub

Copy the repository URL from GitHub (it looks like this):
```
https://github.com/yourusername/smart-lpg-management-system.git
```

Then run:
```bash
git remote add origin https://github.com/yourusername/smart-lpg-management-system.git
git branch -M main
git push -u origin main
```

### Step 7: Upload to GitHub

Enter your GitHub username and password when prompted.

### Step 8: Update README (Optional)

Replace the current README.md with the GitHub version:

```bash
del README.md
ren README_GITHUB.md README.md
git add README.md
git commit -m "Update README for GitHub"
git push origin main
```

## Complete Commands Summary

Copy and paste these commands one by one:

```bash
# Navigate to project folder
cd C:\xampp\htdocs\LPG mini

# Configure Git (replace with your details)
git config --global user.name "Your Name"
git config --global user.email "your.email@example.com"

# Initialize Git
git init
git add .
git commit -m "Initial commit - Smart LPG Management System"

# Add remote repository (replace yourusername)
git remote add origin https://github.com/yourusername/smart-lpg-management-system.git
git branch -M main
git push -u origin main

# Update README (optional)
del README.md
ren README_GITHUB.md README.md
git add README.md
git commit -m "Update README for GitHub"
git push origin main
```

## What Will Be Uploaded

The following files and folders will be uploaded to GitHub:

```
smart-lpg-management-system/
|
|-- .gitignore              # Git ignore file
|-- README.md               # Project documentation
|-- README_GITHUB.md        # GitHub-specific README
|-- GITHUB_SETUP_GUIDE.md   # This guide
|-- SETUP_GUIDE.md          # Setup instructions
|-- database_setup.sql      # Database schema
|-- index.php               # Login page
|-- quick_setup.php         # Database setup script
|-- test_calculator.php     # Calculator demo
|-- database_viewer.php     # Database viewer
|
|-- config/
|   |-- database.php         # Database connection
|   |-- auth.php            # Authentication functions
|
|-- php/
|   |-- auth.php            # Authentication logic
|   |-- booking.php         # Booking management
|   |-- user_management.php # User management
|
|-- pages/
|   |-- home.php            # Landing page
|   |-- user_dashboard.php  # User interface
|   |-- admin_dashboard.php # Admin interface
|
|-- css/
|   |-- style.css           # Dark theme styles
|
|-- js/
|   |-- script.js           # JavaScript functionality
```

## After Upload

1. **Visit your GitHub repository**
2. **Verify all files are uploaded**
3. **Check README displays correctly**
4. **Test the GitHub Pages (if enabled)**

## GitHub Pages (Optional)

To create a live demo:

1. Go to your repository on GitHub
2. Click "Settings"
3. Scroll down to "GitHub Pages"
4. Select "main" branch and "/docs" folder
5. Click "Save"
6. Your site will be available at: `https://yourusername.github.io/smart-lpg-management-system`

## Troubleshooting

### Error: "Authentication failed"
- Use Personal Access Token instead of password
- Create token at: GitHub Settings > Developer settings > Personal access tokens

### Error: "Permission denied"
- Make sure you have write access to the repository
- Check if repository name is correct

### Error: "SSL certificate problem"
```bash
git config --global http.sslVerify false
```

## Success!

Your Smart LPG Management System is now on GitHub! 

**Repository URL**: `https://github.com/yourusername/smart-lpg-management-system`

You can now:
- Share the link on your resume
- Show it to potential employers
- Collaborate with others
- Track changes over time

## Next Steps

1. **Update your resume** with the GitHub link
2. **Create a live demo** using GitHub Pages
3. **Add screenshots** to your README
4. **Write about the project** in your portfolio

Good luck!
