// =======================================
// PawMatch - Archivo JavaScript General
// Archivo: app.js
// =======================================



// =======================================
// Ejecutar cuando carga la página
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    mostrarNombreUsuario();

    actualizarFooter();

    activarMenu();



});






// =======================================
// Mostrar usuario conectado
// =======================================

function mostrarNombreUsuario(){



    const nombreUsuario =
    document.getElementById(
        "nombreUsuario"
    );



    const usuarioGuardado =
    localStorage.getItem(
        "usuario"
    );



    if(
        nombreUsuario &&
        usuarioGuardado
    ){


        nombreUsuario.textContent =
        usuarioGuardado;


    }



}








// =======================================
// Simular inicio de sesión
// =======================================

function iniciarSesion(nombre){



    localStorage.setItem(
        "usuario",
        nombre
    );



    localStorage.setItem(
        "sesion",
        "activa"
    );



}








// =======================================
// Cerrar sesión
// =======================================

function cerrarSesion(){



    localStorage.removeItem(
        "usuario"
    );


    localStorage.removeItem(
        "sesion"
    );



    window.location.href =
    "login.html";



}







// =======================================
// Verificar sesión
// =======================================

function verificarSesion(){



    const sesion =
    localStorage.getItem(
        "sesion"
    );



    if(!sesion){


        window.location.href =
        "login.html";


    }



}








// =======================================
// Actualizar año del footer
// =======================================

function actualizarFooter(){



    const año =
    document.getElementById(
        "año"
    );



    if(año){


        año.textContent =
        new Date()
        .getFullYear();



    }



}







// =======================================
// Menú responsive
// =======================================

function activarMenu(){



    const botonMenu =
    document.getElementById(
        "btnMenu"
    );



    const menu =
    document.querySelector(
        ".menu"
    );



    if(
        botonMenu &&
        menu
    ){



        botonMenu.addEventListener(
            "click",
            ()=>{


                menu.classList.toggle(
                    "mostrar"
                );


            }
        );



    }



}







// =======================================
// Mostrar mensajes del sistema
// =======================================

function mostrarMensaje(
    elemento,
    texto,
    tipo
){



    const mensaje =
    document.getElementById(
        elemento
    );



    if(mensaje){



        mensaje.textContent =
        texto;



        mensaje.className =
        tipo;



        setTimeout(
        ()=>{


            mensaje.textContent =
            "";

            mensaje.className =
            "";


        },3000);



    }



}







// =======================================
// Validar campos vacíos
// =======================================

function validarCampos(campos){



    for(
        let campo of campos
    ){



        if(
            campo.value.trim()===""
        ){


            mostrarMensaje(
                "mensaje",
                "Complete todos los campos",
                "error"
            );


            return false;


        }


    }



    return true;



}







// =======================================
// Guardar datos temporales
// =======================================

function guardarDatos(
    clave,
    datos
){


    localStorage.setItem(
        clave,
        JSON.stringify(datos)
    );


}






// =======================================
// Obtener datos guardados
// =======================================

function obtenerDatos(
    clave
){


    const datos =
    localStorage.getItem(
        clave
    );



    return datos ?
    JSON.parse(datos)
    :
    [];



}