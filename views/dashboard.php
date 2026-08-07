<?php /** @var array $contacts */ ?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin: 0; padding: 20px; }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; }
        .navbar a { margin-left: 15px; color: #333; text-decoration: none; }
        .container { max-width: 800px; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; }
        .stats { background: #e8f5e9; padding: 20px; border-radius: 8px; text-align: center; }
        .number { font-size: 48px; font-weight: bold; color: #4CAF50; }
        .recent { margin-top: 20px; }
        .recent-item { padding: 10px 0; border-bottom: 1px solid #eee; }
        .btn { display: inline-block; background: #4CAF50; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; margin-top: 10px; }
        .btn-logout { background: #f44336; }
        .btn-logout:hover { background: #d32f2f; }
    </style>
</head>
<body>
    <div class="navbar">
        <div><strong>ContactFlow</strong></div>
        <div>
            Welcome, <?php echo $_SESSION['user']['full_name']; ?>
            <a href="index.php?page=dashboard">Dashboard</a>
            <a href="index.php?page=contacts">Contacts</a>
            <a href="index.php?page=logout" class="btn btn-logout">Logout</a>
        </div>
    </div>
    
    <div class="container">
        <?php if (isset($_SESSION['success'])): ?>
            <div style="background:#c8e6c9;padding:10px;border-radius:4px;margin-bottom:20px;">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <div class="stats">
            <h3>Total Contacts</h3>
            <div class="number"><?php echo count($contacts); ?></div>
        </div>
        
        <div class="recent">
            <h3>Recent Contacts</h3>
            <?php if (empty($contacts)): ?>
                <p>No contacts yet. <a href="index.php?page=contacts&action=create">Add your first contact</a></p>
            <?php else: ?>
                <?php foreach (array_slice($contacts, 0, 5) as $contact): ?>
                    <div class="recent-item">
                        <?php echo $contact['first_name'] . ' ' . $contact['last_name']; ?> 
                        (<?php echo $contact['phone']; ?>)
                    </div>
                <?php endforeach; ?>
                <a href="index.php?page=contacts" style="color:#4CAF50;text-decoration:none;">View all contacts →</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>