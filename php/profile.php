<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.html");
    exit();
}

$userId = $_SESSION['user_id'];

// Get user data
try {
    $usersCollection = getUsersCollection();
    $user_id = new MongoDB\BSON\ObjectId($userId);
    $user = $usersCollection->findOne(['_id' => $user_id]);
    
    if (!$user) {
        session_destroy();
        header("Location: ../login.html");
        exit();
    }
    
    // Convert to array if it's a BSONDocument
    if ($user instanceof MongoDB\Model\BSONDocument) {
        $user = iterator_to_array($user);
    }
    
} catch (Exception $e) {
    die("Error fetching profile: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Professional System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            margin: 0;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .landscape-container {
            width: 95vw;
            max-width: 1400px;
            height: 85vh;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            display: flex;
            overflow: hidden;
        }
        
        .profile-sidebar {
            width: 300px;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 30px;
            display: flex;
            flex-direction: column;
        }
        
        .profile-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2em;
            font-weight: bold;
            margin: 0 auto 20px auto;
            border: 3px solid white;
        }
        
        .user-name {
            text-align: center;
            font-size: 1.4em;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .user-email {
            text-align: center;
            opacity: 0.8;
            font-size: 0.9em;
            margin-bottom: 30px;
        }
        
        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0;
        }
        
        .nav-menu li {
            margin-bottom: 10px;
        }
        
        .nav-menu a {
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 5px;
            display: block;
            transition: background 0.3s;
        }
        
        .nav-menu a:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .nav-menu a.active {
            background: rgba(255,255,255,0.2);
            border-left: 3px solid #e74c3c;
        }
        
        .profile-stats {
            margin-top: auto;
            background: rgba(255,255,255,0.1);
            padding: 15px;
            border-radius: 8px;
        }
        
        .stats-item {
            margin-bottom: 8px;
            font-size: 0.9em;
        }
        
        .form-grid-landscape {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .form-section-landscape {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }
        
        .form-section-landscape h3 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .full-width {
            grid-column: 1 / -1;
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            transition: transform 0.2s;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-secondary:hover {
            background: #545b62;
            color: white;
            text-decoration: none;
        }
        
        .btn-logout {
            background: #e74c3c;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: #c0392b;
            color: white;
            text-decoration: none;
        }
        
        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid #e9ecef;
        }
        
        .profile-header h2 {
            margin: 0;
            color: #2c3e50;
        }
        
        .header-actions {
            display: flex;
            gap: 10px;
        }
        
        /* Compact form styling */
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
            font-size: 0.9em;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 2px solid #e1e5ee;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        /* Progress bar */
        .progress-bar {
            background: #e9ecef;
            border-radius: 10px;
            height: 6px;
            margin: 5px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s ease;
        }
    </style>
</head>
<body>
    <div class="landscape-container">
        <!-- Sidebar -->
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <?php 
                $initial = isset($user['username']) ? strtoupper(substr($user['username'], 0, 1)) : 
                          (isset($user['email']) ? strtoupper(substr($user['email'], 0, 1)) : 'U');
                echo $initial;
                ?>
            </div>
            
            <div class="user-name">
                <?php echo isset($user['username']) ? htmlspecialchars($user['username']) : 'User'; ?>
            </div>
            
            <div class="user-email">
                <?php echo htmlspecialchars($user['email']); ?>
            </div>
            
            <ul class="nav-menu">
                <li><a href="#" class="active">📝 Edit Profile</a></li>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="change_password.php">🔒 Change Password</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
            
            <div class="profile-stats">
                <div class="stats-item">
                    <strong>Member since:</strong><br>
                    <?php 
                    if (isset($user['created_at'])) {
                        $createdAt = $user['created_at']->toDateTime();
                        echo $createdAt->format('M j, Y');
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </div>
                
                <div class="stats-item">
                    <strong>Profile Complete:</strong>
                    <?php
                    $fields = ['username', 'age', 'gender', 'qualification', 'phone', 'address', 'dob', 'comments'];
                    $completed = 0;
                    foreach ($fields as $field) {
                        if (isset($user[$field]) && !empty($user[$field])) {
                            $completed++;
                        }
                    }
                    $percentage = round(($completed / count($fields)) * 100);
                    echo $percentage . '%';
                    ?>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: <?php echo $percentage; ?>%"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="profile-content">
            <div class="profile-header">
                <h2>Edit Profile</h2>
                <div class="header-actions">
                    <a href="dashboard.php" class="btn-secondary">Dashboard</a>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>
            
            <?php if (isset($_GET['update']) && $_GET['update'] === 'success'): ?>
                <div class="success-message">✅ Profile updated successfully!</div>
            <?php endif; ?>
            
            <form id="profileForm" action="update_profile.php" method="POST">
                <div class="form-grid-landscape">
                    <!-- Personal Information -->
                    <div class="form-section-landscape">
                        <h3>Personal Information</h3>
                        
                        <div class="form-group">
                            <label for="username">Username *</label>
                            <input type="text" id="username" name="username" 
                                   value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" 
                                   required placeholder="Enter username">
                        </div>
                        
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age" 
                                   value="<?php echo htmlspecialchars($user['age'] ?? ''); ?>" 
                                   min="1" max="120" placeholder="Your age">
                        </div>
                        
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <input type="date" id="dob" name="dob" 
                                   value="<?php echo htmlspecialchars($user['dob'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <!-- Contact Information -->
                    <div class="form-section-landscape">
                        <h3>Contact Information</h3>
                        
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                   pattern="[0-9]{10}" placeholder="10-digit number">
                        </div>
                        
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male" <?php echo (isset($user['gender']) && $user['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                <option value="Female" <?php echo (isset($user['gender']) && $user['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                <option value="Other" <?php echo (isset($user['gender']) && $user['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Education & Address -->
                    <div class="form-section-landscape">
                        <h3>Education & Qualification</h3>
                        
                        <div class="form-group">
                            <label for="qualification">Qualification</label>
                            <select id="qualification" name="qualification">
                                <option value="">Select Qualification</option>
                                <option value="High School" <?php echo (isset($user['qualification']) && $user['qualification'] == 'High School') ? 'selected' : ''; ?>>High School</option>
                                <option value="Diploma" <?php echo (isset($user['qualification']) && $user['qualification'] == 'Diploma') ? 'selected' : ''; ?>>Diploma</option>
                                <option value="Bachelor's Degree" <?php echo (isset($user['qualification']) && $user['qualification'] == 'Bachelor\'s Degree') ? 'selected' : ''; ?>>Bachelor's Degree</option>
                                <option value="Master's Degree" <?php echo (isset($user['qualification']) && $user['qualification'] == 'Master\'s Degree') ? 'selected' : ''; ?>>Master's Degree</option>
                                <option value="PhD" <?php echo (isset($user['qualification']) && $user['qualification'] == 'PhD') ? 'selected' : ''; ?>>PhD</option>
                                <option value="Other" <?php echo (isset($user['qualification']) && $user['qualification'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Full Width Sections -->
                    <div class="form-section-landscape full-width">
                        <h3>Address</h3>
                        <div class="form-group">
                            <textarea id="address" name="address" rows="3" 
                                      placeholder="Enter your complete address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-section-landscape full-width">
                        <h3>Comments / Bio</h3>
                        <div class="form-group">
                            <textarea id="comments" name="comments" rows="4" 
                                      placeholder="Tell us about yourself, your interests, or any additional information"><?php echo htmlspecialchars($user['comments'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-primary">Update Profile</button>
                    <a href="dashboard.php" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    
    <script src="../js/script.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Age calculation from DOB
            const dobInput = document.getElementById('dob');
            const ageInput = document.getElementById('age');
            
            if (dobInput && ageInput) {
                dobInput.addEventListener('change', function() {
                    if (this.value) {
                        const birthDate = new Date(this.value);
                        const today = new Date();
                        let age = today.getFullYear() - birthDate.getFullYear();
                        const monthDiff = today.getMonth() - birthDate.getMonth();
                        
                        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                            age--;
                        }
                        
                        ageInput.value = age;
                    }
                });
            }

            // Form validation
            const profileForm = document.getElementById('profileForm');
            if (profileForm) {
                profileForm.addEventListener('submit', function(e) {
                    const username = document.getElementById('username').value;
                    const phone = document.getElementById('phone').value;
                    const age = document.getElementById('age').value;
                    
                    // Username validation
                    if (username.length < 2) {
                        e.preventDefault();
                        alert('Username must be at least 2 characters long');
                        return false;
                    }
                    
                    // Phone validation
                    if (phone && !/^\d{10}$/.test(phone)) {
                        e.preventDefault();
                        alert('Please enter a valid 10-digit phone number');
                        return false;
                    }
                    
                    // Age validation
                    if (age && (age < 1 || age > 120)) {
                        e.preventDefault();
                        alert('Please enter a valid age (1-120)');
                        return false;
                    }
                    
                    return true;
                });
            }
        });
    </script>
</body>
</html>