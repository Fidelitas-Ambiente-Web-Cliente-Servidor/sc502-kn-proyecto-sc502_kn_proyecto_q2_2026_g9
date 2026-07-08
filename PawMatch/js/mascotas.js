// =======================================
// PawMatch - Gestión de Mascotas
// Archivo: mascotas.js
// =======================================



// Datos temporales
// Después serán cargados desde MySQL

const mascotas = [

    {
        id: 1,
        nombre: "Luna",
        tipo: "Perro",
        raza: "Labrador",
        edad: "2 años",
        estado: "disponible",
        imagen: "img/mascotas/perro1.jpg",
        descripcion:
        "Perra amigable, juguetona y cariñosa."
    },


    {
        id: 2,
        nombre: "Milo",
        tipo: "Gato",
        raza: "Criollo",
        edad: "1 año",
        estado: "perdida",
        imagen: "img/mascotas/gato1.jpg",
        descripcion:
        "Gato perdido, color blanco con manchas."
    },


    {
        id: 3,
        nombre: "Max",
        tipo: "Perro",
        raza: "Pastor Alemán",
        edad: "3 años",
        estado: "encontrada",
        imagen: "img/mascotas/perdida1.jpg",
        descripcion:
        "Mascota encontrada cerca de San José."
    },


    {
        id: 4,
        nombre: "Rocky",
        tipo: "Perro",
        raza: "Beagle",
        edad: "4 años",
        estado: "adoptado",
        imagen: "img/mascotas/perro2.jpg",
        descripcion:
        "Ya tiene una familia nueva."
    }

];




// =======================================
// Cargar mascotas al iniciar
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    mostrarMascotas(mascotas);


    activarBusqueda();


});







// =======================================
// Mostrar mascotas
// =======================================

function mostrarMascotas(lista){



    const contenedor =
    document.getElementById(
        "listaMascotas"
    );



    if(!contenedor){

        return;

    }



    contenedor.innerHTML = "";



    lista.forEach(
    mascota => {



        const tarjeta =
        document.createElement(
            "div"
        );



        tarjeta.classList.add(
            "card-mascota"
        );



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


            <p>
                ${mascota.descripcion}
            </p>



            <span class="estado ${mascota.estado}">
                ${mascota.estado}
            </span>



            <button 
            onclick="verMascota(${mascota.id})">

                Ver información

            </button>


        `;



        contenedor.appendChild(
            tarjeta
        );



    });



}








// =======================================
// Buscar mascotas
// =======================================

function activarBusqueda(){



    const buscador =
    document.getElementById(
        "buscarMascota"
    );



    const filtro =
    document.getElementById(
        "filtroEstado"
    );



    if(buscador){


        buscador.addEventListener(
        "input",
        filtrarMascotas
        );


    }



    if(filtro){


        filtro.addEventListener(
        "change",
        filtrarMascotas
        );


    }


}








// =======================================
// Filtros
// =======================================

function filtrarMascotas(){



    const texto =
    document.getElementById(
        "buscarMascota"
    )
    .value
    .toLowerCase();



    const estado =
    document.getElementById(
        "filtroEstado"
    )
    .value;





    const resultado =
    mascotas.filter(
    mascota => {



        const coincideTexto =

        mascota.nombre
        .toLowerCase()
        .includes(texto)

        ||

        mascota.raza
        .toLowerCase()
        .includes(texto);





        const coincideEstado =

        estado === "todos"

        ||

        mascota.estado === estado;



        return 
        coincideTexto &&
        coincideEstado;



    });



    mostrarMascotas(
        resultado
    );



}








// =======================================
// Ver detalles mascota
// =======================================

function verMascota(id){



    const mascota =
    mascotas.find(
        item =>
        item.id === id
    );



    if(mascota){



        localStorage.setItem(
            "mascotaSeleccionada",
            JSON.stringify(mascota)
        );



        window.location.href =
        "perfil.html";


    }



}