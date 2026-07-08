// =======================================
// PawMatch - Inicio de Sesión
// Archivo: login.js
// =======================================



// Usuarios simulados
// Después serán consultados desde MySQL

const usuarios = [

    {
        correo: "admin@pawmatch.com",
        password: "123456",
        nombre: "Administrador",
        tipo: "Administrador"
    },


    {
        correo: "guillermo@email.com",
        password: "123456",
        nombre: "Guillermo Salazar",
        tipo: "Adoptante"
    },


    {
        correo: "rescatista@email.com",
        password: "123456",
        nombre: "María López",
        tipo: "Rescatista"
    }

];





// =======================================
// Cargar formulario
// =======================================

document.addEventListener(
"DOMContentLoaded",
()=>{


    const formulario =
    document.getElementById(
        "formLogin"
    );



    if(formulario){


        formulario.addEventListener(
            "submit",
            iniciarSesion
        );


    }



});







// =======================================
// Función iniciar sesión
// =======================================

function iniciarSesion(event){


    event.preventDefault();



    const correo =
    document.getElementById(
        "correo"
    ).value.trim();



    const password =
    document.getElementById(
        "password"
    ).value.trim();





    const mensaje =
    document.getElementById(
        "mensajeLogin"
    );





    // Validar campos vacíos

    if(
        correo === "" ||
        password === ""
    ){


        mostrarMensaje(
            mensaje,
            "Complete todos los campos",
            "error"
        );


        return;


    }






    // Buscar usuario

    const usuario =
    usuarios.find(
        user =>
        user.correo === correo &&
        user.password === password
    );







    if(usuario){



        // Guardar sesión

        localStorage.setItem(
            "sesion",
            "activa"
        );



        localStorage.setItem(
            "usuario",
            usuario.nombre
        );



        localStorage.setItem(
            "tipoUsuario",
            usuario.tipo
        );





        mostrarMensaje(
            mensaje,
            "Inicio de sesión correcto 🐾",
            "exito"
        );





        setTimeout(
        ()=>{


            window.location.href =
            "dashboard.html";


        },1500);





    }

    else{



        mostrarMensaje(
            mensaje,
            "Correo o contraseña incorrectos",
            "error"
        );



    }




}








// =======================================
// Mostrar mensajes
// =======================================

function mostrarMensaje(
elemento,
texto,
tipo
){



    if(elemento){



        elemento.textContent =
        texto;



        elemento.className =
        tipo;



    }



}