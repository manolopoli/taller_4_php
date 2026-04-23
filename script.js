fetch('/usuarios/123', {
  method: 'PUT',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    nombre: "Juan Perez",
    correo: "juan@nuevo.com"
  })
});

code
JavaScript
fetch('/usuarios/123', {
  method: 'DELETE'
});
// Esto le dice al servidor: "Borra al usuario con el ID 123"