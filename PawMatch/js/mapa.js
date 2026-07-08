// =======================================
// PawMatch - Mapa de Mascotas
// Archivo: mapa.js
// =======================================



// Variables del mapa

let mapa;

let marcadores = [];





// =======================================
// Inicializar mapa
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    iniciarMapa();


    cargarUbicaciones();



});







// =======================================
// Crear mapa con Leaflet
// =======================================

function iniciarMapa(){



    mapa = L.map(
        "map"
    )
    .setView(
        [9.9281, -84.0907],
        13
    );





    // Capa del mapa

    L.tileLayer(
        "https://tile.openstreetmap.org/{z}/{x}/{y}.png",
        {

            attribution:
            "© OpenStreetMap"

        }

    )
    .addTo(mapa);



}







// =======================================
// Datos temporales
// Después vendrán desde MySQL
// =======================================


const ubicaciones = [


    {

        nombre:
        "Luna - Mascota perdida",

        tipo:
        "perdida",

        lat:
        9.9345,

        lng:
        -84.0875,


        descripcion:
        "Perro Labrador perdido en San José"

    },



    {


        nombre:
        "Milo - Mascota encontrada",


        tipo:
        "encontrada",


        lat:
        9.9200,


        lng:
        -84.1000,


        descripcion:
        "Gato encontrado cerca del parque"

    },



    {


        nombre:
        "Refugio PawMatch",


        tipo:
        "refugio",


        lat:
        9.9300,


        lng:
        -84.0800,


        descripcion:
        "Centro de ayuda animal"

    }


];









// =======================================
// Cargar marcadores
// =======================================

function cargarUbicaciones(){



    ubicaciones.forEach(
    ubicacion => {



        agregarMarcador(
            ubicacion
        );



    });



}









// =======================================
// Crear marcador
// =======================================

function agregarMarcador(
ubicacion
){



    let icono;



    if(
        ubicacion.tipo === "perdida"
    ){


        icono =
        "🔴";


    }

    else if(
        ubicacion.tipo === "encontrada"
    ){


        icono =
        "🟢";


    }

    else{


        icono =
        "🔵";


    }







    const marcador =
    L.marker(

        [
            ubicacion.lat,
            ubicacion.lng
        ]

    )

    .addTo(
        mapa
    )



    .bindPopup(

        `
        <h3>
        ${icono}
        ${ubicacion.nombre}
        </h3>

        <p>
        ${ubicacion.descripcion}
        </p>
        `

    );





    marcadores.push(
        marcador
    );



}









// =======================================
// Mostrar solo mascotas perdidas
// =======================================

function mostrarPerdidas(){



    limpiarMarcadores();



    ubicaciones
    .filter(
        item =>
        item.tipo === "perdida"
    )

    .forEach(
        item =>
        agregarMarcador(item)
    );


}








// =======================================
// Mostrar encontradas
// =======================================

function mostrarEncontradas(){



    limpiarMarcadores();



    ubicaciones
    .filter(
        item =>
        item.tipo === "encontrada"
    )

    .forEach(
        item =>
        agregarMarcador(item)
    );


}








// =======================================
// Mostrar refugios
// =======================================

function mostrarRefugios(){



    limpiarMarcadores();



    ubicaciones
    .filter(
        item =>
        item.tipo === "refugio"
    )

    .forEach(
        item =>
        agregarMarcador(item)
    );


}









// =======================================
// Limpiar marcadores
// =======================================

function limpiarMarcadores(){



    marcadores.forEach(
        marcador => {


            mapa.removeLayer(
                marcador
            );


        }
    );



    marcadores = [];



}









// =======================================
// Obtener ubicación actual
// =======================================

function obtenerUbicacionUsuario(){



    if(
        navigator.geolocation
    ){


        navigator.geolocation.getCurrentPosition(

            posicion => {


                const lat =
                posicion.coords.latitude;


                const lng =
                posicion.coords.longitude;




                mapa.setView(
                    [
                        lat,
                        lng
                    ],
                    15
                );





                L.marker(
                    [
                        lat,
                        lng
                    ]
                )

                .addTo(mapa)

                .bindPopup(
                    "📍 Tu ubicación actual"
                )

                .openPopup();



            },

            ()=>{


                console.log(
                "No se pudo obtener ubicación"
                );


            }


        );



    }



}








// =======================================
// Botones del mapa
// =======================================

const btnPerdidas =
document.getElementById(
"btnPerdidas"
);


if(btnPerdidas){


    btnPerdidas.addEventListener(
        "click",
        mostrarPerdidas
    );


}





const btnEncontradas =
document.getElementById(
"btnEncontradas"
);


if(btnEncontradas){


    btnEncontradas.addEventListener(
        "click",
        mostrarEncontradas
    );


}





const btnRefugios =
document.getElementById(
"btnRefugios"
);


if(btnRefugios){


    btnRefugios.addEventListener(
        "click",
        mostrarRefugios
    );


}