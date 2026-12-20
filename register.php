<?php
include "db.php";


if($_SERVER["REQUEST_METHOD"]==="POST"){
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password =password_hash($_POST["password"], PASSWORD_BCRYPT);
    $phone_number = $_POST["phone_number"];
    $DOB = $_POST["DOB"];
    $address = $_POST["address"];    
    $city = $_POST["city"];
    $account_type = $_POST["account_type"];
    $preferred_contact = $_POST["preferred_contact"];

    $sql=$conn->prepare("select * from user where name=?, email=?, password=?, phone_number=?, DOB=?, address=?, city=?, account_type=?, preferred_contact=?" );
    $sql->bind_param("sssiissss", $name, $email, $password, $phone_number, $DOB, $address, $city, $account_type, $preferred_contact);
    if($sql->execute()){
        header("Location:login.php");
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
                    <label for="" class="form-label">Email</label>
                    <input
                        type="text"
                        class="form-control"
                        name="email"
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
                

                <div class="mb-3">
                    <label for="" class="form-label">Phone number</label>
                    <input
                        type="text"
                        class="form-control"
                        name="phone_number"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Date of birth</label>
                    <input
                        type="text"
                        class="form-control"
                        name="DOB"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Address</label>
                    <input
                        type="text"
                        class="form-control"
                        name="address"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">City</label>
                    <input
                        type="text"
                        class="form-control"
                        name="city"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                    />
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Account type</label>
                     <li class="nav-item dropdown">
                                <a
                                    class="nav-link dropdown-toggle"
                                    href="#"
                                    id="dropdownId"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    >Dropdown</a
                                >
                                <div
                                    class="dropdown-menu"
                                    aria-labelledby="dropdownId"
                                >
                                    <a class="dropdown-item" href="#"
                                        >Customer</a
                                    >
                                    <a class="dropdown-item" href="#"
                                        >Staff</a
                                    >
                                </div>
                            </li>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">Preferred contact</label>
                     <li class="nav-item dropdown">
                                <a
                                    class="nav-link dropdown-toggle"
                                    href="#"
                                    id="dropdownId"
                                    data-bs-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false"
                                    >Dropdown</a
                                >
                                <div
                                    class="dropdown-menu"
                                    aria-labelledby="dropdownId"
                                >
                                    <a class="dropdown-item" href="#"
                                        >Email</a
                                    >
                                    <a class="dropdown-item" href="#"
                                        >Phone</a
                                    >
                                    <a class="dropdown-item" href="#"
                                        >SMS</a
                                    >
                                </div>
                            </li>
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

