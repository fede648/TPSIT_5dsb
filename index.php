<!DOCTYPE html>
<html>

<head>
    <title>Index</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mio.css">
   

<body>
    <div class="container">
        <header>
            <div class="row 1">
                <div class="col-sm-12 mt -5 py-4 text-center">
                    <h1><strong><?php require 'inc/header.php'; ?></strong></h1>
                </div>
            </div>
        </header>
        <hr>

        <div class="row 2">
            <div class="col-sm-3 border border-bg-muted p-3 ">
            <h3 class="text-center"><strong>Menu</strong></h3>
                        <?php require 'inc/menu.php'; ?>
        </div>
            <div class="col-sm-9">
                <h3><strong>Column 2</strong></h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
                <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
            </div>
        </div>

        <hr>

        <footer>
            <div class="row 3">
                <footer class="bg-dark text-white mt-5 py-4 text-center">
                    <?php require 'inc/footer.php'; ?>
                </footer>
            </div>
        </footer>
    </div>

</body>

</html>