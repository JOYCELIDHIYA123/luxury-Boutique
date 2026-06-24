<?php
require_once "config.php";

$success = "";
$error = "";

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    if(!empty($name) && !empty($email) && !empty($message)){

        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if($stmt->execute()){
            $success = "Message sent successfully ✅";
        } else {
            $error = "Failed to send message ❌";
        }

        $stmt->close();

    } else {
        $error = "All fields are required ❗";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
body{
    background: #f5f3f0;
    font-family: 'Arial', sans-serif;
}

/* Page Title */
h1{
    font-weight: bold;
    margin-bottom: 20px;
}

/* Card Style */
.card{
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* Input Fields */
.form-control{
    height: 50px;
    border-radius: 12px;
    border: 1px solid #ddd;
    padding: 10px 15px;
    transition: 0.3s;
}

.form-control:focus{
    border-color: #000;
    box-shadow: none;
}

/* Textarea */
textarea.form-control{
    height: 140px;
    resize: none;
}

/* Button */
.btn-dark{
    background: #000;
    border: none;
    padding: 10px 25px;
    border-radius: 30px;
    transition: 0.3s;
}

.btn-dark:hover{
    background: #c59d5f;
    color: #fff;
}

/* Secondary Button */
.btn-secondary{
    border-radius: 30px;
    padding: 10px 20px;
}

/* Alert Messages */
.alert{
    border-radius: 12px;
    font-size: 14px;
}

/* Container spacing */
.container{
    max-width: 700px;
}
</style>
<body class="bg-light">

<div class="container py-5">

    <h1 class="text-center mb-4">Contact Us</h1>

    <?php if($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card p-4 shadow">

        <form method="POST">

            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Message</label>
                <textarea name="message" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-dark">
                Send Message
            </button>

            <a href="index.php" class="btn btn-secondary">
                Back Home
            </a>

        </form>

    </div>

</div>

</body>
</html>