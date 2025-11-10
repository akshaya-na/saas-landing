# SaaS Landing Page with Email Verification

This project is a simple SaaS landing page that allows users to sign up with their name and email, stores their details in a database, and sends them an email verification link using PHPMailer.
Once they verify their email, the system updates their account as verified.

## Features

- Modern, responsive SaaS landing page design
- Sign-up form with front-end + back-end validation
- Email verification workflow using 
- Lead data stored securely in 
- Simple thank-you / dashboard page after verification
- Built for clean UI + smooth user experience

## Tech Stack

| Layer | Technologies Used |
|------|-------------------|
| Frontend | HTML,CSS |
| Backend | Node.js |
| Database | MongoDB |
| Email Service | Nodemailer (SMTP) |

## Project Structure

saas-landing/
├── index.html               # Landing page with signup form
├── signup.php               # Handles signup + email sending
├── verify.php               # Handles email verification
├── config.php               # Database connection setup
├── success.html             # Confirmation page after signup
│
├── css/
│   └── style.css            # Stylesheet
│
├── js/
│   └── script.js            # Frontend form validation
│
└── vendor/
    └── phpmailer/           # PHPMailer library files
