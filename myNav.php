<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

    <a href="" class="navbar-brand">
        <img src="../../Images/C-Logo.png" style="width: 70px;" />
    </a>

    <button class="navbar-toggler" data-toggle="collapse" data-target="#myNav">
        <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-between" id="myNav">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a href="" class="nav-link"> Home </a>
            </li>

            <li class="nav-item">
                <a href="./ShowRecords.php" class="nav-link"> Show Records </a>
            </li>


            <li class="nav-item dropdown">
                <a href="" class="nav-link dropdown-toggle" data-toggle="dropdown"> Our Services </a>
                <div class="dropdown-menu">
                    <a href="" class="dropdown-item"> Mob App Development </a>
                    <a href="" class="dropdown-item"> Web App Development </a>
                    <a href="" class="dropdown-item"> Cloud Services </a>
                </div>
            </li>

            <li class="nav-item">
                <a href="./showInCards.php" class="nav-link"> Employees </a>
            </li>

            <li class="nav-item">
                <a href="" class="nav-link"> Our Services </a>
            </li>

            <li class="nav-item">
                <a href="" class="nav-link"> Contact Us </a>
            </li>

        </ul>

        <form method="post" action="SearchPage.php" class="form-inline">
            <input type="search" name="searchCtrl" class="form-control-sm" />
            <input type="submit" name="searchBtn" value="Search" class="btn btn-sm btn-primary form-control-sm ml-2" />
        </form>

        <span style='color:lightblue;'>
            <?php
            echo "Welcome ", $_SESSION["user_name"];

            ?>
        </span>

        <form method="post" action='./Logout.php'>
            <input type="submit" class='btn btn-sm btn-outline-danger' name="logoutBtn" value="Logout" />
            <!-- <a href='Logout.php' class='btn btn-sm btn-outline-danger'>LogOut</a> -->
        </form>

    </div>
</nav>