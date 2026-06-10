const express = require('express');
const mysql = require('mysql2');
const path = require('path');

const app = express();
app.use(express.json()); // Permite leer los datos del formulario

// Le decimos al servidor en la carpeta public se va a guardar todo osea el html css y js
app.use(express.static(path.join(__dirname, 'public')));

// 1. Conexión a la Base de Datos
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',      
    password: '',      
    database: 'proteccion_civil_db'
});

db.connect((err) => {
    if (err) {
        console.error('Error conectando a la base de datos:', err);
        return;
    }
    console.log('¡Conectado exitosamente a la base de datos MySQL!');
});

// 2. Ruta para el Login
app.post('/api/login', (req, res) => {
    const { cedula, password } = req.body;
    
    // Busco si existe la cédula y tambien si coincide la contraseña 
    const query = 'SELECT * FROM usuarios WHERE cedula = ? AND password = ?';
    
    db.query(query, [cedula, password], (err, results) => {
        if (err) return res.status(500).json({ error: 'Error en el servidor' });

        if (results.length > 0) {
            // ¡Login exitoso!
            res.json({ 
                success: true, 
                mensaje: 'Login exitoso', 
                usuario: results[0] 
            });
        } else {
            // Datos incorrectos
            res.json({ 
                success: false, 
                mensaje: 'Cédula o contraseña incorrectos' 
            });
        }
    });
});

// 3. Iniciar el servidor
app.listen(3000, () => {
    console.log('Servidor corriendo. Abre tu navegador en: http://localhost:3000');
});