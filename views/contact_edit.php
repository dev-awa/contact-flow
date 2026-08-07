<?php /** @var array $contact */ ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Contact</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; margin: 0; padding: 20px; }
        .navbar { background: white; padding: 15px 30px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); display: flex; justify-content: space-between; }
        .navbar a { margin-left: 15px; color: #333; text-decoration: none; }
        .container { max-width: 600px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        .btn { display: inline-block; background: #4CAF50; color: white; padding: 8px 16px; border-radius: 4px; text-decoration: none; border: none; cursor: pointer; }
        .btn-secondary { background: #999; }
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
        <h2>Edit Contact</h2>
        <form method="POST">
            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name" value="<?php echo $contact['first_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name" value="<?php echo $contact['last_name']; ?>" required>
            </div>
            <div class="form-group">
                <label>Phone *</label>
                <input type="text" name="phone" value="<?php echo $contact['phone']; ?>" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $contact['email']; ?>">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address"><?php echo $contact['address']; ?></textarea>
            </div>
            <div class="form-group">
                <label>Birthday</label>
                <input type="date" name="birthday" value="<?php echo $contact['birthday']; ?>">
            </div>
            <button type="submit" class="btn">Update</button>
            <a href="index.php?page=contacts" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>