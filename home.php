<?php

session_start();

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
            <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
            >
                <div class="container">
                    <a class="navbar-brand" href="#">Navbar</a>
                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="#" aria-current="page"
                                    >Home
                                    <span class="visually-hidden">(current)</span></a
                                >
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Link</a>
                            </li>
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
                                        >Action 1</a
                                    >
                                    <a class="dropdown-item" href="#"
                                        >Action 2</a
                                    >
                                </div>
                            </li>
                        </ul>
                        <form class="d-flex my-2 my-lg-0">
                           <a
                            name=""
                            id=""
                            class="btn btn-primary"
                            href="#"
                            role="button"
                            >Download</a
                           >
                           <a
                            name=""
                            id=""
                            class="btn btn-primary"
                            href="#"
                            role="button"
                            >Logout</a
                           >
                           
                        </form>
                    </div>
                </div>
            </nav>
            
        </header>
        <main>
            <div
                class="container border rounded col-5 mt-4 p-4"
            >
                <form action=""> 

            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">Plant name </th>
                            <th scope="col">Botanical Name</th>
                            <th scope="col">Plant Category</th>
                             <th scope="col">Selling price</th>
                            <th scope="col">Availabale Quantity</th>
                            <th scope="col">Sunlight Requirement</th>
                             <th scope="col">Watering Frequency</th>
                            <th scope="col">Supplier Email</th>
                            <th scope="col">Added Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="">
                            
                            <td scope="row">R1C1</td>
                            <td>R1C2</td>
                            <td>R1C3</td>
                        </tr>
                        <tr class="">
                            <td scope="row">Item</td>
                            <td>Item</td>
                            <td>Item</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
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


