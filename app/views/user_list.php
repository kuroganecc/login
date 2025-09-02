<!DOCTYPE html>
<html>
<head>
    <title>Lista de Usuarios</title>
</head>
<body>
    <h2>Lista de Usuarios</h2>
    <a href="/login/public/index.php">Volver al Dashboard</a> 
    <a href="/login/public/index.php?url=create_user">Crear Nuevo Usuario</a>
    <br><br>

    <input type="text" id="search-input" placeholder="Buscar usuario...">
    <div id="search-results"></div>
    <br>

    <div id="edit-form-container"></div>
    <br>

    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['id']); ?></td>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td>
                    <a href="#" class="edit-btn" data-id="<?php echo $row['id']; ?>">Editar</a> | 
                    <a href="/login/public/index.php?url=delete_user&id=<?php echo $row['id']; ?>" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('search-input');
            const searchResults = document.getElementById('search-results');
            const editFormContainer = document.getElementById('edit-form-container');
            const editButtons = document.querySelectorAll('.edit-btn');
            
            // Función para manejar la búsqueda en tiempo real
            searchInput.addEventListener('input', async (e) => {
                const query = e.target.value;
                if (query.length > 0) {
                    const response = await fetch(`/login/public/index.php?url=search_users&q=${query}`);
                    const users = await response.json();
                    
                    searchResults.innerHTML = ''; // Limpiar resultados anteriores
                    if (users.length > 0) {
                        const ul = document.createElement('ul');
                        users.forEach(user => {
                            const li = document.createElement('li');
                            li.innerHTML = `<a href="#" class="select-user" data-id="${user.id}">${user.username}</a>`;
                            ul.appendChild(li);
                        });
                        searchResults.appendChild(ul);
                    } else {
                        searchResults.innerHTML = '<p>No se encontraron usuarios.</p>';
                    }
                } else {
                    searchResults.innerHTML = '';
                }
            });

            // Función para cargar el formulario de edición dinámicamente
            const loadEditForm = async (userId) => {
                const response = await fetch(`/login/public/index.php?url=edit_user_form&id=${userId}`);
                const html = await response.text();
                editFormContainer.innerHTML = html;
            };

            // Delegación de eventos para los enlaces de "Editar" en los resultados de búsqueda
            document.addEventListener('click', (e) => {
                if (e.target.classList.contains('select-user')) {
                    e.preventDefault();
                    const userId = e.target.getAttribute('data-id');
                    loadEditForm(userId);
                    // Ocultar resultados de búsqueda después de seleccionar
                    searchResults.innerHTML = ''; 
                }
            });
        });
    </script>
</body>
<script>
    // Recuperar el mensaje de la sesión si existe
    <?php if (isset($_SESSION['message'])): ?>
        const message = "<?php echo htmlspecialchars($_SESSION['message']); ?>";
        const type = "<?php echo htmlspecialchars($_SESSION['message_type']); ?>";
        
        if (type === 'success') {
            alert(message);
        } else if (type === 'error') {
            alert(message);
        }

        // Limpiar la sesión para que el mensaje no se muestre de nuevo
        <?php unset($_SESSION['message']); unset($_SESSION['message_type']); ?>
    <?php endif; ?>
</script>
</html>