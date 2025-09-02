php<?php
// db_connection.php - Database Connection File (included in others)
$host = 'localhost'; // Assuming localhost, as not specified
$dbname = 'dbyaaverj4egay';
$user = 'uaosgoziu56jm';
$pass = 'i0yvztqo0dbe';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
php<?php
// index.php - Homepage
include 'db_connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskRabbit Clone - Homepage</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background-color: #f4f4f4; color: #333; }
        header { background-color: #007bff; color: white; padding: 20px; text-align: center; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .services { display: flex; flex-wrap: wrap; justify-content: space-around; }
        .service-card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 10px; padding: 20px; width: 300px; text-align: center; }
        .service-card img { width: 100%; height: auto; border-radius: 8px; }
        .service-card h3 { color: #007bff; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        footer { background-color: #333; color: white; text-align: center; padding: 10px; margin-top: 20px; }
        @media (max-width: 768px) { .service-card { width: 100%; } }
    </style>
</head>
<body>
    <header>
        <h1>Welcome to TaskRabbit Clone</h1>
        <p>Find local services and get things done efficiently!</p>
        <button onclick="redirectTo('login.php')">Login</button>
        <button onclick="redirectTo('signup.php')">Signup</button>
    </header>
    <div class="container">
        <h2>Popular Services</h2>
        <div class="services">
            <div class="service-card">
                <img src="https://via.placeholder.com/300x200?text=Cleaning" alt="Cleaning">
                <h3>Cleaning</h3>
                <p>Get your home sparkling clean.</p>
            </div>
            <div class="service-card">
                <img src="https://via.placeholder.com/300x200?text=Furniture+Assembly" alt="Furniture Assembly">
                <h3>Furniture Assembly</h3>
                <p>Assemble your furniture hassle-free.</p>
            </div>
            <div class="service-card">
                <img src="https://via.placeholder.com/300x200?text=Handyman" alt="Handyman">
                <h3>Handyman</h3>
                <p>Fix anything around the house.</p>
            </div>
            <div class="service-card">
                <img src="https://via.placeholder.com/300x200?text=Moving+Help" alt="Moving Help">
                <h3>Moving Help</h3>
                <p>Help with packing and moving.</p>
            </div>
        </div>
        <h2>Top Freelancers</h2>
        <!-- Fetch top freelancers from DB -->
        <?php
        $stmt = $pdo->query("SELECT * FROM users WHERE role = 'freelancer' ORDER BY rating DESC LIMIT 4");
        echo '<div class="services">';
        while ($row = $stmt->fetch()) {
            echo '<div class="service-card">';
            echo '<h3>' . htmlspecialchars($row['username']) . '</h3>';
            echo '<p>Rating: ' . htmlspecialchars($row['rating']) . '</p>';
            echo '</div>';
        }
        echo '</div>';
        ?>
    </div>
    <footer>
        <p>&copy; 2025 TaskRabbit Clone</p>
    </footer>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// signup.php - User Signup
include 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password, $role]);
    echo "<script>alert('Signup successful!'); redirectTo('login.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .form-container { max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        @media (max-width: 768px) { .form-container { margin: 20px; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Signup</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" required>
                <option value="client">Client</option>
                <option value="freelancer">Freelancer</option>
            </select>
            <button type="submit">Signup</button>
        </form>
        <button onclick="redirectTo('index.php')">Back to Home</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// login.php - User Login
include 'db_connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        echo "<script>alert('Login successful!'); redirectTo('profile.php');</script>";
    } else {
        echo "<script>alert('Invalid credentials!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .form-container { max-width: 400px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        @media (max-width: 768px) { .form-container { margin: 20px; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <button onclick="redirectTo('index.php')">Back to Home</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// profile.php - User Profile Management
include 'db_connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    // Update profile
    $update_stmt = $pdo->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
    $update_stmt->execute([$username, $email, $user_id]);
    echo "<script>alert('Profile updated!'); window.location.reload();</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .profile-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        @media (max-width: 768px) { .profile-container { margin: 20px; } }
    </style>
</head>
<body>
    <div class="profile-container">
        <h2>Profile</h2>
        <form method="POST">
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            <button type="submit">Update Profile</button>
        </form>
        <button onclick="redirectTo('post_task.php')">Post a Task</button>
        <button onclick="redirectTo('browse_tasks.php')">Browse Tasks</button>
        <button onclick="redirectTo('search_taskers.php')">Search Taskers</button>
        <button onclick="redirectTo('messages.php')">Messages</button>
        <button onclick="redirectTo('index.php')">Home</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// post_task.php - Post a Task
include 'db_connection.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $budget = $_POST['budget'];
    $location = $_POST['location'];
    $category = $_POST['category'];
    $user_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, budget, location, category, status) VALUES (?, ?, ?, ?, ?, ?, 'Pending')");
    $stmt->execute([$user_id, $title, $description, $budget, $location, $category]);
    echo "<script>alert('Task posted!'); redirectTo('profile.php');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Task</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .form-container { max-width: 600px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        @media (max-width: 768px) { .form-container { margin: 20px; } }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Post a Task</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Task Title" required>
            <textarea name="description" placeholder="Description" required></textarea>
            <input type="number" name="budget" placeholder="Budget" required>
            <input type="text" name="location" placeholder="Location" required>
            <select name="category" required>
                <option value="Cleaning">Cleaning</option>
                <option value="Furniture Assembly">Furniture Assembly</option>
                <option value="Handyman">Handyman</option>
                <option value="Moving Help">Moving Help</option>
            </select>
            <button type="submit">Post Task</button>
        </form>
        <button onclick="redirectTo('profile.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
php<?php
// browse_tasks.php - Browse Tasks (for freelancers)
include 'db_connection.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer') {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

$stmt = $pdo->query("SELECT * FROM tasks WHERE status = 'Pending'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Tasks</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { max-width: 1200px; margin: 50px auto; padding: 20px; }
        .task-card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 10px 0; padding: 20px; }
        button { background-color: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        @media (max-width: 768px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Available Tasks</h2>
        <?php while ($task = $stmt->fetch()): ?>
            <div class="task-card">
                <h3><?php echo htmlspecialchars($task['title']); ?></h3>
                <p><?php echo htmlspecialchars($task['description']); ?></p>
                <p>Budget: $<?php echo htmlspecialchars($task['budget']); ?></p>
                <p>Location: <?php echo htmlspecialchars($task['location']); ?></p>
                <p>Category: <?php echo htmlspecialchars($task['category']); ?></p>
                <button onclick="applyToTask(<?php echo $task['id']; ?>)">Apply</button>
            </div>
        <?php endwhile; ?>
        <button onclick="redirectTo('profile.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
        function applyToTask(taskId) {
            // Simulate apply, in real use AJAX or form
            alert('Applied to task ' + taskId);
            // To actually apply, post to apply_task.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'apply_task.php';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'task_id';
            input.value = taskId;
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
php<?php
// apply_task.php - Apply to Task
include 'db_connection.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $task_id = $_POST['task_id'];
    $freelancer_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO applications (task_id, freelancer_id, status) VALUES (?, ?, 'Applied')");
    $stmt->execute([$task_id, $freelancer_id]);
    echo "<script>alert('Application sent!'); redirectTo('browse_tasks.php');</script>";
}
?>
<script>
    function redirectTo(page) {
        window.location.href = page;
    }
</script>
php<?php
// search_taskers.php - Search and Filter Taskers
include 'db_connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

$skill = $_GET['skill'] ?? '';
$rating = $_GET['rating'] ?? 0;
$category = $_GET['category'] ?? '';

$query = "SELECT * FROM users WHERE role = 'freelancer'";
$params = [];
if ($skill) {
    $query .= " AND skills LIKE ?";
    $params[] = "%$skill%";
}
if ($rating > 0) {
    $query .= " AND rating >= ?";
    $params[] = $rating;
}
if ($category) {
    $query .= " AND categories LIKE ?";
    $params[] = "%$category%";
}

$stmt = $pdo->prepare($query);
$stmt->execute($params);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Taskers</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { max-width: 1200px; margin: 50px auto; padding: 20px; }
        .filter-form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        input, select { padding: 10px; margin: 10px 0; }
        .tasker-card { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin: 10px 0; padding: 20px; }
        button { background-color: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #218838; }
        @media (max-width: 768px) { .container { padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Search Taskers</h2>
        <form class="filter-form" method="GET">
            <input type="text" name="skill" placeholder="Skill" value="<?php echo htmlspecialchars($skill); ?>">
            <input type="number" name="rating" placeholder="Min Rating" value="<?php echo htmlspecialchars($rating); ?>">
            <select name="category">
                <option value="">Any Category</option>
                <option value="Cleaning" <?php if($category=='Cleaning') echo 'selected'; ?>>Cleaning</option>
                <option value="Furniture Assembly" <?php if($category=='Furniture Assembly') echo 'selected'; ?>>Furniture Assembly</option>
                <option value="Handyman" <?php if($category=='Handyman') echo 'selected'; ?>>Handyman</option>
                <option value="Moving Help" <?php if($category=='Moving Help') echo 'selected'; ?>>Moving Help</option>
            </select>
            <button type="submit">Search</button>
        </form>
        <?php while ($tasker = $stmt->fetch()): ?>
            <div class="tasker-card">
                <h3><?php echo htmlspecialchars($tasker['username']); ?></h3>
                <p>Rating: <?php echo htmlspecialchars($tasker['rating']); ?></p>
                <button onclick="bookTasker(<?php echo $tasker['id']; ?>)">Book</button>
            </div>
        <?php endwhile; ?>
        <button onclick="redirectTo('profile.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
        function bookTasker(taskerId) {
            // Simulate book, post to book.php
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = 'book.php';
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'tasker_id';
            input.value = taskerId;
            form.appendChild(input);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
php<?php
// book.php - Book a Tasker (Dummy Payment)
include 'db_connection.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tasker_id = $_POST['tasker_id'];
    $client_id = $_SESSION['user_id'];
    // Assume a task_id or create one, for simplicity dummy
    // In real, link to a task
    $stmt = $pdo->prepare("INSERT INTO bookings (client_id, tasker_id, status) VALUES (?, ?, 'Booked')");
    $stmt->execute([$client_id, $tasker_id]);
    echo "<script>alert('Booked! Dummy payment processed.'); redirectTo('profile.php');</script>";
}
?>
<script>
    function redirectTo(page) {
        window.location.href = page;
    }
</script>
php<?php
// messages.php - Messaging System
include 'db_connection.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>redirectTo('login.php');</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch conversations or messages, for simplicity show form to send message
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $to_id = $_POST['to_id'];
    $message = $_POST['message'];

    $stmt = $pdo->prepare("INSERT INTO messages (from_id, to_id, message) VALUES (?, ?, ?)");
    $stmt->execute([$user_id, $to_id, $message]);
    echo "<script>alert('Message sent!');</script>";
}

// Fetch messages
$msg_stmt = $pdo->prepare("SELECT * FROM messages WHERE from_id = ? OR to_id = ? ORDER BY timestamp DESC");
$msg_stmt->execute([$user_id, $user_id]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container { max-width: 800px; margin: 50px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .message { border-bottom: 1px solid #ddd; padding: 10px; }
        form { margin-top: 20px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; }
        button { background-color: #007bff; color: white; border: none; padding: 10px; width: 100%; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        @media (max-width: 768px) { .container { margin: 20px; padding: 10px; } }
    </style>
</head>
<body>
    <div class="container">
        <h2>Messages</h2>
        <?php while ($msg = $msg_stmt->fetch()): ?>
            <div class="message">
                <p><strong>From:</strong> <?php echo $msg['from_id']; ?> <strong>To:</strong> <?php echo $msg['to_id']; ?></p>
                <p><?php echo htmlspecialchars($msg['message']); ?></p>
                <p><small><?php echo $msg['timestamp']; ?></small></p>
            </div>
        <?php endwhile; ?>
        <form method="POST">
            <input type="number" name="to_id" placeholder="Recipient ID" required>
            <textarea name="message" placeholder="Message" required></textarea>
            <button type="submit">Send</button>
        </form>
        <button onclick="redirectTo('profile.php')">Back</button>
    </div>
    <script>
        function redirectTo(page) {
            window.location.href = page;
        }
    </script>
</body>
</html>
