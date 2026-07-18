<?php
/**
 * Student Welfare Management System (SWMS) Mock Database Helper
 * Simulates MySQL database operations using static data arrays.
 */

class MockDB {
    
    // Get stats for Admin Dashboard
    public static function getAdminStats() {
        return [
            'total_students' => 1250,
            'active_schemes' => 5,
            'pending_applications' => 42,
            'total_disbursed' => 174500, // in USD / local currency
            'total_budget' => 300000,
            'resolved_applications' => 188
        ];
    }

    // Get stats for HOD Dashboard (Department specific)
    public static function getHODStats($dept = 'CSE') {
        $all_apps = self::getWelfareApplications();
        $dept_apps = array_filter($all_apps, function($app) use ($dept) {
            return $app['department'] === $dept;
        });

        $pending = 0;
        $resolved = 0;
        foreach ($dept_apps as $app) {
            if ($app['hod_status'] === 'Pending') {
                $pending++;
            } else {
                $resolved++;
            }
        }

        $all_grievances = self::getGrievances();
        $dept_grievances = array_filter($all_grievances, function($g) use ($dept) {
            return $g['department'] === $dept;
        });
        
        $counseling_active = 0;
        foreach ($dept_grievances as $g) {
            if ($g['status'] === 'In Progress' || $g['status'] === 'Scheduled') {
                $counseling_active++;
            }
        }

        return [
            'dept_students' => 280,
            'pending_reviews' => $pending,
            'resolved_reviews' => $resolved,
            'active_counseling' => $counseling_active
        ];
    }

    // Get Welfare Schemes List
    public static function getWelfareSchemes() {
        return [
            [
                'id' => 1,
                'name' => 'Post-Matric Tuition Fee Waiver',
                'description' => '100% tuition waiver for students from families with annual income below $2,500.',
                'eligibility' => 'Annual Income < $2,500, Min GPA: 2.5',
                'budget' => 150000,
                'disbursed' => 105000,
                'status' => 'Active',
                'applicants_count' => 124
            ],
            [
                'id' => 2,
                'name' => 'Merit-cum-Means Assistance',
                'description' => 'Financial aid supporting high-performing students who lack economic means.',
                'eligibility' => 'Min GPA: 3.5, Annual Income < $4,000',
                'budget' => 80000,
                'disbursed' => 50000,
                'status' => 'Active',
                'applicants_count' => 68
            ],
            [
                'id' => 3,
                'name' => 'Emergency Medical Grant',
                'description' => 'Immediate financial relief for sudden hospitalization or medical emergencies.',
                'eligibility' => 'Certified Medical Reports, Income Proof',
                'budget' => 25000,
                'disbursed' => 7000,
                'status' => 'Active',
                'applicants_count' => 14
            ],
            [
                'id' => 4,
                'name' => 'Specially-Abled Aid Program',
                'description' => 'Provision of assistive devices, digital accessories, and transportation stipends.',
                'eligibility' => 'Physical Disability Certificate, Enrolled Student',
                'budget' => 30000,
                'disbursed' => 12500,
                'status' => 'Active',
                'applicants_count' => 18
            ],
            [
                'id' => 5,
                'name' => 'Textbook Lending & Library Scheme',
                'description' => 'Lending complete course materials and digital library accounts for a full semester.',
                'eligibility' => 'All Departments, Priority to low income',
                'budget' => 15000,
                'disbursed' => 10000,
                'status' => 'Active',
                'applicants_count' => 85
            ]
        ];
    }

    // Get Welfare Applications
    public static function getWelfareApplications() {
        return [
            [
                'id' => 101,
                'student_name' => 'Alice Johnson',
                'roll_number' => 'CS2024045',
                'department' => 'CSE',
                'scheme_name' => 'Post-Matric Tuition Fee Waiver',
                'applied_date' => '2026-07-10',
                'income' => '$1,800 / year',
                'income_certificate' => 'income_cs045.pdf',
                'gpa' => '3.62',
                'hod_status' => 'Recommended',
                'hod_recommendation' => 'Verified student academic status and family income certificates. Recommended for immediate waiver.',
                'admin_status' => 'Pending'
            ],
            [
                'id' => 102,
                'student_name' => 'Bob Smith',
                'roll_number' => 'ME2023089',
                'department' => 'ME',
                'scheme_name' => 'Merit-cum-Means Assistance',
                'applied_date' => '2026-07-12',
                'income' => '$3,200 / year',
                'income_certificate' => 'income_me089.pdf',
                'gpa' => '3.88',
                'hod_status' => 'Pending',
                'hod_recommendation' => '',
                'admin_status' => 'Pending'
            ],
            [
                'id' => 103,
                'student_name' => 'Catherine Pierce',
                'roll_number' => 'EC2024012',
                'department' => 'ECE',
                'scheme_name' => 'Specially-Abled Aid Program',
                'applied_date' => '2026-07-09',
                'income' => '$5,000 / year',
                'income_certificate' => 'disability_ec012.pdf',
                'gpa' => '3.10',
                'hod_status' => 'Recommended',
                'hod_recommendation' => 'Student requires a tactile keyboard and motorized wheelchair support. Fully recommended.',
                'admin_status' => 'Approved'
            ],
            [
                'id' => 104,
                'student_name' => 'David Miller',
                'roll_number' => 'CS2025121',
                'department' => 'CSE',
                'scheme_name' => 'Emergency Medical Grant',
                'applied_date' => '2026-07-15',
                'income' => '$2,200 / year',
                'income_certificate' => 'medical_bill_cs121.pdf',
                'gpa' => '2.95',
                'hod_status' => 'Pending',
                'hod_recommendation' => '',
                'admin_status' => 'Pending'
            ],
            [
                'id' => 105,
                'student_name' => 'Emma Watson',
                'roll_number' => 'CE2023023',
                'department' => 'CE',
                'scheme_name' => 'Textbook Lending & Library Scheme',
                'applied_date' => '2026-07-05',
                'income' => '$4,500 / year',
                'income_certificate' => 'income_ce023.pdf',
                'gpa' => '3.42',
                'hod_status' => 'Recommended',
                'hod_recommendation' => 'Hardworking student, lacks textbook support. Recommended.',
                'admin_status' => 'Approved'
            ],
            [
                'id' => 106,
                'student_name' => 'Frank Castle',
                'roll_number' => 'IT2024101',
                'department' => 'IT',
                'scheme_name' => 'Post-Matric Tuition Fee Waiver',
                'applied_date' => '2026-07-08',
                'income' => '$3,000 / year',
                'income_certificate' => 'income_it101.pdf',
                'gpa' => '2.10',
                'hod_status' => 'Not Recommended',
                'hod_recommendation' => 'Family income exceeds criteria and GPA is below baseline.',
                'admin_status' => 'Rejected'
            ]
        ];
    }

    // Get Grievances / Counseling Requests
    public static function getGrievances() {
        return [
            [
                'id' => 301,
                'student_name' => 'George Lucas',
                'roll_number' => 'CS2025064',
                'department' => 'CSE',
                'subject' => 'Severe Stress & Exam Anxiety',
                'description' => 'Struggling with stress from academic workloads. Requested psychological counseling session.',
                'assigned_hod' => 'Dr. Alan Turing (HOD CSE)',
                'severity' => 'High',
                'status' => 'Scheduled',
                'counseling_date' => '2026-07-18 at 02:00 PM'
            ],
            [
                'id' => 302,
                'student_name' => 'Hannah Baker',
                'roll_number' => 'IT2024056',
                'department' => 'IT',
                'subject' => 'Bullying Incident / Peer Conflict',
                'description' => 'Reports persistent peer harassment in laboratories. Requires welfare intervention.',
                'assigned_hod' => 'Prof. Grace Hopper (HOD IT)',
                'severity' => 'Critical',
                'status' => 'In Progress',
                'counseling_date' => 'Under investigation'
            ],
            [
                'id' => 303,
                'student_name' => 'Ian Malcolm',
                'roll_number' => 'ME2025078',
                'department' => 'ME',
                'subject' => 'Hostel Accommodation Difficulty',
                'description' => 'Fitted with prosthetic and requests ground-floor hostel room assignment.',
                'assigned_hod' => 'Dr. Richard Feynman (HOD ME)',
                'severity' => 'Medium',
                'status' => 'Resolved',
                'counseling_date' => 'Resolved on 2026-07-12'
            ],
            [
                'id' => 304,
                'student_name' => 'Julia Roberts',
                'roll_number' => 'EC2024099',
                'department' => 'ECE',
                'subject' => 'Financial stress counseling',
                'description' => 'Student feeling overwhelmed due to delays in external scholarships. Requests mental wellness follow-up.',
                'assigned_hod' => 'Dr. John Bardeen (HOD ECE)',
                'severity' => 'Medium',
                'status' => 'Pending',
                'counseling_date' => 'Not yet scheduled'
            ]
        ];
    }

    // Get list of HODs
    public static function getHODList() {
        return [
            ['name' => 'Dr. Alan Turing', 'dept' => 'CSE', 'email' => 'turing.cse@swms.edu', 'office' => 'Block A, Rm 401', 'active_cases' => 3],
            ['name' => 'Prof. Grace Hopper', 'dept' => 'IT', 'email' => 'hopper.it@swms.edu', 'office' => 'Block A, Rm 412', 'active_cases' => 4],
            ['name' => 'Dr. John Bardeen', 'dept' => 'ECE', 'email' => 'bardeen.ece@swms.edu', 'office' => 'Block B, Rm 204', 'active_cases' => 2],
            ['name' => 'Dr. Richard Feynman', 'dept' => 'ME', 'email' => 'feynman.me@swms.edu', 'office' => 'Block C, Rm 105', 'active_cases' => 1]
        ];
    }

    // Get audit logs
    public static function getAuditLogs() {
        return [
            ['timestamp' => '2026-07-16 09:12:45', 'actor' => 'Dr. Alan Turing', 'role' => 'HOD (CSE)', 'action' => 'Recommended application #101 (Alice Johnson)'],
            ['timestamp' => '2026-07-15 15:45:00', 'actor' => 'Admin User', 'role' => 'Administrator', 'action' => 'Approved application #103 (Catherine Pierce)'],
            ['timestamp' => '2026-07-15 11:20:12', 'actor' => 'Dr. Richard Feynman', 'role' => 'HOD (ME)', 'action' => 'Resolved Grievance #303 (Ian Malcolm)'],
            ['timestamp' => '2026-07-14 16:30:22', 'actor' => 'Admin User', 'role' => 'Administrator', 'action' => 'Updated budget for Post-Matric Tuition Fee Waiver to $150,000'],
            ['timestamp' => '2026-07-13 10:05:01', 'actor' => 'Prof. Grace Hopper', 'role' => 'HOD (IT)', 'action' => 'Scheduled Grievance Counseling session for Hannah Baker']
        ];
    }

    // Get List of Students for Directory
    public static function getStudentsList() {
        return [
            ['roll_number' => 'CS2024045', 'name' => 'Alice Johnson', 'dept' => 'CSE', 'gpa' => '3.62', 'income' => '$1,800 / year', 'status' => 'Funded', 'scheme' => 'Post-Matric Tuition Fee Waiver'],
            ['roll_number' => 'ME2023089', 'name' => 'Bob Smith', 'dept' => 'ME', 'gpa' => '3.88', 'income' => '$3,200 / year', 'status' => 'Pending', 'scheme' => 'Merit-cum-Means Assistance'],
            ['roll_number' => 'EC2024012', 'name' => 'Catherine Pierce', 'dept' => 'ECE', 'gpa' => '3.10', 'income' => '$5,000 / year', 'status' => 'Funded', 'scheme' => 'Specially-Abled Aid Program'],
            ['roll_number' => 'CS2025121', 'name' => 'David Miller', 'dept' => 'CSE', 'gpa' => '2.95', 'income' => '$2,200 / year', 'status' => 'Pending', 'scheme' => 'Emergency Medical Grant'],
            ['roll_number' => 'CE2023023', 'name' => 'Emma Watson', 'dept' => 'CE', 'gpa' => '3.42', 'income' => '$4,500 / year', 'status' => 'Funded', 'scheme' => 'Textbook Lending & Library Scheme'],
            ['roll_number' => 'IT2024101', 'name' => 'Frank Castle', 'dept' => 'IT', 'gpa' => '2.10', 'income' => '$3,000 / year', 'status' => 'Rejected', 'scheme' => 'Post-Matric Tuition Fee Waiver'],
            ['roll_number' => 'CS2024002', 'name' => 'Bruce Wayne', 'dept' => 'CSE', 'gpa' => '3.95', 'income' => '$150,000 / year', 'status' => 'Not Eligible', 'scheme' => 'None'],
            ['roll_number' => 'EC2025077', 'name' => 'Diana Prince', 'dept' => 'ECE', 'gpa' => '3.85', 'income' => '$2,100 / year', 'status' => 'Funded', 'scheme' => 'Merit-cum-Means Assistance'],
            ['roll_number' => 'IT2024042', 'name' => 'Tony Stark', 'dept' => 'IT', 'gpa' => '3.75', 'income' => '$220,000 / year', 'status' => 'Not Eligible', 'scheme' => 'None'],
            ['roll_number' => 'ME2024018', 'name' => 'Clark Kent', 'dept' => 'ME', 'gpa' => '3.45', 'income' => '$1,500 / year', 'status' => 'Funded', 'scheme' => 'Post-Matric Tuition Fee Waiver']
        ];
    }

    // Get List of Faculty/Staff Advisors
    public static function getFacultyList() {
        return [
            ['name' => 'Dr. Alan Turing', 'role' => 'HOD & Academic Advisor', 'dept' => 'CSE', 'email' => 'turing.cse@swms.edu', 'office' => 'Block A, Rm 401', 'cases' => 3],
            ['name' => 'Prof. Grace Hopper', 'role' => 'HOD & Welfare Chair', 'dept' => 'IT', 'email' => 'hopper.it@swms.edu', 'office' => 'Block A, Rm 412', 'cases' => 4],
            ['name' => 'Dr. John Bardeen', 'role' => 'HOD & Committee Member', 'dept' => 'ECE', 'email' => 'bardeen.ece@swms.edu', 'office' => 'Block B, Rm 204', 'cases' => 2],
            ['name' => 'Dr. Richard Feynman', 'role' => 'HOD & Lead Counselor', 'dept' => 'ME', 'email' => 'feynman.me@swms.edu', 'office' => 'Block C, Rm 105', 'cases' => 1],
            ['name' => 'Prof. Ada Lovelace', 'role' => 'Assistant Professor & Welfare Advisor', 'dept' => 'CSE', 'email' => 'lovelace.cse@swms.edu', 'office' => 'Block A, Rm 403', 'cases' => 5],
            ['name' => 'Dr. Marie Curie', 'role' => 'Chemistry Professor & Support Officer', 'dept' => 'CE', 'email' => 'curie.chem@swms.edu', 'office' => 'Block D, Rm 302', 'cases' => 2]
        ];
    }

    // Get List of Departments
    public static function getDepartmentsList() {
        return [
            ['code' => 'CSE', 'name' => 'Computer Science & Engineering', 'hod' => 'Dr. Alan Turing', 'students' => 280, 'budget' => 150000, 'disbursed' => 105000, 'active_cases' => 3],
            ['code' => 'IT', 'name' => 'Information Technology', 'hod' => 'Prof. Grace Hopper', 'students' => 180, 'budget' => 80000, 'disbursed' => 50000, 'active_cases' => 4],
            ['code' => 'ECE', 'name' => 'Electronics & Communication Eng.', 'hod' => 'Dr. John Bardeen', 'students' => 220, 'budget' => 40000, 'disbursed' => 20000, 'active_cases' => 2],
            ['code' => 'ME', 'name' => 'Mechanical Engineering', 'hod' => 'Dr. Richard Feynman', 'students' => 240, 'budget' => 30000, 'disbursed' => 15000, 'active_cases' => 1],
            ['code' => 'CE', 'name' => 'Civil Engineering', 'hod' => 'Dr. Marie Curie', 'students' => 150, 'budget' => 20000, 'disbursed' => 10000, 'active_cases' => 1]
        ];
    }

    // Get Leave Requests for HOD Leave Approval Panel
    public static function getLeaveRequests() {
        return [
            ['id' => 401, 'student_name' => 'Alice Johnson', 'roll_number' => 'CS2024045', 'dept' => 'CSE', 'type' => 'Medical (Hospitalization)', 'duration' => '2026-07-18 to 2026-07-25 (7 days)', 'proof' => 'medical_cert_cs045.pdf', 'status' => 'Pending', 'reason' => 'Acute appendectomy recovery phase.'],
            ['id' => 402, 'student_name' => 'David Miller', 'roll_number' => 'CS2025121', 'dept' => 'CSE', 'type' => 'Emergency Travel (Family crisis)', 'duration' => '2026-07-16 to 2026-07-20 (4 days)', 'proof' => 'ticket_cs121.pdf', 'status' => 'Recommended', 'reason' => 'Sudden death in immediate family. Requires travel to hometown.'],
            ['id' => 403, 'student_name' => 'Bob Smith', 'roll_number' => 'ME2023089', 'dept' => 'ME', 'type' => 'Academic Term Extension', 'duration' => 'Extra 10 days for Project', 'proof' => 'self_declaration.pdf', 'status' => 'Pending', 'reason' => 'Working extra part-time shifts to support family; delayed lab report completion.'],
            ['id' => 404, 'student_name' => 'Frank Castle', 'roll_number' => 'IT2024101', 'dept' => 'IT', 'type' => 'Medical Leave (Physical therapy)', 'duration' => '2026-07-15 to 2026-07-17 (2 days)', 'proof' => 'therapy_schedule.pdf', 'status' => 'Approved', 'reason' => 'Post-accident physical rehabilitation sessions.']
        ];
    }

    // Get System Settings
    public static function getSystemSettings() {
        return [
            'academic_term' => 'Fall Semester 2026',
            'application_deadline' => '2026-08-15',
            'min_gpa_requirement' => '2.50',
            'global_budget_limit' => '300000',
            'notification_emails' => true,
            'auto_escalation' => false,
            'backup_db_daily' => true
        ];
    }
}

