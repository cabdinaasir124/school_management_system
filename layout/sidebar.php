<?php
include("../Auth/auth.php");
?>
<div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
        <div id="sidebar-menu" class="sidebar-menu">
            <ul>
                <!-- Main Menu -->
                <li class="menu-title">
                    <span>Main Menu</span>
                </li>
                <li class="submenu active">
                    <a href="#"><i class="fas fa-tachometer-alt"></i> <span> Dashboard</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="../Admin/" class="active">Admin Dashboard</a></li>
                        <li><a href="teacher-dashboard.html">Teacher Dashboard</a></li>
                        <li><a href="student-dashboard.html">Student Dashboard</a></li>
                        <li><a href="parent-dashboard.html">Parent Dashboard</a></li>
                    </ul>
                </li>

                <!-- Student Management -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-user-graduate"></i> <span> Students</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="../admin/students.php">Student List</a></li>
                        <!-- <li><a href="add-student.html">Add Student</a></li> -->
                        <li><a href="student-details.php">Student Profile</a></li>
                        <li><a href="student-attendance.html">Attendance</a></li>
                        <li><a href="student-documents.html">Documents</a></li>
                    </ul>
                </li>

                <!-- Teacher Management -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-chalkboard-teacher"></i> <span> Teachers</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="../admin/teachers.php">Teacher List</a></li>
                        <!-- <li><a href="add-teacher.html">Add Teacher</a></li> -->
                        <li><a href="../Admin/teacher-details.php">Teacher Profile</a></li>
                        <li><a href="teacher-attendance.html">Attendance</a></li>
                        <li><a href="teacher-payroll.html">Payroll</a></li>
                    </ul>
                </li>

                <!-- Classes & Subjects -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-school"></i> <span> Classes & Subjects</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="../Admin/classes.php">Manage Classes</a></li>
                        <li><a href="../Admin/subjects_new.php">Manage Subjects</a></li>
                        <li><a href="../Admin/time-table.php">Time Table</a></li>
                    </ul>
                </li>

                <!-- Exams & Results -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-clipboard-list"></i> <span> Exams & Results</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="exams.html">Exam List</a></li>
                        <li><a href="add-exam.html">Add Exam</a></li>
                        <li><a href="marks-entry.html">Enter Marks</a></li>
                        <li><a href="report-cards.html">Report Cards</a></li>
                        <li><a href="results.html">Results</a></li>
                    </ul>
                </li>

                <!-- Attendance -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-calendar-check"></i> <span> Attendance</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="attendance-students.html">Student Attendance</a></li>
                        <li><a href="attendance-teachers.html">Teacher Attendance</a></li>
                        <li><a href="attendance-reports.html">Attendance Reports</a></li>
                    </ul>
                </li>

                <!-- Fees & Finance -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-file-invoice-dollar"></i> <span> Fees & Finance</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="invoices.html">Invoices</a></li>
                        <li><a href="add-invoice.html">Add Invoice</a></li>
                        <li><a href="payments.html">Payments</a></li>
                        <li><a href="pending-fees.html">Pending Fees</a></li>
                        <li><a href="finance-reports.html">Finance Reports</a></li>
                    </ul>
                </li>

                <!-- Library -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-book"></i> <span> Library</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="library.html">Books List</a></li>
                        <li><a href="add-book.html">Add Book</a></li>
                        <li><a href="borrow-return.html">Borrow/Return</a></li>
                    </ul>
                </li>

                <!-- Communication -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-envelope"></i> <span> Communication</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="messages.html">Messages</a></li>
                        <li><a href="announcements.html">Announcements</a></li>
                        <li><a href="notifications.html">Notifications</a></li>
                    </ul>
                </li>

                <!-- Parent Portal -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-users"></i> <span> Parent Portal</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="parent-view.html">Child Performance</a></li>
                        <li><a href="parent-fees.html">Fee Status</a></li>
                        <li><a href="parent-results.html">Exam Results</a></li>
                        <li><a href="parent-attendance.html">Attendance</a></li>
                    </ul>
                </li>

                <!-- Reports & Analytics -->
                <li class="submenu">
                    <a href="#"><i class="fas fa-chart-line"></i> <span> Reports & Analytics</span> <span class="menu-arrow"></span></a>
                    <ul>
                        <li><a href="student-reports.html">Student Reports</a></li>
                        <li><a href="attendance-reports.html">Attendance Reports</a></li>
                        <li><a href="finance-reports.html">Financial Reports</a></li>
                        <li><a href="teacher-reports.html">Teacher Performance</a></li>
                    </ul>
                </li>

                <!-- Settings -->
                <li>
                    <a href="../admin/settings.php"><i class="fas fa-cog"></i> <span> Settings</span></a>
                </li>
            </ul>
        </div>
    </div>
</div>
