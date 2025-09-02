<form action="/login/public/index.php?url=edit_user" method="post">
    <input type="hidden" name="id" value="<?php echo htmlspecialchars($this->user->id); ?>">
    
    <label for="username">Usuario:</label>
    <input type="text" name="username" value="<?php echo htmlspecialchars($this->user->username); ?>">
    
    <input type="submit" value="Actualizar Usuario">
</form>