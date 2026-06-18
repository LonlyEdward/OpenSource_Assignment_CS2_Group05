# Student IMS (Student Information Management System)

## Degree Program

Bachelor of Science in Computer Science

## Group Number

Group 05

## Project Description

Student IMS is a Student Information Management System designed for primary and secondary schools in Tanzania. The system helps schools manage student records efficiently through a simple web-based interface.

### Main Features

1. Register students.
2. Display student records.
3. Search for students using registration numbers.

## Project Overview

The project aims to improve student record management by replacing manual record keeping with a computerized system. It allows administrators to store, retrieve, and manage student information quickly and accurately.

## Installation Steps

1. Install PHP and MySQL.
2. Create a database named `student_ims`.
3. Import the `database.sql` file.
4. Configure database settings in `includes/db.php`.
5. Run the application using:

```bash
php -S localhost:8000
```

6. Open `http://localhost:8000` in a web browser.

## Technologies Used

- PHP
- MySQL
- HTML
- CSS
- JavaScript
- Git
- GitHub

## Git Commands Used

### Initialize a new Git repository

This command creates a new Git repository in the project folder and starts version control tracking.

```bash
git init
```

### Rename the default branch to main

This command renames the current branch to `main`, which is commonly used as the primary branch.

```bash
git branch -M main
```

### Add files to the staging area

This command prepares project files to be included in the next commit.

```bash
git add .
```

### Create a commit

This command saves a snapshot of the staged changes with a descriptive message.

```bash
git commit -m "Added project README documentation"
git commit -m "Added core student management functionality"
git commit -m "Added application styling"
git commit -m "Implemented client-side functionality"
git commit -m "Added database scripts and project assets"
git commit -m "Added future enhancements section"
```

### Create a new development branch

This command creates a separate branch for developing new features without affecting the main branch.

```bash
git checkout -b development
```

### Switch between branches

This command changes the current working branch.

```bash
git checkout main
git checkout development
```

### Merge changes into the main branch

This command combines changes from the development branch into the main branch.

```bash
git merge development
```

### Connect the local repository to GitHub

This command links the local repository to the remote GitHub repository.

```bash
git remote add origin <repository-url>
```

### Push changes to GitHub

This command uploads commits from the local repository to GitHub.

```bash
git push -u origin main
git push -u origin development
```

### View commit history

This command displays the project's commit history.

```bash
git log --oneline
git log --oneline --graph --all
```

## GitHub Repository Link

https://github.com/LonlyEdward/OpenSource_Assignment_CS2_Group05

## Future Improvements

- Export student records to PDF.
- Add attendance management.
- Add role-based access control.
