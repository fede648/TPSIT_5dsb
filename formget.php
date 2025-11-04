<!DOCTYPE html>
<html>
<head>
    <title>Index</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mio.css">
</head>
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
                <!-- TITOLO AGGIUNTO -->
                <h3 class="text-center mb-4"><strong>Form GET</strong></h3>
                
                <form action="formget_receive.php" method="GET">
                    <div style="margin-bottom: 20px;">
                        <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">Nome:</label>
                        <input type="text" id="name" name="name" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <div style="color: red; font-size: 0.9rem; margin-top: 5px; display: none;">Inserisci il nome</div>
                    </div>
                    
                    <div style="margin-bottom: 20px;">
                        <label for="surname" style="display: block; margin-bottom: 5px; font-weight: bold;">Cognome:</label>
                        <input type="text" id="surname" name="surname" required style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                        <div style="color: red; font-size: 0.9rem; margin-top: 5px; display: none;">Inserisci il cognome</div>
                    </div>
                    
                    <div style="text-align: center;">
                        <input type="submit" value="Invia" style="display: inline-block; width: 120px; margin: 0 10px; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; font-size: 1rem; cursor: pointer;">
                        
                    </div>
                </form>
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