CREATE DATABASE IF NOT EXISTS activity_registration_db;
USE activity_registration_db;

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    registration_number VARCHAR(30) NOT NULL,
    participant_name VARCHAR(100) NOT NULL,
    activity_name VARCHAR(100) NOT NULL,
    event_period VARCHAR(50) NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES ('REG-001', 'Casey Ramos', 'Basic Photography', 'November 2026', 'Registered');
INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES ('REG-002', 'Alex Santos', 'Community Dance', 'November 2026', 'Registered');
INSERT INTO registrations (registration_number, participant_name, activity_name, event_period, status) VALUES ('REG-003', 'Jamie Cruz', 'Digital Literacy', 'December 2026', 'Withdrawn');
