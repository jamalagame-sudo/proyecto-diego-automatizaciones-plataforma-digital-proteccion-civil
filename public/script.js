document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault(); 

    const cedula = document.getElementById('cedula').value;
    const password = document.getElementById('password').value;
    const mensajeDiv = document.getElementById('mensaje');

    mensajeDiv.textContent = "Verificando...";
    mensajeDiv.style.color = "black";

    try {
        
        const response = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cedula, password })
        });

        const data = await response.json();

        if (data.success) {
            mensajeDiv.style.color = "green";
            mensajeDiv.textContent = `¡Bienvenido, ${data.usuario.nombre_completo}! (${data.usuario.rol})`;
        } else {
            mensajeDiv.style.color = "red";
            mensajeDiv.textContent = data.mensaje;
        }
    } catch (error) {
        mensajeDiv.style.color = "red";
        mensajeDiv.textContent = "Error al conectar con el servidor.";
    }
});