# Nexora Tech – SOC Monitoring & Threat Detection Lab

A hands-on cybersecurity project demonstrating SOC monitoring, network threat detection, security event analysis, and automated alerting using a vulnerable e-commerce web application and Security Onion.

## Project Overview

Nexora Tech is a PHP and MySQL-based e-commerce web application developed as part of a practical Security Operations Center (SOC) monitoring lab.

The project integrates **Security Onion, Suricata, ElastAlert, and Discord Webhooks** to monitor security events, detect suspicious activities, investigate alerts, and automate security notifications.

**Project Focus:** Web Application Security Monitoring | Network Threat Detection | SIEM Analysis | SOC Operations | Automated Alerting

## Project Objectives

- Monitor web application activity and security events.
- Detect SQL Injection and Cross-Site Scripting (XSS) attempts.
- Identify SSH brute-force activity.
- Analyze security events using Security Onion.
- Create custom Suricata detection rules.
- Configure ElastAlert for automated alerting.
- Integrate Discord Webhooks for security notifications.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Web application development |
| MySQL | Database management |
| HTML, CSS, JavaScript | Frontend development |
| Linux | Lab environment |
| Kali Linux | Authorized security testing |
| Security Onion 3.4 | Security monitoring and event analysis |
| Suricata | Network intrusion detection |
| Elastic Stack | Security event storage and analysis |
| ElastAlert | Automated alerting |
| Discord Webhooks | Alert notifications |
| Git & GitHub | Version control and project hosting |

## Lab Architecture

```text
          Kali Linux
      (Authorized Testing)
              |
              v
         Nexora Tech
      (PHP + MySQL Web App)
              |
              v
      Security Monitoring
              |
              v
        Security Onion
              |
              v
         Suricata IDS
              |
              v
       Security Events
              |
              v
          ElastAlert
              |
              v
       Discord Webhook
              |
              v
       Alert Notification
```

## Security Detection Use Cases

### 1. SQL Injection Detection

- Created a custom Suricata detection rule for SQL Injection activity.
- Monitored suspicious web requests.
- Analyzed generated security events.
- Forwarded matching alerts to Discord using ElastAlert.

**SQL Injection Detection Evidence**

![SQL Injection Detection](screenshots/03-sqli-detection/sqli-detection.jpg)

**Custom Suricata SQL Injection Rule**

![Suricata SQLi Rule](screenshots/03-sqli-detection/suricata-sqli-rule.jpg)

**SQL Injection Discord Alert**

![SQLi Discord Alert](screenshots/03-sqli-detection/sqli-discord-alert.jpg)

### 2. Cross-Site Scripting (XSS) Detection

- Created a custom Suricata rule to identify XSS-related traffic.
- Monitored suspicious web requests.
- Investigated generated detection events.
- Verified alert notifications through Discord.

**XSS Detection Evidence**

![XSS Detection](screenshots/05-xss-detection/xss-detection.jpg)

**XSS Discord Alert**

![XSS Discord Alert](screenshots/05-xss-detection/xss-discord-alert.jpg)

### 3. SSH Brute-Force Detection

- Implemented SSH brute-force detection in the lab environment.
- Monitored suspicious SSH activity.
- Configured alert notifications through Discord.
- Investigated generated security alerts.

**SSH Detection Rule**

![SSH Detection Rule](screenshots/04-ssh-detection/suricata-ssh-rule.jpg)

**SSH Discord Alert**

![SSH Discord Alert](screenshots/04-ssh-detection/ssh-discord-alert.jpg)

## Security Onion Monitoring

Security Onion 3.4 was used as the central security monitoring platform for analyzing and investigating events generated during lab testing.

Monitoring activities included:

- Security event analysis.
- Detection dashboard monitoring.
- Alert investigation.
- Graph-based event visualization.

**Security Alert**

![Security Onion Alert](screenshots/02-security-onion/security-alert.jpg)

**Detection Dashboard – 1**

![Detection Dashboard 1](screenshots/02-security-onion/detection-dashboard-1.jpg)

**Detection Dashboard – 2**

![Detection Dashboard 2](screenshots/02-security-onion/detetcion-dashboard-2.jpg)

**Detection Graph**

![Detection Graph](screenshots/02-security-onion/detetcion-graph.jpg)

## Automated Alerting – ElastAlert & Discord

ElastAlert was configured to monitor matching security events and send automated notifications through a Discord Webhook.

The integration demonstrated notifications for:

- SQL Injection detection.
- XSS detection.
- SSH brute-force detection.

This demonstrated an automated security monitoring and alerting workflow.

## Nexora Tech Web Application

The project includes a PHP and MySQL-based e-commerce application with product listings and user interactions.

**Nexora Tech Homepage**

![Nexora Tech Homepage](screenshots/01-website/nexora-homepage.jpg)

**Product Listing Page**

![Nexora Product List](screenshots/01-website/product-list.jpg)

## Key Learning Outcomes

- Practical SOC monitoring concepts.
- SIEM and security event analysis.
- Network intrusion detection using Suricata.
- Custom detection rule development.
- SQL Injection and XSS traffic detection.
- SSH brute-force monitoring.
- Security alert investigation.
- Automated alerting with ElastAlert.
- Discord Webhook integration.
- Hands-on cybersecurity lab implementation.

## Repository Structure

```text
Nexora-Tech-SOC-Monitoring/
│
├── screenshots/
│   ├── 01-website/
│   │   ├── nexora-homepage.jpg
│   │   └── product-list.jpg
│   │
│   ├── 02-security-onion/
│   │   ├── security-alert.jpg
│   │   ├── detection-dashboard-1.jpg
│   │   ├── detection-dashboard-2.jpg
│   │   └── detection-graph.jpg
│   │
│   ├── 03-sqli-detection/
│   │   ├── suricata-sqli-rule.jpg
│   │   ├── sqli-detection.jpg
│   │   └── sqli-discord-alert.jpg
│   │
│   ├── 04-ssh-detection/
│   │   ├── suricata-ssh-rule.jpg
│   │   └── ssh-discord-alert.jpg
│   │
│   └── 05-xss-detection/
│       ├── xss-detection.jpg
│       └── xss-discord-alert.jpg
│
├── activity.php
├── admin.php
├── cart.php
├── checkout.php
├── dashboard.php
├── db.example.php
├── index.php
├── login.php
├── register.php
├── style.css
├── README.md
└── .gitignore
```
## Incident Reports
- [SSH Brute Force Detection](SSH_Brute_Force_Incident_Report.pdf)
## Disclaimer

This project is intentionally vulnerable and was developed strictly for cybersecurity education, authorized security testing, and SOC monitoring demonstrations.

- Not intended for production deployment.
- Use only in isolated lab environments or systems for which explicit authorization has been obtained.
- Database credentials, secrets, and private configuration files must never be committed to the repository.

## Author

**Akhila VK**

B.Tech Computer Science and Engineering Graduate (2026)

Aspiring SOC Analyst | Cybersecurity Enthusiast

- GitHub: [Akhila01-tech](https://github.com/Akhila01-tech)
- Project Repository: [Nexora Tech – SOC Monitoring & Threat Detection Lab](https://github.com/Akhila01-tech/Nexora-Tech-SOC-Monitoring)

---

*This project demonstrates practical learning in SOC operations, threat detection, security monitoring, and automated incident alerting.*
