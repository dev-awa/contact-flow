<?php /** @var array $contact */ ?>
<!DOCTYPE html>
<html>
<head>
    <title>View Contact</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin: 0; padding: 20px; }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; }
        .navbar a { margin-left: 15px; color: #333; text-decoration: none; }
        .container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; }
        .detail { padding: 10px 0; border-bottom: 1px solid #eee; display: flex; }
        .label { font-weight: bold; width: 100px; }
        .btn { display: inline-block; background: #4CAF50; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; }
        .btn-secondary { background: #999; }
        .btn-edit { background: #2196F3; }
        .btn-delete { background: #f44336; }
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
        <h2>Contact Details</h2>
        <div class="detail">
            <span class="label">Full Name:</span>
            <?php echo $contact['first_name'] . ' ' . $contact['last_name']; ?>
        </div>
        <div class="detail">
            <span class="label">Phone:</span>
            <?php echo $contact['phone']; ?>
        </div>
        <div class="detail">
            <span class="label">Email:</span>
            <?php echo $contact['email'] ?? '-'; ?>
        </div>
        <div class="detail">
            <span class="label">Address:</span>
            <?php echo $contact['address'] ?? '-'; ?>
        </div>
        <div class="detail">
            <span class="label">Birthday:</span>
            <?php echo $contact['birthday'] ?? '-'; ?>
        </div>
        <div style="margin-top:20px;">
            <a href="index.php?page=contacts&action=edit&id=<?php echo $contact['id']; ?>" class="btn btn-edit">Edit</a>
            <a href="index.php?page=contacts&action=delete&id=<?php echo $contact['id']; ?>" class="btn btn-delete" onclick="return confirm('Delete?')">Delete</a>
            <a href="index.php?page=contacts" class="btn btn-secondary">Back</a>
        </div>
    </div>
</body>
</html>