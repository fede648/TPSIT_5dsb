<!DOCTYPE html>
<html>

<head>
    <title>Index</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mio.css">
</head>

<body>
<?php
// === SEZIONE PHP PRINCIPALE ===

// directory e file XML/XSD
$dir = __DIR__ . '/xml';
if (!is_dir($dir)) mkdir($dir, 0755, true);
$xmlFile = $dir . '/menu.xml';
$xsdFile = $dir . '/schema.xsd';

// crea file XML e XSD se non esistono
if (!file_exists($xmlFile)) {
    file_put_contents($xmlFile, <<<XML
<?xml version="1.0"?>
<menu>
  <piatto>
    <nome>Cotoletta di pollo</nome>
    <tipologia>secondo</tipologia>
    <descrizione>Cotoletta di petto pollo con panatura panko</descrizione>
    <prezzo>6</prezzo>
    <vegetariano>no</vegetariano>
    <vegano>no</vegano>
  </piatto>
  <piatto>
    <nome>Insalata di tofu</nome>
    <tipologia>secondo</tipologia>
    <descrizione>Insalata di verdure, tofu grigliato, noci e avocado</descrizione>
    <prezzo>6</prezzo>
    <vegetariano>si</vegetariano>
    <vegano>si</vegano>
  </piatto>
</menu>


// === GESTIONE ELIMINAZIONE ===
if (isset($_GET['delete'])) {
    $index = (int)$_GET['delete'];
    $xml = new DOMDocument();
    $xml->load($xmlFile);
    $piatti = $xml->getElementsByTagName('piatto');
    if ($piatti->length > $index) {
        $nodeToRemove = $piatti->item($index);
        $nodeToRemove->parentNode->removeChild($nodeToRemove);
        $xml->save($xmlFile);
        $msg = 'Piatto eliminato con successo.';
        // Ricarica dopo eliminazione
        header("Location: " . str_replace("?delete=$index", "", $_SERVER['REQUEST_URI']));
        exit();
    }
}

// === GESTIONE INSERIMENTO POST ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $tipologia = trim($_POST['tipologia'] ?? '');
    $descrizione = trim($_POST['descrizione'] ?? '');
    $prezzo = str_replace(',', '.', trim($_POST['prezzo'] ?? ''));
    $vegetariano = isset($_POST['vegetariano']) ? 'si' : 'no';
    $vegano = isset($_POST['vegano']) ? 'si' : 'no';

    if ($nome === '' || $tipologia === '' || $prezzo === '') {
        $msg = 'Campi richiesti mancanti.';
    } elseif (!is_numeric($prezzo)) {
        $msg = 'Prezzo non valido.';
    } else {
        $doc = new DOMDocument();
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = true;
        $doc->load($xmlFile);

        $root = $doc->documentElement;
        $piatto = $doc->createElement('piatto');
        foreach ([
            'nome' => $nome,
            'tipologia' => $tipologia,
            'descrizione' => $descrizione,
            'prezzo' => $prezzo,
            'vegetariano' => $vegetariano,
            'vegano' => $vegano
        ] as $k => $v) {
            $piatto->appendChild($doc->createElement($k, $v));
        }
        $root->appendChild($piatto);

        libxml_use_internal_errors(true);
        $tmp = new DOMDocument();
        $tmp->loadXML($doc->saveXML());
        if (@$tmp->schemaValidate($xsdFile)) {
            $doc->save($xmlFile);
            $msg = 'Piatto aggiunto correttamente.';
            // Ricarica la pagina per mostrare il nuovo piatto
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        } else {
            $msg = 'Errore di validazione XSD.';
        }
        libxml_clear_errors();
    }
}

// carica menu
$menuXml = simplexml_load_file($xmlFile);
?>

    <div class="container">
        <header>
            <div class="row">
                <div class="col-sm-12 mt-5 py-4 text-center bg-primary text-white rounded">
                    <!-- Riquadro azzurro nell'header -->
                    <h1><strong><?php require 'inc/header.php'; ?></strong></h1>
                </div>
            </div>
        </header>
        <hr>

        <div class="row">
            <div class="col-sm-3 border border-bg-muted p-3">
                <h3 class="text-center"><strong>Menu</strong></h3>
                <?php require 'inc/menu.php'; ?>
            </div>
            <div class="col-sm-9">
                <h3><strong>Gestione Menù</strong></h3>

                <?php if ($msg): ?>
                    <div class="alert <?php echo (strpos($msg, 'Errore') !== false) ? 'alert-danger' : 'alert-success'; ?> mb-3">
                        <?php echo htmlspecialchars($msg); ?>
                    </div>
                <?php endif; ?>

                <!-- FORM INSERIMENTO -->
                <form method="post" class="mb-4 p-3 border rounded">
                    <div class="mb-3">
                        <input name="nome" placeholder="Nome piatto" required class="form-control">
                    </div>
                    <div class="mb-3">
                        <input name="tipologia" placeholder="Tipologia" required class="form-control">
                    </div>
                    <div class="mb-3">
                        <textarea name="descrizione" placeholder="Descrizione" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <input name="prezzo" placeholder="Prezzo (es. 6.50)" required class="form-control">
                    </div>
                    <div class="mb-3 d-flex align-items-center">
                        <span class="me-2 fw-bold">Vegetariano:</span>
                        <input type="checkbox" name="vegetariano" class="me-3">
                        <span class="me-2 fw-bold">Vegano:</span>
                        <input type="checkbox" name="vegano">
                    </div>
                    <!-- Pulsante blu -->
                    <button class="btn btn-primary" type="submit">Aggiungi Piatto</button>
                </form>

                <hr>

                <!-- TABELLA MENU CON SCROLL ORIZZONTALE -->
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nome</th>
                                <th>Tipologia</th>
                                <th>Descrizione</th>
                                <th>Prezzo (€)</th>
                                <th>Vegetariano</th>
                                <th>Vegano</th>
                                <th>Azioni</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($menuXml && $menuXml->piatto && count($menuXml->piatto) > 0): ?>
                                <?php $i = 0; foreach ($menuXml->piatto as $p): ?>
                                    <tr>
                                        <td><?php echo $i + 1; ?></td>
                                        <td><?php echo htmlspecialchars((string)$p->nome); ?></td>
                                        <td><?php echo htmlspecialchars((string)$p->tipologia); ?></td>
                                        <td><?php echo htmlspecialchars((string)$p->descrizione); ?></td>
                                        <td>€ <?php echo htmlspecialchars((string)$p->prezzo); ?></td>
                                        <td>
                                            <span class="badge <?php echo ((string)$p->vegetariano === 'si') ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo htmlspecialchars((string)$p->vegetariano); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge <?php echo ((string)$p->vegano === 'si') ? 'bg-success' : 'bg-danger'; ?>">
                                                <?php echo htmlspecialchars((string)$p->vegano); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?delete=<?php echo $i; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Eliminare questo piatto?')">Elimina</a>
                                        </td>
                                    </tr>
                                <?php $i++; endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i>Nessun piatto nel menu. Aggiungi il primo piatto!</i>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <hr>

        <footer>
            <div class="row">
                <footer class="bg-dark text-white mt-5 py-4 text-center">
                    <?php require 'inc/footer.php'; ?>
                </footer>
            </div>
        </footer>
    </div>
</body>
</html>