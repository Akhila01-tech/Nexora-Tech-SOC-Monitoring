
# Nexora Tech – SOC Monitoring & Threat Detection Lab

## Project Overview

Nexora Tech is a vulnerable e-commerce web application developed as a cybersecurity lab to demonstrate web application security testing, attack detection, security monitoring, and incident investigation.

The project integrates a vulnerable PHP application with Security Onion, Suricata, and ElastAlert to demonstrate SOC monitoring and threat detection.

## Technologies Used

- PHP
- MySQL
- HTML and CSS
- Linux / Ubuntu
- Kali Linux
- Security Onion
- Suricata IDS
- ElastAlert
- Discord Webhooks
- Git and GitHub

## Security Monitoring Features

- SQL Injection detection
- Cross-Site Scripting (XSS) detection
- SSH brute-force detection
- Custom Suricata detection rules
- Centralized security log monitoring
- ElastAlert-based alerting
- Discord security notifications
- Alert investigation and classification

## Lab Architecture

1. Nexora Tech runs as a vulnerable PHP web application.
2. Application activity is logged.
3. Logs are forwarded to Security Onion.
4. Suricata monitors network activity and detects suspicious traffic.
5. ElastAlert processes matching security events.
6. Discord receives security alerts.

## Project Structure

- `login.php` – Login functionality
- `register.php` – User registration
- `profile.php` – User profile
- `profile-sqli-lab.php` – SQL injection demonstration
- `admin.php` – Admin functionality
- `dashboard.php` – Dashboard
- `logger.php` – Activity logging
- `db.example.php` – Sample database configuration
- `style.css` – Application styling

## Learning Outcomes

- SIEM monitoring and log analysis
- Network intrusion detection
- Custom Suricata rule development
- Security alert investigation
- Web application vulnerability testing
- Incident classification

## Disclaimer

This project is intended strictly for educational purposes and authorized cybersecurity testing in an isolated lab environment.

The application intentionally contains vulnerable functionality for security testing demonstrations. Do not deploy it publicly or use real credentials or user data.


