<!DOCTYPE html>
<html>
<head>
    <title>Index - Form POST</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mio.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="row 1">
                <div class="col-sm-12 mt-5 py-4 text-center">
                    <h1><strong><?php require 'inc/header.php'; ?></strong></h1>
                </div>
            </div>
        </header>
        <hr>

        <div class="row 2">
            <div class="col-sm-3 border border-bg-muted p-3">
                <h3 class="text-center"><strong>Menu</strong></h3>
                <?php require 'inc/menu.php'; ?>
            </div>
            <div class="col-sm-9">
                
                <h3 class="text-center mb-4"><strong>Form POST</strong></h3>
                
                <?php 
                if(isset($_POST['submit'])){ 
                    $nome = htmlspecialchars($_POST['nome']);
                    $cognome = htmlspecialchars($_POST['cognome']);
                    echo "<div><h2><strong>Benvenuto $nome $cognome</strong></h2></div>";
                } else { 
                ?>
                <form action="" method="POST">
                    <div class="form-group">
                        <label for="nome">Nome:</label>
                        <input type="text" id="nome" name="nome" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cognome">Cognome:</label>
                        <input type="text" id="cognome" name="cognome" required>
                    </div>
                    
                    <div>
                        <input type="submit" name="submit" value="Invia">
                    </div>
                </form>
                <?php } ?>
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