// =======================================
// PawMatch - Sistema de Adopciones
// Archivo: adopciones.js
// =======================================



// Datos temporales (después vendrán desde MySQL)

const mascotasAdopcion = [

    {
        id: 1,
        nombre: "Luna",
        tipo: "Perro",
        raza: "Labrador",
        edad: "2 años",
        imagen: "img/mascotas/perro1.jpg",
        estado: "Disponible"
    },


    {
        id: 2,
        nombre: "Milo",
        tipo: "Gato",
        raza: "Criollo",
        edad: "1 año",
        imagen: "img/mascotas/gato1.jpg",
        estado: "Disponible"
    },


    {
        id: 3,
        nombre: "Max",
        tipo: "Perro",
        raza: "Pastor Alemán",
        edad: "3 años",
        imagen: "img/mascotas/perdida1.jpg",
        estado: "Disponible"
    }

];





// Solicitudes realizadas

let solicitudesAdopcion = [];






// =======================================
// Mostrar mascotas disponibles
// =======================================

function mostrarMascotasAdopcion(){


    const contenedor =
    document.getElementById("listaAdopciones");



    if(!contenedor){

        return;

    }



    contenedor.innerHTML = "";



    mascotasAdopcion.forEach(mascota => {



        if(mascota.estado === "Disponible"){



            const tarjeta =
            document.createElement("div");



            tarjeta.classList.add("card-adopcion");



            tarjeta.innerHTML = `


                <img 
                src="${mascota.imagen}"
                alt="${mascota.nombre}"
                >


                <h2>
                    ${mascota.nombre}
                </h2>


                <p>
                    🐾 ${mascota.tipo}
                </p>


                <p>
                    Raza:
                    ${mascota.raza}
                </p>


                <p>
                    Edad:
                    ${mascota.edad}
                </p>


                <button 
                onclick="solicitarAdopcion(${mascota.id})">

                    Solicitar adopción

                </button>


            `;



            contenedor.appendChild(tarjeta);


        }



    });



}







// =======================================
// Crear solicitud de adopción
// =======================================

function solicitarAdopcion(id){



    const mascota =
    mascotasAdopcion.find(
        pet => pet.id === id
    );



    if(mascota){



        const solicitud = {


            id: solicitudesAdopcion.length + 1,

            mascota:
            mascota.nombre,


            usuario:
            "Usuario registrado",


            fecha:
            new Date().toLocaleDateString(),


            estado:
            "Pendiente"


        };



        solicitudesAdopcion.push(solicitud);



        mostrarMensaje(
            "Solicitud enviada correctamente 🐾"
        );



        mostrarSolicitudes();



    }



}







// =======================================
// Mostrar solicitudes del usuario
// =======================================

function mostrarSolicitudes(){


    const lista =
    document.getElementById("misSolicitudes");



    if(!lista){

        return;

    }



    lista.innerHTML = "";



    solicitudesAdopcion.forEach(
    solicitud => {



        const elemento =
        document.createElement("div");



        elemento.classList.add(
            "solicitud"
        );



        elemento.innerHTML = `


            <h3>
                ${solicitud.mascota}
            </h3>


            <p>
                Fecha:
                ${solicitud.fecha}
            </p>


            <p>
                Estado:
                ${solicitud.estado}
            </p>


        `;



        lista.appendChild(elemento);



    });



}








// =======================================
// Buscar mascotas
// =======================================

function buscarMascota(){



    const buscador =
    document.getElementById(
        "buscarAdopcion"
    );



    if(!buscador){

        return;

    }



    buscador.addEventListener(
        "keyup",
        ()=>{


            const texto =
            buscador.value.toLowerCase();



            const tarjetas =
            document.querySelectorAll(
                ".card-adopcion"
            );



            tarjetas.forEach(
            tarjeta=>{


                const contenido =
                tarjeta.textContent.toLowerCase();



                if(
                    contenido.includes(texto)
                ){

                    tarjeta.style.display =
                    "block";

                }

                else{

                    tarjeta.style.display =
                    "none";

                }


            });



        }
    );


}







// =======================================
// Mostrar mensajes
// =======================================

function mostrarMensaje(texto){



    const mensaje =
    document.getElementById(
        "mensajeAdopcion"
    );



    if(mensaje){


        mensaje.textContent = texto;



        setTimeout(()=>{


            mensaje.textContent="";


        },3000);



    }


}







// =======================================
// Inicio
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    mostrarMascotasAdopcion();


    mostrarSolicitudes();


    buscarMascota();



});