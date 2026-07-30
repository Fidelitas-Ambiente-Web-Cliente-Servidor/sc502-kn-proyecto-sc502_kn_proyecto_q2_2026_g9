// =======================================
// PawMatch - Panel Administrador
// Archivo: admin.js
// =======================================


// Datos simulados (después vendrán desde MySQL)

const usuarios = [
    {
        id: 1,
        nombre: "Guillermo Salazar",
        tipo: "Adoptante",
        estado: "Activo"
    },
    {
        id: 2,
        nombre: "María López",
        tipo: "Rescatista",
        estado: "Activo"
    },
    {
        id: 3,
        nombre: "Carlos Pérez",
        tipo: "Adoptante",
        estado: "Pendiente"
    }
];



const mascotas = [
    {
        id: 1,
        nombre: "Luna",
        tipo: "Perro",
        estado: "Disponible"
    },
    {
        id: 2,
        nombre: "Milo",
        tipo: "Gato",
        estado: "Perdido"
    },
    {
        id: 3,
        nombre: "Max",
        tipo: "Perro",
        estado: "Encontrado"
    }
];



const solicitudes = [
    {
        id:1,
        usuario:"Guillermo Salazar",
        mascota:"Luna",
        estado:"Pendiente"
    },
    {
        id:2,
        usuario:"María López",
        mascota:"Max",
        estado:"Aprobada"
    }
];





// =======================================
// Cargar estadísticas
// =======================================

function cargarEstadisticas(){


    const totalUsuarios = document.getElementById("totalUsuarios");
    const totalMascotas = document.getElementById("totalMascotas");
    const totalSolicitudes = document.getElementById("totalSolicitudes");



    if(totalUsuarios){

        totalUsuarios.textContent = usuarios.length;

    }



    if(totalMascotas){

        totalMascotas.textContent = mascotas.length;

    }



    if(totalSolicitudes){

        totalSolicitudes.textContent = solicitudes.length;

    }


}





// =======================================
// Mostrar usuarios
// =======================================

function mostrarUsuarios(){


    const tablaUsuarios = document.getElementById("tablaUsuarios");


    if(!tablaUsuarios){

        return;

    }



    tablaUsuarios.innerHTML = "";



    usuarios.forEach(usuario => {



        const fila = document.createElement("tr");



        fila.innerHTML = `

            <td>${usuario.nombre}</td>

            <td>${usuario.tipo}</td>

            <td>${usuario.estado}</td>

            <td>

                <button onclick="eliminarUsuario(${usuario.id})">

                    Eliminar

                </button>

            </td>

        `;



        tablaUsuarios.appendChild(fila);



    });



}





// =======================================
// Mostrar mascotas
// =======================================

function mostrarMascotas(){


    const listaMascotas = document.getElementById("listaMascotasAdmin");


    if(!listaMascotas){

        return;

    }



    listaMascotas.innerHTML = "";



    mascotas.forEach(mascota => {



        const tarjeta = document.createElement("div");


        tarjeta.classList.add("card-admin");



        tarjeta.innerHTML = `


            <h3>
                ${mascota.nombre}
            </h3>


            <p>
                Tipo: ${mascota.tipo}
            </p>


            <p>
                Estado: ${mascota.estado}
            </p>


            <button onclick="eliminarMascota(${mascota.id})">

                Eliminar

            </button>


        `;



        listaMascotas.appendChild(tarjeta);



    });



}






// =======================================
// Eliminar usuario
// =======================================

function eliminarUsuario(id){


    const usuario = usuarios.find(
        user => user.id === id
    );


    if(usuario){


        usuario.estado = "Eliminado";


        mostrarUsuarios();


    }


}







// =======================================
// Eliminar mascota
// =======================================

function eliminarMascota(id){


    const mascota = mascotas.find(
        pet => pet.id === id
    );



    if(mascota){


        mascota.estado = "Eliminada";


        mostrarMascotas();


    }


}






// =======================================
// Cargar solicitudes de adopción
// =======================================

function mostrarSolicitudes(){


    const listaSolicitudes =
    document.getElementById("listaSolicitudes");



    if(!listaSolicitudes){

        return;

    }



    listaSolicitudes.innerHTML="";



    solicitudes.forEach(solicitud => {



        const elemento =
        document.createElement("div");



        elemento.classList.add("solicitud");



        elemento.innerHTML = `


        <h3>
            ${solicitud.usuario}
        </h3>


        <p>
            Mascota:
            ${solicitud.mascota}
        </p>


        <p>
            Estado:
            ${solicitud.estado}
        </p>


        <button onclick="aprobarSolicitud(${solicitud.id})">

            Aprobar

        </button>


        `;



        listaSolicitudes.appendChild(elemento);



    });



}






// =======================================
// Aprobar solicitud
// =======================================

function aprobarSolicitud(id){



    const solicitud =
    solicitudes.find(
        item => item.id === id
    );



    if(solicitud){


        solicitud.estado="Aprobada";


        mostrarSolicitudes();


    }



}






// =======================================
// Ejecutar cuando carga la página
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    cargarEstadisticas();

    mostrarUsuarios();

    mostrarMascotas();

    mostrarSolicitudes();


});