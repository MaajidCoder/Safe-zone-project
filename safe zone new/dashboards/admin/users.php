<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../login.html");
    exit();
}
require_once '../../includes/db.php';
require_once 'layout.php';

// Fetch Users
$result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - SafeZone</title>
    <link rel="stylesheet" href="../../assets/css/style.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="../../assets/js/dashboard.js" defer></script>
</head>
<body>
    <div class="dashboard-container">
        <?php renderAdminSidebar('users'); ?>
        
        <main class="main-content">
            <div class="page-header">
                <div class="welcome-text">
                    <h1>Manage Users</h1>
                    <p>View and manage system accounts</p>
                </div>
                <button onclick="openCreateUserModal()" class="btn-premium">
                    <i class="fas fa-user-plus"></i> Add New User
                </button>
            </div>

            <div class="glass-card">
                <table class="glass-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td>
                                    <?php 
                                        $roleClass = 'status-investigating'; // Default Blue
                                        if($row['role'] == 'admin') $roleClass = 'status-resolved'; // Green
                                        if($row['role'] == 'authority') $roleClass = 'status-pending'; // Orange
                                    ?>
                                    <span class="status-badge <?php echo $roleClass; ?>">
                                        <?php echo ucfirst($row['role']); ?>
                                    </span>
                                    <button onclick='openEditUserModal(<?php echo json_encode($row); ?>)' class="btn-secondary" style="margin-left: 0.5rem; padding: 0.25rem 0.5rem;">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script>
    function openCreateUserModal() {
        Swal.fire({
            title: 'Create New Account',
            html: `
                <form id="createUserForm" style="text-align: left;">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" id="newFirstName" class="glass-input" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="newEmail" class="glass-input" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="newPassword" class="glass-input" required>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select id="newRole" class="glass-select">
                            <option value="member">Citizen</option>
                            <option value="authority">Authority</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: 'Create Account',
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#ef4444',
            preConfirm: () => {
                const firstName = Swal.getPopup().querySelector('#newFirstName').value;
                const email = Swal.getPopup().querySelector('#newEmail').value;
                const password = Swal.getPopup().querySelector('#newPassword').value;
                const role = Swal.getPopup().querySelector('#newRole').value;

                if (!firstName || !email || !password) {
                    Swal.showValidationMessage('Please fill all fields');
                }
                return { firstName, email, password, role };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                createAccount(result.value);
            }
        });
    }

    function openEditUserModal(user) {
        Swal.fire({
            title: 'Edit User',
            html: `
                <form id="editUserForm" style="text-align: left;">
                    <input type="hidden" id="editUserId" value="${user.id}">
                    <div class="form-group">
                        <label>First Name</label>
                        <input type="text" id="editFirstName" class="glass-input" value="${user.first_name}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="editEmail" class="glass-input" value="${user.email}" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (Optional)</label>
                        <input type="password" id="editPassword" class="glass-input" placeholder="Leave blank to keep current">
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select id="editRole" class="glass-select">
                            <option value="member" ${user.role === 'member' ? 'selected' : ''}>Citizen</option>
                            <option value="authority" ${user.role === 'authority' ? 'selected' : ''}>Authority</option>
                            <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                        </select>
                    </div>
                </form>
            `,
            showCancelButton: true,
            confirmButtonText: 'Save Changes',
            confirmButtonColor: '#3b82f6',
            cancelButtonColor: '#ef4444',
            preConfirm: () => {
                const id = Swal.getPopup().querySelector('#editUserId').value;
                const firstName = Swal.getPopup().querySelector('#editFirstName').value;
                const email = Swal.getPopup().querySelector('#editEmail').value;
                const password = Swal.getPopup().querySelector('#editPassword').value;
                const role = Swal.getPopup().querySelector('#editRole').value;

                return { id, firstName, email, password, role };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                updateAccount(result.value);
            }
        });
    }

    async function createAccount(data) {
        processAuthAction('admin_create_user', data);
    }

    async function updateAccount(data) {
        processAuthAction('admin_update_user', data);
    }

    async function processAuthAction(action, data) {
        const formData = new FormData();
        formData.append('action', action);
        for (const key in data) {
            formData.append(key, data[key]);
        }
        
        try {
            const response = await fetch('../../api/auth.php', { method: 'POST', body: formData });
            const result = await response.json();
            
            if (result.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: result.message
                }).then(() => location.reload());
            } else {
                throw new Error(result.message);
            }
        } catch (error) {
            Swal.fire({ icon: 'error', title: 'Error', text: error.message });
        }
    }
    </script>
</body>
</html>
