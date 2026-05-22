<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>

<body>
    <form method="POST" action="validation.php">
        <label for="email">ادخل الايميل </label>
        <input type="email" name="email" id="email" placeholder="الايميل"><br>

        <label for="pass">ادخل كلمة المرور</label>
        <input type="password" name="password" id="pass" placeholder="كلمه المرور"><br>

        <input type="reset" value="اعاده">
        <input type="submit" value="عرض">
    </form>

</body>

</html>