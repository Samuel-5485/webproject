-- =====================================================================
-- Sample (placeholder) data for development and testing.
--
-- TODO: replace with real school info.
-- Everything here is fake placeholder content. Names, descriptions and
-- e-mail addresses are NOT real. The department names are only the
-- examples listed in docs/PROJECT.md section 4.5 and must be confirmed
-- with the school.
--
-- Import AFTER schema.sql (phpMyAdmin -> select hhsiee_db -> Import).
-- No admin account is inserted here: create it yourself as described
-- in README.md (step 5), so no password is ever stored in this file.
-- News and events therefore have admin_id = NULL (allowed by the schema).
-- =====================================================================

USE hhsiee_db;

-- ---------------------------------------------------------------------
-- Departments (ids 1-5)
-- ---------------------------------------------------------------------
INSERT INTO departments (name, slug, description, head_name, image) VALUES
('Computer Science', 'computer-science',
 'TODO: replace with real school info. Placeholder description of the Computer Science department.',
 'TODO: Department Head Name', NULL),
('Information Technology', 'information-technology',
 'TODO: replace with real school info. Placeholder description of the Information Technology department.',
 'TODO: Department Head Name', NULL),
('Information Systems', 'information-systems',
 'TODO: replace with real school info. Placeholder description of the Information Systems department.',
 'TODO: Department Head Name', NULL),
('Software Engineering', 'software-engineering',
 'TODO: replace with real school info. Placeholder description of the Software Engineering department.',
 'TODO: Department Head Name', NULL),
('Electrical and Computer Engineering', 'electrical-and-computer-engineering',
 'TODO: replace with real school info. Placeholder description of the Electrical and Computer Engineering department.',
 'TODO: Department Head Name', NULL);

-- ---------------------------------------------------------------------
-- Staff (placeholder people; example.com addresses are reserved and fake)
-- ---------------------------------------------------------------------
INSERT INTO staff (department_id, full_name, title, email, photo) VALUES
(1, 'Placeholder Staff Member 1', 'TODO: Job Title', 'staff1@example.com', NULL),
(1, 'Placeholder Staff Member 2', 'TODO: Job Title', 'staff2@example.com', NULL),
(2, 'Placeholder Staff Member 3', 'TODO: Job Title', 'staff3@example.com', NULL),
(3, 'Placeholder Staff Member 4', 'TODO: Job Title', 'staff4@example.com', NULL),
(4, 'Placeholder Staff Member 5', 'TODO: Job Title', 'staff5@example.com', NULL),
(5, 'Placeholder Staff Member 6', 'TODO: Job Title', 'staff6@example.com', NULL);

-- ---------------------------------------------------------------------
-- News (dates are relative to the import time, so the list looks fresh)
-- ---------------------------------------------------------------------
INSERT INTO news (admin_id, title, body, image, published_at) VALUES
(NULL, 'Sample News Article 1 (placeholder)',
 'TODO: replace with real school info. This is placeholder text for a news article. It is only here so the News pages have something to show during development.',
 NULL, DATE_SUB(NOW(), INTERVAL 2 DAY)),
(NULL, 'Sample News Article 2 (placeholder)',
 'TODO: replace with real school info. This is placeholder text for a news article. It is only here so the News pages have something to show during development.',
 NULL, DATE_SUB(NOW(), INTERVAL 7 DAY)),
(NULL, 'Sample News Article 3 (placeholder)',
 'TODO: replace with real school info. This is placeholder text for a news article. It is only here so the News pages have something to show during development.',
 NULL, DATE_SUB(NOW(), INTERVAL 14 DAY)),
(NULL, 'Sample News Article 4 (placeholder)',
 'TODO: replace with real school info. This is placeholder text for a news article. It is only here so the News pages have something to show during development.',
 NULL, DATE_SUB(NOW(), INTERVAL 30 DAY));

-- ---------------------------------------------------------------------
-- Events (two upcoming, one past - relative to the import time)
-- ---------------------------------------------------------------------
INSERT INTO events (admin_id, title, description, location, event_date) VALUES
(NULL, 'Sample Upcoming Event 1 (placeholder)',
 'TODO: replace with real school info. Placeholder event description.',
 'TODO: Location', DATE_ADD(NOW(), INTERVAL 10 DAY)),
(NULL, 'Sample Upcoming Event 2 (placeholder)',
 'TODO: replace with real school info. Placeholder event description.',
 'TODO: Location', DATE_ADD(NOW(), INTERVAL 25 DAY)),
(NULL, 'Sample Past Event (placeholder)',
 'TODO: replace with real school info. Placeholder event description.',
 'TODO: Location', DATE_SUB(NOW(), INTERVAL 20 DAY));

-- ---------------------------------------------------------------------
-- One test contact message (so the admin Messages page is not empty)
-- ---------------------------------------------------------------------
INSERT INTO messages (name, email, subject, message, is_read) VALUES
('Test Visitor', 'visitor@example.com', 'Test message',
 'This is a sample contact message for testing the admin Messages page.', 0);
