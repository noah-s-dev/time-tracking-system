-- Demo Data for Time Tracking System
-- This file contains sample data for testing and demonstration purposes

USE time_tracker;

-- Clear existing demo data (if any)
DELETE FROM time_entries WHERE user_id IN (SELECT id FROM users WHERE username LIKE 'demo_%' OR username IN ('john_doe', 'jane_smith', 'mike_wilson'));
DELETE FROM users WHERE username LIKE 'demo_%' OR username IN ('john_doe', 'jane_smith', 'mike_wilson');

-- Insert demo users with different roles
-- All users have password: 'password'
INSERT INTO users (username, email, password_hash, first_name, last_name) VALUES
('john_doe', 'john.doe@company.com', '$2y$10$rJDHkP176Nu0JwAobzgdAuWrgIogf.tq.k1gaLvoxOHl7ldi0vRIG', 'John', 'Doe'), -- password: 'password'
('jane_smith', 'jane.smith@company.com', '$2y$10$rJDHkP176Nu0JwAobzgdAuWrgIogf.tq.k1gaLvoxOHl7ldi0vRIG', 'Jane', 'Smith'), -- password: 'password'
('mike_wilson', 'mike.wilson@company.com', '$2y$10$rJDHkP176Nu0JwAobzgdAuWrgIogf.tq.k1gaLvoxOHl7ldi0vRIG', 'Mike', 'Wilson'), -- password: 'password'
('demo_user', 'demo@example.com', '$2y$10$rJDHkP176Nu0JwAobzgdAuWrgIogf.tq.k1gaLvoxOHl7ldi0vRIG', 'Demo', 'User'); -- password: 'password'

-- John Doe's time entries (Software Developer)
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
-- Week 1 - January 2024
((SELECT id FROM users WHERE username = 'john_doe'), 'Database Schema Design', 'E-commerce Platform', '2024-01-15', '09:00:00', '11:30:00', 'Designed user authentication and product catalog tables'),
((SELECT id FROM users WHERE username = 'john_doe'), 'API Development', 'E-commerce Platform', '2024-01-15', '13:00:00', '17:00:00', 'Built RESTful APIs for product management'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Code Review', 'Mobile App', '2024-01-16', '10:00:00', '12:00:00', 'Reviewed pull requests for user interface components'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Bug Fixes', 'E-commerce Platform', '2024-01-16', '14:00:00', '16:30:00', 'Fixed payment processing issues'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Team Meeting', 'General', '2024-01-17', '09:00:00', '10:00:00', 'Weekly sprint planning and status updates'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Frontend Development', 'E-commerce Platform', '2024-01-17', '10:30:00', '17:00:00', 'Implemented shopping cart functionality'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Testing', 'E-commerce Platform', '2024-01-18', '09:00:00', '12:00:00', 'Unit testing for payment module'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Documentation', 'E-commerce Platform', '2024-01-18', '13:00:00', '15:00:00', 'Updated API documentation'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Deployment', 'E-commerce Platform', '2024-01-19', '14:00:00', '16:00:00', 'Deployed to staging environment'),

-- Week 2 - January 2024
((SELECT id FROM users WHERE username = 'john_doe'), 'Performance Optimization', 'E-commerce Platform', '2024-01-22', '09:00:00', '11:00:00', 'Optimized database queries for better performance'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Security Audit', 'E-commerce Platform', '2024-01-22', '13:00:00', '16:00:00', 'Conducted security review and implemented fixes'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Client Meeting', 'Mobile App', '2024-01-23', '10:00:00', '11:30:00', 'Discussed new feature requirements'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Feature Development', 'Mobile App', '2024-01-23', '13:00:00', '17:00:00', 'Implemented push notification system'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Code Review', 'E-commerce Platform', '2024-01-24', '09:00:00', '11:00:00', 'Reviewed security updates'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Testing', 'Mobile App', '2024-01-24', '13:00:00', '16:00:00', 'Integration testing for notifications'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Documentation', 'Mobile App', '2024-01-25', '09:00:00', '12:00:00', 'Updated technical documentation'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Bug Fixes', 'E-commerce Platform', '2024-01-25', '13:00:00', '17:00:00', 'Fixed checkout process issues'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Team Retrospective', 'General', '2024-01-26', '14:00:00', '15:30:00', 'Sprint retrospective and planning for next sprint');

-- Jane Smith's time entries (Project Manager)
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
-- Week 1 - January 2024
((SELECT id FROM users WHERE username = 'jane_smith'), 'Project Planning', 'E-commerce Platform', '2024-01-15', '09:00:00', '11:00:00', 'Created project timeline and resource allocation'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Stakeholder Meeting', 'E-commerce Platform', '2024-01-15', '14:00:00', '15:30:00', 'Presented project status to stakeholders'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Risk Assessment', 'Mobile App', '2024-01-16', '10:00:00', '12:00:00', 'Identified potential risks and mitigation strategies'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Team Coordination', 'General', '2024-01-16', '13:00:00', '16:00:00', 'Coordinated between development and design teams'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Budget Review', 'E-commerce Platform', '2024-01-17', '09:00:00', '11:00:00', 'Reviewed project budget and resource costs'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Client Communication', 'Mobile App', '2024-01-17', '14:00:00', '16:00:00', 'Regular client status update and feedback collection'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Quality Assurance', 'E-commerce Platform', '2024-01-18', '09:00:00', '12:00:00', 'Reviewed deliverables and quality standards'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Documentation Review', 'General', '2024-01-18', '13:00:00', '15:00:00', 'Reviewed project documentation and processes'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Team Building', 'General', '2024-01-19', '14:00:00', '16:00:00', 'Team building activities and skill development'),

-- Week 2 - January 2024
((SELECT id FROM users WHERE username = 'jane_smith'), 'Sprint Planning', 'E-commerce Platform', '2024-01-22', '09:00:00', '11:00:00', 'Planned next sprint tasks and priorities'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Performance Review', 'General', '2024-01-22', '13:00:00', '16:00:00', 'Conducted team performance reviews'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Resource Allocation', 'Mobile App', '2024-01-23', '10:00:00', '12:00:00', 'Allocated resources for new features'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Stakeholder Update', 'E-commerce Platform', '2024-01-23', '14:00:00', '15:30:00', 'Updated stakeholders on project progress'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Process Improvement', 'General', '2024-01-24', '09:00:00', '11:00:00', 'Analyzed and improved project processes'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Client Meeting', 'Mobile App', '2024-01-24', '13:00:00', '16:00:00', 'Discussed project scope and timeline changes'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Quality Control', 'E-commerce Platform', '2024-01-25', '09:00:00', '12:00:00', 'Quality control review and testing coordination'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Team Training', 'General', '2024-01-25', '13:00:00', '17:00:00', 'Organized training sessions for new tools'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Project Closure', 'Mobile App', '2024-01-26', '14:00:00', '16:00:00', 'Project closure activities and lessons learned');

-- Mike Wilson's time entries (UI/UX Designer)
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
-- Week 1 - January 2024
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Wireframe Design', 'E-commerce Platform', '2024-01-15', '09:00:00', '12:00:00', 'Created wireframes for product catalog pages'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'User Research', 'E-commerce Platform', '2024-01-15', '13:00:00', '16:00:00', 'Conducted user interviews and usability testing'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Prototype Development', 'Mobile App', '2024-01-16', '10:00:00', '15:00:00', 'Built interactive prototypes for mobile app'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design System', 'General', '2024-01-16', '15:30:00', '17:00:00', 'Updated design system and component library'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Visual Design', 'E-commerce Platform', '2024-01-17', '09:00:00', '12:00:00', 'Created visual designs for checkout process'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'User Testing', 'Mobile App', '2024-01-17', '13:00:00', '17:00:00', 'Conducted user testing sessions and analyzed results'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design Review', 'E-commerce Platform', '2024-01-18', '09:00:00', '11:00:00', 'Presented designs to stakeholders for feedback'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Asset Creation', 'Mobile App', '2024-01-18', '13:00:00', '16:00:00', 'Created icons and graphics for mobile app'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design Documentation', 'General', '2024-01-19', '14:00:00', '16:00:00', 'Updated design documentation and guidelines'),

-- Week 2 - January 2024
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Responsive Design', 'E-commerce Platform', '2024-01-22', '09:00:00', '12:00:00', 'Ensured responsive design across all devices'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Accessibility Review', 'Mobile App', '2024-01-22', '13:00:00', '16:00:00', 'Reviewed and improved accessibility features'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Brand Guidelines', 'General', '2024-01-23', '10:00:00', '12:00:00', 'Updated brand guidelines and style guide'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Animation Design', 'Mobile App', '2024-01-23', '14:00:00', '17:00:00', 'Designed micro-interactions and animations'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design Handoff', 'E-commerce Platform', '2024-01-24', '09:00:00', '11:00:00', 'Prepared design files for development handoff'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'User Journey Mapping', 'Mobile App', '2024-01-24', '13:00:00', '16:00:00', 'Created user journey maps and flow diagrams'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design QA', 'E-commerce Platform', '2024-01-25', '09:00:00', '12:00:00', 'Quality assurance for implemented designs'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Creative Direction', 'General', '2024-01-25', '13:00:00', '17:00:00', 'Provided creative direction for new projects'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Portfolio Update', 'General', '2024-01-26', '14:00:00', '16:00:00', 'Updated portfolio with recent project work');

-- Demo User's time entries (Sample entries for demonstration)
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
((SELECT id FROM users WHERE username = 'demo_user'), 'System Setup', 'Time Tracker', '2024-01-15', '09:00:00', '11:30:00', 'Initial system setup and configuration'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Database Design', 'Time Tracker', '2024-01-15', '13:00:00', '17:00:00', 'Designed database schema and relationships'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Frontend Development', 'Time Tracker', '2024-01-16', '10:00:00', '12:00:00', 'Created responsive HTML templates'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Backend API', 'Time Tracker', '2024-01-16', '14:00:00', '16:30:00', 'Developed RESTful APIs for time tracking'),
((SELECT id FROM users WHERE username = 'demo_user'), 'User Authentication', 'Time Tracker', '2024-01-17', '09:00:00', '12:00:00', 'Implemented user login and registration'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Testing', 'Time Tracker', '2024-01-17', '13:00:00', '17:00:00', 'Unit and integration testing'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Documentation', 'Time Tracker', '2024-01-18', '09:00:00', '11:00:00', 'Created user and technical documentation'),
((SELECT id FROM users WHERE username = 'demo_user'), 'Deployment', 'Time Tracker', '2024-01-18', '13:00:00', '15:00:00', 'Deployed to production environment'),
((SELECT id FROM users WHERE username = 'demo_user'), 'User Training', 'Time Tracker', '2024-01-19', '14:00:00', '16:00:00', 'Conducted user training sessions');

-- Additional recent entries for current month (February 2024)
INSERT INTO time_entries (user_id, task_name, project_name, entry_date, start_time, end_time, notes) VALUES
-- John Doe - Recent entries
((SELECT id FROM users WHERE username = 'john_doe'), 'Bug Fixes', 'E-commerce Platform', '2024-02-01', '09:00:00', '11:00:00', 'Fixed critical bugs in payment system'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Feature Development', 'Mobile App', '2024-02-01', '13:00:00', '17:00:00', 'Implemented user profile management'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Code Review', 'E-commerce Platform', '2024-02-02', '10:00:00', '12:00:00', 'Reviewed security updates'),
((SELECT id FROM users WHERE username = 'john_doe'), 'Performance Testing', 'Mobile App', '2024-02-02', '14:00:00', '16:00:00', 'Conducted performance testing and optimization'),

-- Jane Smith - Recent entries
((SELECT id FROM users WHERE username = 'jane_smith'), 'Project Kickoff', 'New Client Project', '2024-02-01', '09:00:00', '11:00:00', 'Kickoff meeting with new client'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Resource Planning', 'New Client Project', '2024-02-01', '13:00:00', '16:00:00', 'Planned resources for new project'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Stakeholder Meeting', 'E-commerce Platform', '2024-02-02', '10:00:00', '12:00:00', 'Monthly stakeholder update'),
((SELECT id FROM users WHERE username = 'jane_smith'), 'Team Building', 'General', '2024-02-02', '14:00:00', '16:00:00', 'Team building and skill development'),

-- Mike Wilson - Recent entries
((SELECT id FROM users WHERE username = 'mike_wilson'), 'UI Design', 'New Client Project', '2024-02-01', '09:00:00', '12:00:00', 'Created initial UI designs for new project'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'User Research', 'New Client Project', '2024-02-01', '13:00:00', '17:00:00', 'Conducted user research and interviews'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Design System Update', 'General', '2024-02-02', '10:00:00', '12:00:00', 'Updated design system components'),
((SELECT id FROM users WHERE username = 'mike_wilson'), 'Prototype Development', 'New Client Project', '2024-02-02', '14:00:00', '16:00:00', 'Built interactive prototypes');

-- Summary of demo data:
-- 4 users with different roles (Developer, Project Manager, Designer, Demo User)
-- 3 main projects: E-commerce Platform, Mobile App, New Client Project
-- Time entries spanning January and February 2024
-- Realistic task names and durations
-- Detailed notes for each entry
-- ALL USERS PASSWORD: 'password'
