<?php
include "db.php";
session_start();

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name=$_POST["name"];
    $pass=$_POST["pass"];

    $sql=$conn->prepare("select password from user where name=?");
    $sql->bind_param("s", $name);
    $sql->execute();
    $sql->bind_result($password);
    $sql->fetch();

    if(password_verify($pass,$password)){
        $_SERVER["name"]=$name;
        header("Location=home.php");
    }
}
?>

<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
         <main>
            <div
                class="container border rounded col-5 mt-4 p-4"
            >
                <form action="" method="POST">
                <h1 class="text-center">Register</h1>

                <div class="mb-3">
                    <label for="" class="form-label">Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="name"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Password</label>
                    <input
                        type="password"
                        class="form-control"
                        name=""
                        id=""
                        placeholder=""
                    />
                </div>
             

                <a
                    name="submit"
                    id=""
                    class="btn btn-primary"
                    href="#"
                    role="button"
                    >Submit</a
                >
                


            </form>
            </div>
                        
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
