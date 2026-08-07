<!DOCTYPE html>
<html>
<head>
    <title>Contacts</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin: 0; padding: 20px; }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; }
        .navbar a { margin-left: 15px; color: #333; text-decoration: none; }
        .container { max-width: 900px; margin: 30px auto; background: white; padding: 20px; border-radius: 8px; }
        .header { display: flex; justify-content: space-between; align-items: center; }
        .btn { display: inline-block; background: #4CAF50; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; }
        .btn-small { padding: 4px 10px; font-size: 12px; margin: 0 2px; }
        .btn-edit { background: #2196F3; }
        .btn-delete { background: #f44336; }
        .btn-view { background: #FF9800; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f4f4f4; padding: 10px; text-align: left; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .empty { text-align: center; padding: 40px; color: #999; }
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
        
        <div class="header">
            <h2>Contacts</h2>
            <a href="index.php?page=contacts&action=create" class="btn">+ Add Contact</a>
        </div>
        
        <?php if (empty($contacts)): ?>
            <div class="empty">No contacts found. <a href="index.php?page=contacts&action=create">Add your first contact</a></div>
        <?php else: ?>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($contacts as $contact): ?>
                    <tr>
                        <td><?php echo $contact['first_name'] . ' ' . $contact['last_name']; ?></td>
                        <td><?php echo $contact['phone']; ?></td>
                        <td><?php echo $contact['email'] ?? '-'; ?></td>
                        <td>
                            <a href="index.php?page=contacts&action=show&id=<?php echo $contact['id']; ?>" class="btn btn-small btn-view">View</a>
                            <a href="index.php?page=contacts&action=edit&id=<?php echo $contact['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                            <a href="index.php?page=contacts&action=delete&id=<?php echo $contact['id']; ?>" class="btn btn-small btn-delete" onclick="return confirm('Delete?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>