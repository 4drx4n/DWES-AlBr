// Array con los Usuarios (incluye todos los campos del formulario)
const Usuarios = [
  {
    nombre: "Adrian",
    apellidos: "Aguilar",
    email: "correo@gmail.com",
    contraseña: "brugarola22",
    telefono: "666999857",
    sexo: "M",
  },
  {
    nombre: "Daniel",
    apellidos: "Rives",
    email: "correo2@gmail.com",
    contraseña: "riveraduero",
    telefono: "888545987",
    sexo: "M",
  },
  {
    nombre: "Alejandro",
    apellidos: "Brugarolas",
    email: "correo3@gmail.com",
    contraseña: "brugarola44",
    telefono: "666923857",
    sexo: "M",
  },
];

// Copia “de trabajo”
let UsuariosCopia = Usuarios;

window.onload = function () {
  mostrarUsuarios(UsuariosCopia);
};

// Función para mostrar los Usuarios en la tabla
function mostrarUsuarios(lista) {
  const tbody = document.querySelector("#tablaUsuarios tbody");
  tbody.innerHTML = "";

  lista.forEach((usuario) => {
    const fila = document.createElement("tr");

    fila.innerHTML = `
      <td><button class="eliminar" style="background-color:#2e2e2e;color:#dcdcdc;border:1px solid #555;">X</button></td>
      <td>${usuario.nombre}</td>
      <td>${usuario.apellidos}</td>
      <td>${usuario.telefono}</td>
      <td>${usuario.email}</td>
      <td>${usuario.sexo}</td>
    `;

    // Botón eliminar
    fila.querySelector(".eliminar").onclick = () => {
      // Buscar el índice en UsuariosCopia por email
      const Mail = UsuariosCopia.findIndex(
        (eliminarUser) => eliminarUser.email === usuario.email
      );

      if (Mail !== -1) {
        UsuariosCopia.splice(Mail, 1);
        mostrarUsuarios(UsuariosCopia);
      }
    };

    tbody.appendChild(fila);
  });
}

function FiltrarTabla() {
  const Texto = document.querySelector("#busqueda").value.toLowerCase();

  if (Texto.length >= 3) {
    const filtrados = UsuariosCopia.filter(
      (usuario) =>
        usuario.nombre.toLowerCase().includes(Texto) ||
        usuario.apellidos.toLowerCase().includes(Texto)
    );
    mostrarUsuarios(filtrados);
  } else {
    mostrarUsuarios(UsuariosCopia);
  }
}

document.addEventListener("DOMContentLoaded", () => {
  mostrarUsuarios(UsuariosCopia);

  const Buscador = document.querySelector("#busqueda");
  Buscador.addEventListener("input", FiltrarTabla);
});
