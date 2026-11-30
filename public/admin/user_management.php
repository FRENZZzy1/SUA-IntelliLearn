<?php
require_once 'assests/api/user_management_logic.php';


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Management | SUA IntelliLearn Admin</title>

<!-- Fonts & Icons -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- User Management Stylesheet -->
<link rel="stylesheet" href="../../public/admin/assests/css/user_management.css">
<style>
/* Show/hide password eye (Edit User modal) */
.pw-eye-wrap { position: relative; }
.pw-eye-wrap .form-control { padding-right: 44px; }
.pw-eye-btn { position: absolute; right: 6px; top: 50%; transform: translateY(-50%); width: 32px; height: 32px; border: none; background: none; border-radius: 8px; color: #9ca3af; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 0.9rem; transition: color 0.2s ease, background 0.2s ease; }
.pw-eye-btn:hover { color: #1a5c3a; background: rgba(26,92,58,0.08); }
.pw-eye-btn:focus-visible { outline: 2px solid #1a5c3a; outline-offset: 1px; }
</style>
</head>
<body>

<?php include '../../includes/admin_sidebar.php';
include '../../includes/admin_header.php';
    $aum_endpoint = '/public/admin/assests/api/add_user_handler.php';
$aum_endpoint = '/SUA-IntelliLearn/public/admin/assests/api/add_user_handler.php';
include 'assests/api/add_user_modal.php';
include 'assests/api/access_permissions_modal.php';

?>


<!-- Flash Messages -->
<?php if ($flash): ?>
<div class="flash-message flash-<?= $flash['type'] ?>" id="flashMessage">
    <i class="fas fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <?= clean($flash['message']) ?>
    <span class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></span>
</div>
<?php endif; ?>

<div class="main-content" id="mainContent">

    <!-- Page Header -->
    <div class="page-header">
        <div>
            <h1>User Management</h1>
            <p>Manage teacher and student accounts across St. Uriel Academy.</p>
        </div>
        <?php $canManageUsers = adminCanWrite('users'); ?>
        <?php if ($canManageUsers): ?><div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end;">
            <button class="btn-secondary" type="button" onclick="openBatchStudentImportModal()">
                <i class="fas fa-file-excel"></i> Batch Add via Excel
            </button>
            <button class="btn-secondary" type="button" onclick="exportStudentAccounts()">
                <i class="fas fa-file-export"></i> Export Student Accounts
            </button>
            <button class="btn-primary" id="newUserBtn" onclick="openAddUserModal()">
                <i class="fas fa-user-plus"></i> Add User
            </button>
        </div><?php endif; ?>
    </div>

    <!-- Quick Stats -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div>
                <div class="stat-value"><?= number_format($stats['total']) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon green"><i class="fas fa-user-graduate"></i></div>
            <div>
                <div class="stat-value"><?= number_format($stats['students']) ?></div>
                <div class="stat-label">Students</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon gold"><i class="fas fa-chalkboard-teacher"></i></div>
            <div>
                <div class="stat-value"><?= number_format($stats['teachers']) ?></div>
                <div class="stat-label">Teachers</div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon purple"><i class="fas fa-user-shield"></i></div>
            <div>
                <div class="stat-value"><?= number_format($stats['admins']) ?></div>
                <div class="stat-label">Admins</div>
            </div>
        </div>
    </div>

    <!-- Add User Panel (hidden by default) -->

    <!-- Edit User Modal -->
    <div class="modal-overlay" id="editModal" style="display:none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-pen"></i> Edit User</h2>
                <div class="close-icon" onclick="closeEditModal()"><i class="fas fa-times"></i></div>
            </div>
            <form method="POST" action="" id="editUserForm">
                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="user_id" id="editUserId">
                <input type="hidden" name="role" id="editRoleInput">
                <input type="hidden" name="permissions_json" id="editPermissionsJson" value="">

                <!-- Student & Teacher: separate name fields (matches Students / Teachers columns).
                     Admin has NO name field at all — admin table has no name columns. -->
                <div class="form-row" id="editNameRow" style="display:none;">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" name="firstname" id="editFirstname" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Last Name</label>
                        <input type="text" name="lastname" id="editLastname" class="form-control">
                    </div>
                </div>
                <div class="form-row" id="editMiddleNameRow" style="display:none;">
                    <div class="form-group">
                        <label>Middle Name</label>
                        <input type="text" name="middlename" id="editMiddlename" class="form-control">
                    </div>
                </div>

                <!-- Email: one real field for every role (no more hidden duplicate) -->
                <div class="form-row">
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" id="editEmail" class="form-control" required>
                        <small id="editTeacherEmailHint" style="display:none; color:var(--text-muted);">This is also the teacher's login username.</small>
                    </div>
                </div>

                <!-- Teacher only: department + contact (not columns on the admin table) -->
                <div class="form-row" id="editStaffMetaRow">
                    <div class="form-group">
                        <label>Department / Grade Level</label>
                        <input type="text" name="department" id="editDepartment" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="tel" name="contact" id="editContact" class="form-control" placeholder="+63 912 345 6789" data-ph-mobile="true" maxlength="16" inputmode="tel" pattern="(?:09\d{9}|\+63\s?9\d{2}\s?\d{3}\s?\d{4})" title="Use 09XXXXXXXXX or +63 9XX XXX XXXX format">
                    </div>
                </div>

                <div class="form-row" id="editTeacherOnlyFields" style="display:none;">
                    <div class="form-group">
                        <label>Employment Status</label>
                        <select name="employment_status" id="editEmploymentStatus" class="form-control">
                            <option value="">-- Select --</option>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" id="editNotes" class="form-control" placeholder="e.g. Algebra, Biology">
                    </div>
                </div>

                <!-- Admin only: access_level + position (real columns on the admin table) -->
                <div class="form-row" id="editAdminOnlyFields" style="display:none;">
                    <div class="form-group">
                        <label>Position</label>
                        <select name="position" id="editPosition" class="form-control">
                            <option value="principal">Principal</option>
                            <option value="registrar">Registrar</option>
                            <option value="it_administrator">IT Administrator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Access Level</label>
                        <select name="access_level" id="editAccessLevel" class="form-control">
                            <option value="full">Full</option>
                            <option value="limited">Limited</option>
                            <option value="read_only">Read Only</option>
                        </select>
                    </div>
                </div>

                <!-- Admin only: temporary Full access duration -->
                <div class="form-row" id="editFullDaysRow" style="display:none;">
                    <div class="form-group">
                        <label>Full Access Duration <small>(days)</small></label>
                        <input type="number" name="full_access_days" id="editFullDays" class="form-control" min="1" max="365" step="1" placeholder="e.g. 7" disabled>
                        <small id="editFullDaysHint" data-keep-hint style="display:none;margin-top:6px;color:#6b7280;font-size:.78rem;"></small>
                        <small style="display:block;margin-top:6px;color:#6b7280;font-size:.78rem;">Full access ends automatically after this many days and the account becomes Read Only. The Principal is not time-limited.</small>
                    </div>
                </div>

                <!-- Student only fields -->
                <div id="editStudentFields" style="display:none;">
                    <div class="form-row">
                        <div class="form-group">
                            <label>LRN <small>(12 digits)</small></label>
                            <input type="text" name="lrn" id="editLrn" class="form-control" placeholder="e.g. 136090100234" inputmode="numeric" maxlength="12">
                        </div>
                        <div class="form-group">
                            <label>Year Level</label>
                            <select name="year_level" id="editYearLevel" class="form-control">
                                <option value="">-- Select Year Level --</option>
                                <option value="7">Grade 7</option>
                                <option value="8">Grade 8</option>
                                <option value="9">Grade 9</option>
                                <option value="10">Grade 10</option>
                                <option value="11">Grade 11</option>
                                <option value="12">Grade 12</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Birthdate</label>
                            <input type="date" name="birthdate" id="editBirthdate" class="form-control" max="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" id="editGender" class="form-control">
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Strand</label>
                            <select name="strand" id="editStrand" class="form-control">
                                <option value="">None</option>
                                <option value="GAS">GAS</option>
                                <option value="ABM">ABM</option>
                                <option value="HUMSS">HUMSS</option>
                                <option value="TVL">TVL</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="address" id="editAddress" class="form-control">
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Guardian Name</label>
                            <input type="text" name="guardian_name" id="editGuardianName" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Guardian Contact</label>
                            <input type="tel" name="guardian_contact" id="editGuardianContact" class="form-control" placeholder="+63 912 345 6789" pattern="(?:09\d{9}|\+63\s?9\d{2}\s?\d{3}\s?\d{4})" maxlength="16" inputmode="tel" title="Use 09XXXXXXXXX or +63 9XX XXX XXXX format">
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="editStatus" class="form-control">
                            <option value="active">Active</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>New Password <small>(leave blank to keep current)</small></label>
                        <div class="pw-eye-wrap"><input type="password" name="new_password" id="editNewPassword" class="form-control" placeholder="Min 8 characters, 1 uppercase, 1 special character" minlength="8" pattern="(?=.*[A-Z])(?=.*[^A-Za-z0-9]).{8,}"><button type="button" class="pw-eye-btn" id="editPasswordEye" data-eye-for="editNewPassword" title="Show password" aria-label="Show password"><i class="fas fa-eye"></i></button></div>
                    </div>
                </div>

                <div id="teacherPasswordResetAction" style="display:none; margin-top:16px; padding:14px; border:1px solid #dbe7df; border-radius:10px;">
                    <strong style="display:block; margin-bottom:6px;">Teacher password assistance</strong>
                    <small style="display:block; color:#64748b; margin-bottom:10px;">Send a one-time password-reset link to the teacher's registered email address.</small>
                    <button type="button" class="btn-secondary" onclick="um_sendTeacherPasswordReset()"><i class="fas fa-envelope"></i> Send Password Reset Email</button>
                </div>
                <div id="studentPasswordResetAction" style="display:none; margin-top:16px; padding:14px; border:1px solid #fee2e2; border-radius:10px;">
                    <strong style="display:block; margin-bottom:6px;">Student password assistance</strong>
                    <small style="display:block; color:#64748b; margin-bottom:10px;">Reset to the account's original default password format: Lastname + birthdate (MMDDYY) + !. The student should change it after signing in.</small>
                    <button type="button" class="btn-secondary" style="border-color:#dc2626; color:#dc2626;" onclick="um_resetStudentPassword()"><i class="fas fa-key"></i> Reset to Default Password</button>
                </div>
                <div class="compose-actions">
                    <div class="right-actions" style="margin-left:auto;">
                        <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn-gold"><i class="fas fa-save"></i> Update User</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- View User Modal -->
    <div class="modal-overlay" id="viewModal" style="display:none;">
        <div class="modal-content">
            <div class="modal-header">
                <h2><i class="fas fa-eye"></i> User Profile</h2>
                <div class="close-icon" onclick="closeViewModal()"><i class="fas fa-times"></i></div>
            </div>
            <div class="view-profile" id="viewProfileContent">
                <!-- Populated by JavaScript -->
            </div>
        </div>
    </div>

    <!-- Category Tabs (Admins / Teachers / Students) -->
    <?php
        $um_tab_keep = array_filter([
            'search' => $search,
            'status' => $status_filter !== 'all' ? $status_filter : '',
            'sort'   => $sort !== 'newest' ? $sort : '',
        ], fn($v) => $v !== '');
        $um_tabs = [
            'admin'   => ['label' => 'Admins',   'icon' => 'fa-user-shield',        'count' => $stats['admins']],
            'teacher' => ['label' => 'Teachers', 'icon' => 'fa-chalkboard-teacher', 'count' => $stats['teachers']],
            'student' => ['label' => 'Students', 'icon' => 'fa-user-graduate',      'count' => $stats['students']],
        ];
    ?>
    <div class="um-tabs" id="umTabs">
        <?php foreach ($um_tabs as $tab_key => $tab): ?>
        <a href="?<?= http_build_query(array_merge(['role' => $tab_key], $um_tab_keep)) ?>"
           class="um-tab <?= $role_filter === $tab_key ? 'active' : '' ?>">
            <i class="fas <?= $tab['icon'] ?>"></i> <?= $tab['label'] ?>
            <span class="count"><?= number_format($tab['count']) ?></span>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Filter / Search Toolbar -->
    <form method="GET" action="" class="toolbar-row" id="searchForm">
        <input type="hidden" name="role" value="<?= clean($role_filter) ?>">
        <div class="search-box">
            <i class="fas fa-search"></i>
            <input type="text" name="search" placeholder="Search <?= strtolower($um_tabs[$role_filter]['label']) ?> by name or email..." 
                   value="<?= clean($search) ?>" onkeydown="if(event.key==='Enter') this.form.submit()">
        </div>
        <select name="status" class="select-filter" onchange="this.form.submit()">
            <option value="all" <?= $status_filter === 'all' ? 'selected' : '' ?>>All Status</option>
            <option value="active" <?= $status_filter === 'active' ? 'selected' : '' ?>>Active</option>
            <option value="suspended" <?= $status_filter === 'suspended' ? 'selected' : '' ?>>Suspended</option>
        </select>
        <?php if ($role_filter === 'teacher'): ?>
        <select name="department" class="select-filter" onchange="this.form.submit()">
            <option value="all" <?= $department_filter === 'all' ? 'selected' : '' ?>>All Departments</option>
            <?php foreach ($departments as $dept): ?>
            <option value="<?= clean($dept) ?>" <?= $department_filter === $dept ? 'selected' : '' ?>><?= clean($dept) ?></option>
            <?php endforeach; ?>
        </select>
        <?php endif; ?>
        <?php if ($role_filter === 'student'): ?>
        <select name="grade_level" class="select-filter" onchange="this.form.submit()">
            <option value="all" <?= $grade_level_filter === 'all' ? 'selected' : '' ?>>All Year Levels</option>
            <?php foreach ($grade_levels as $gl): ?>
            <option value="<?= clean($gl) ?>" <?= (string)$grade_level_filter === (string)$gl ? 'selected' : '' ?>>Grade <?= clean($gl) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if (in_array((string) $grade_level_filter, ['11', '12'], true)): ?>
        <select name="strand" class="select-filter" onchange="this.form.submit()" title="Filter Grade <?= clean($grade_level_filter) ?> students by strand">
            <option value="all" <?= $strand_filter === 'all' ? 'selected' : '' ?>>All Strands</option>
            <?php foreach ($strand_options as $st): ?>
            <option value="<?= clean($st) ?>" <?= $strand_filter === $st ? 'selected' : '' ?>><?= clean($st) ?></option>
            <?php endforeach; ?>
            <option value="none" <?= $strand_filter === 'none' ? 'selected' : '' ?>>No Strand</option>
        </select>
        <?php endif; ?>
        <select name="gender" class="select-filter" onchange="this.form.submit()">
            <option value="all" <?= $gender_filter === 'all' ? 'selected' : '' ?>>All Genders</option>
            <option value="Male" <?= $gender_filter === 'Male' ? 'selected' : '' ?>>Male</option>
            <option value="Female" <?= $gender_filter === 'Female' ? 'selected' : '' ?>>Female</option>
        </select>
        <?php endif; ?>
        <select name="sort" class="select-filter" onchange="this.form.submit()">
            <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Newest First</option>
            <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Oldest First</option>
            <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Name A–Z</option>
            <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Name Z–A</option>
        </select>
        <?php if (!empty($search) || $status_filter !== 'all' || $department_filter !== 'all' || $grade_level_filter !== 'all' || $gender_filter !== 'all' || $strand_filter !== 'all'): ?>
        <a href="?role=<?= clean($role_filter) ?>" class="btn-secondary" style="text-decoration:none; display:flex; align-items:center; gap:6px;">
            <i class="fas fa-times"></i> Clear Filters
        </a>
        <?php endif; ?>
    </form>

    <!-- Results Count -->
    <div class="results-info">
        Showing <?= count($users) ?> of <?= $total_users ?> user<?= $total_users !== 1 ? 's' : '' ?>
        <?= !empty($search) ? 'matching "' . clean($search) . '"' : '' ?>
    </div>

    <!-- Users List -->
    <?php if (empty($users)): ?>
    <div class="empty-state">
        <i class="fas fa-users-slash"></i>
        <h3>No users found</h3>
        <p>Try adjusting your search or filter criteria.</p>
    </div>

    <?php else: ?>
    <!-- ============== USERS TABLE VIEW (active category) ============== -->
    <div class="users-table-wrap">
        <table class="users-table">
            <thead>
                <tr>
                    <th class="th-user">User</th>
                    <th>Role</th>
                    <th>Email</th>
                    <th><?= match($role_filter) {
                        'student' => 'LRN',
                        'teacher' => 'Department',
                        default   => 'Position',
                    } ?></th>
                    <th>Status</th>
                    <th class="th-actions">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user):
                    $display_name = getDisplayName($user);
                    $role_color = getRoleColor($user['role']);
                    $status_class = getStatusClass($user['status']);
                    $status_label = getStatusLabel($user['status']);
                    $role_label = getRoleLabel($user['role']);
                    $is_pending = $user['status'] === 'inactive';

                    // Build a role-appropriate "Details" cell: LRN for students,
                    // department for teachers, position for admins.
                    if ($user['role'] === 'student') {
                        $gender_labels = ['Male' => 'Male', 'Female' => 'Female'];
                        $details_html = !empty($user['student_lrn'])
                            ? '<span class="chip"><i class="fas fa-id-card"></i> ' . clean($user['student_lrn']) . '</span>'
                            : '<span class="t-muted">No LRN</span>';
                        $details_html .= !empty($user['grade_level'])
                            ? ' <span class="chip"><i class="fas fa-layer-group"></i> Grade ' . clean($user['grade_level']) . '</span>'
                            : '';
                        $details_html .= !empty($user['strand'])
                            ? ' <span class="chip"><i class="fas fa-sitemap"></i> ' . clean($user['strand']) . '</span>'
                            : '';
                        $details_html .= !empty($user['gender'])
                            ? ' <span class="chip"><i class="fas fa-venus-mars"></i> ' . clean($gender_labels[$user['gender']] ?? ucfirst($user['gender'])) . '</span>'
                            : '';
                    } elseif ($user['role'] === 'teacher') {
                        $details_html = $user['department']
                            ? '<span class="chip"><i class="fas fa-building"></i> ' . clean($user['department']) . '</span>'
                            : '<span class="t-muted">Not assigned</span>';
                    } elseif ($user['role'] === 'admin') {
                        $position_labels = ['principal' => 'Principal', 'registrar' => 'Registrar', 'it_administrator' => 'IT Administrator'];
                        $position_text = $position_labels[$user['admin_position'] ?? ''] ?? 'IT Administrator';
                        $details_html = '<span class="chip"><i class="fas fa-user-tie"></i> ' . clean($position_text) . '</span>';
                        if (($user['admin_access_level'] ?? '') === 'full' && !empty($user['admin_full_expires'])) {
                            $dl = (int)$user['admin_full_days_left'];
                            $details_html .= ' <span class="chip" title="Full access ends ' . clean(date('M j, Y g:i A', strtotime($user['admin_full_expires']))) . '"><i class="fas fa-hourglass-half"></i> Full access: ' . $dl . ' day' . ($dl === 1 ? '' : 's') . ' left</span>';
                        }
                    } else {
                        $details_html = '<span class="t-muted">—</span>';
                    }
                ?>
                <tr class="<?= $is_pending ? 'pending' : '' ?>" data-user-id="<?= $user['id'] ?>"
                    data-fullname="<?= clean($display_name) ?>" data-email="<?= clean($user['email']) ?>"
                    data-firstname="<?= clean($user['firstname']) ?>" data-lastname="<?= clean($user['lastname']) ?>"
                    data-role="<?= $user['role'] ?>" data-status="<?= $user['status'] ?>"
                    data-department="<?= clean($user['department']) ?>" data-contact="<?= clean($user['contact'] ?? '') ?>" data-notes="<?= clean($user['notes']) ?>"
                    data-employment-status="<?= clean($user['employment_status'] ?? '') ?>"
                    data-position="<?= clean($user['admin_position'] ?? '') ?>" data-access-level="<?= clean($user['admin_access_level'] ?? '') ?>" data-admin-permissions="<?= clean($user['admin_permissions'] ?? '{}') ?>" data-full-expires="<?= clean($user['admin_full_expires'] ?? '') ?>" data-full-days-left="<?= clean($user['admin_full_days_left'] ?? '') ?>"
                    data-username="<?= clean($user['username']) ?>" data-created="<?= $user['created_at'] ?>"
                    data-lrn="<?= clean($user['student_lrn'] ?? '') ?>" data-middlename="<?= clean($user['middlename'] ?? '') ?>"
                    data-gender="<?= clean($user['gender'] ?? '') ?>"
                    data-birthdate="<?= clean($user['birthdate'] ?? '') ?>" data-address="<?= clean($user['address'] ?? '') ?>"
                    data-guardian="<?= clean($user['guardian_name'] ?? '') ?>" data-guardian-contact="<?= clean($user['guardian_contact'] ?? '') ?>" data-year-level="<?= clean($user['year_level'] ?? '') ?>" data-strand="<?= clean($user['strand'] ?? '') ?>">
                    <td data-label="User">
                        <div class="t-name-cell">
                            <div class="user-avatar-sm" style="background: <?= $role_color ?>;"><?= um_initials($display_name) ?></div>
                            <div class="t-name-block">
                                <span class="t-name"><?= clean($display_name) ?></span>
                                <span class="t-id">SUA-<?= str_pad($user['id'], 5, '0', STR_PAD_LEFT) ?></span>
                            </div>
                        </div>
                    </td>
                    <td data-label="Role">
                        <span class="badge <?= $user['role'] ?>"><?= $role_label ?></span>
                    </td>
                    <td data-label="Email">
                        <span class="t-email"><?= clean($user['email']) ?: '—' ?></span>
                    </td>
                    <td data-label="Details">
                        <?= $details_html ?>
                    </td>
                    <td data-label="Status">
                        <span class="badge <?= $status_class ?>"><?= $status_label ?></span>
                    </td>
                    <td class="td-actions" data-label="Actions">
                        <div class="t-actions">
                            <div class="icon-btn" title="View Profile" onclick="viewUser(<?= $user['id'] ?>)"><i class="fas fa-eye"></i></div>
                            <?php if ($canManageUsers): ?><div class="icon-btn" title="Edit" onclick="editUser(<?= $user['id'] ?>)"><i class="fas fa-pen"></i></div><?php endif; ?>
                            <?php if ($canManageUsers && $user['id'] != $_SESSION['user_id']): ?>
                            <?php if ($user['status'] === 'active'): ?>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Are you sure you want to suspend this user?');">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="hidden" name="action" value="suspend">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" class="icon-btn delete" title="Suspend" style="border:none; background:none; cursor:pointer;">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            <?php else: ?>
                            <form method="POST" action="" style="display:inline;" onsubmit="return confirm('Reactivate this user? They will be able to log in again.');">
                                <input type="hidden" name="csrf_token" value="<?= $csrf_token ?>">
                                <input type="hidden" name="action" value="reactivate">
                                <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                <button type="submit" class="icon-btn reactivate" title="Reactivate" style="border:none; background:none; cursor:pointer;">
                                    <i class="fas fa-rotate-left"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <!-- Pagination -->
  
    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <div class="pagination">

        <!-- First Page -->
        <?php if ($page > 1): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => 1])) ?>"
           class="page-btn" title="First Page">
            <i class="fas fa-angles-left"></i>
        </a>

        <!-- Previous Page -->
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>"
           class="page-btn" title="Previous Page">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php endif; ?>

        <!-- Page Numbers -->
        <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
           class="page-btn <?= $i === $page ? 'active' : '' ?>">
            <?= $i ?>
        </a>
        <?php endfor; ?>

        <!-- Next and Last Page -->
        <?php if ($page < $total_pages): ?>
        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>"
           class="page-btn" title="Next Page">
            <i class="fas fa-chevron-right"></i>
        </a>

        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $total_pages])) ?>"
           class="page-btn" title="Last Page">
            <i class="fas fa-angles-right"></i>
        </a>
        <?php endif; ?>

    </div>
    <?php endif; ?>


</div>

<script src="assests/js/phone_guard.js?v=<?= (int) @filemtime(__DIR__ . '/assests/js/phone_guard.js') ?>"></script>
<script src="assests/js/input_guards.js"></script>
<script src="assests/js/user_management.js?v=<?= (int) @filemtime(__DIR__ . '/assests/js/user_management.js') ?>"></script>
<script>
/* Show/hide password eye for the Edit User modal (all roles). */
(function () {
    function setEye(btn, show) {
        var input = document.getElementById(btn.getAttribute('data-eye-for'));
        if (!input) return;
        input.type = show ? 'text' : 'password';
        btn.querySelector('i').className = 'fas ' + (show ? 'fa-eye-slash' : 'fa-eye');
        var label = show ? 'Hide password' : 'Show password';
        btn.setAttribute('title', label);
        btn.setAttribute('aria-label', label);
    }
    document.querySelectorAll('.pw-eye-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-eye-for'));
            setEye(btn, input && input.type === 'password');
        });
    });
    // Always start hidden when the modal is (re)opened or the form is reset.
    window.resetEditPasswordEye = function () {
        document.querySelectorAll('.pw-eye-btn').forEach(function (b) { setEye(b, false); });
    };
    var form = document.getElementById('editUserForm');
    if (form) form.addEventListener('reset', function () { setTimeout(window.resetEditPasswordEye, 0); });
})();
</script>
<script src="assests/js/student_user_tools.js"></script>
   
</body>
</html>`