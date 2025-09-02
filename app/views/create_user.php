
<!DOCTYPE html>
<html>
<head>
    <title>Crear Nuevo Usuario</title>
    <style>
        body { font-family: sans-serif; }
        .container { max-width: 400px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; }
        input[type="text"], input[type="password"] { width: 100%; padding: 10px; margin: 8px 0; box-sizing: border-box; }
        input[type="submit"] { width: 100%; padding: 10px; margin-top: 10px; text-align: center; display: block; background-color: #007bff; color: white; text-decoration: none; border: none; cursor: pointer; border-radius: 4px; }
        .back-link { display: block; text-align: center; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>
            Crear Nuevo Usuario
        </h2>

        <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form action="/login/public/index.php?url=create_user" method="post">
            <label 
            for="username">
            Usuario:
            </label><br>
            
            <input type="text" id="username" name="username" required><br>

            <label for="password">
                Contraseña:
            </label><br>

            <input type="password" id="password" name="password" required><br><br>
            <input type="submit" value="Crear Usuario">
        </form>
        <a href="/login" class="back-link">Volver al login</a>
    </div>
</body>
</html>