<?php
require_once "../src/FormHelper.php";

$form = new FormHelper();
$msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $password = $_POST["password"] ?? "";

    $form->required("name",$name);
    $form->required("email",$email);
    $form->required("password",$password);
    $form->email("email",$email);
    $form->minLength("password",$password,6);

    if(!$form->hasErrors()){
        $msg = "form is valid thanks " . $name;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form helper demo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>form helper demo</h1>
        <a href="../index.php">back home</a>

        <?php if($msg): ?>
            <div class="success"><?php echo $msg; ?></div>
        <?php endif; ?>

        <?php if($form->hasErrors()): ?>
            <div class="errors">
                <?php foreach($form->errors as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>name</label>
            <input type="text" name="name" value="<?php echo $_POST['name'] ?? ''; ?>">

            <label>email</label>
            <input type="text" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">

            <label>password</label>
            <input type="password" name="password">

            <button type="submit">submit</button>
        </form>
    </div>
</body>
</html>
