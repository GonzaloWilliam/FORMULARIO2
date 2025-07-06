<?php

echo "<h2>DATOS RECIBIDOS</h2>";

function obtener($clave) {
    return isset($_POST[$clave]) ? htmlspecialchars($_POST[$clave]) : "(no recibido)";
}

echo "Nombre: " . obtener("nombre") . "<br>";
echo "Email: " . obtener("correo") . "<br>";          
echo "Teléfono: " . obtener("telefono") . "<br>";
echo "Sitio Web: " . obtener("web") . "<br>";        
echo "Edad: " . obtener("edad") . "<br>";
echo "Satisfacción: " . obtener("rango") . "<br>";    
echo "Color favorito: " . obtener("color") . "<br>";
echo "Fecha de nacimiento: " . obtener("fecha") . "<br>";
echo "Hora preferida: " . obtener("hora") . "<br>";
echo "Evento: " . obtener("fechahora") . "<br>";      
echo "Mes: " . obtener("mes") . "<br>";
echo "Semana: " . obtener("semana") . "<br>";
echo "Contraseña: " . obtener("clave") . "<br>";      
echo "Buscar: " . obtener("buscar") . "<br>";
echo "País: " . obtener("pais") . "<br>";
echo "Comentarios: " . obtener("comentarios") . "<br>";
echo "Género: " . obtener("genero") . "<br>";

echo "Intereses: ";
if (!empty($_POST["intereses"])) {
  foreach ($_POST["intereses"] as $interes) {
    echo htmlspecialchars($interes) . " ";
  }
} else {
  echo "(ninguno)";
}
echo "<br>";

echo "Campo oculto: " . obtener("oculto") . "<br>";

if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
  echo "Nombre del archivo: " . htmlspecialchars($_FILES['archivo']['name']) . "<br>";
} else {
  echo "No se subió archivo<br>";
}
?>
