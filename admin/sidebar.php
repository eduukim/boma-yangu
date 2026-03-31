<div class="sidebar">
    <div style="text-align:center; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <h2 style="border:none; padding:0; margin:0; font-size: 1.4rem; letter-spacing: 1px;">
            BOMA <span style="color: #4caf50;">YANGU</span>
        </h2>
        <small style="font-size: 0.65rem; letter-spacing: 2px; color: #a5d6a7; font-weight: 600; text-transform: uppercase;">
            Admin Portal
        </small>
    </div>
    
    <ul>
        <li>
            <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>">
                📊 Dashboard
            </a>
        </li>
        
        <div class="sidebar-label">MANAGEMENT</div>
        <li>
            <a href="manage_users.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'manage_users.php') ? 'active' : ''; ?>">
                👥 All Users
            </a>
        </li>
        <li>
            <a href="caretakers.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'caretakers.php') ? 'active' : ''; ?>">
                👔 Caretakers
            </a>
        </li>
        <li>
            <a href="tenants.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'tenants.php') ? 'active' : ''; ?>">
                🏠 Tenants
            </a>
        </li>
        
        <div class="sidebar-label">PROPERTIES</div>
        <li>
            <a href="properties.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'properties.php') ? 'active' : ''; ?>">
                📍 View & Manage
            </a>
        </li>
        <li>
            <a href="post_property.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'post_property.php') ? 'active' : ''; ?>">
                ➕ Post Property
            </a>
        </li>
        
        <div class="sidebar-label">REPORTS</div>
        <li>
            <a href="rent_collection.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'rent_collection.php') ? 'active' : ''; ?>">
                💰 Rent Collection
            </a>
        </li>
        <li>
            <a href="damage_reports.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'damage_reports.php') ? 'active' : ''; ?>">
                🛠️ Damage Reports
            </a>
        </li>
        
        <div style="margin-top: 30px;">
            <hr style="opacity: 0.1; margin-bottom: 20px;">
            <li>
    <a href="../logout.php" style="color: #ff8a80;">🚪 Logout System</a>
</li>
        </div>
    </ul>
</div>