<?php
use Dotenv\Dotenv;

require_once '../Config/credentials_api.php'; //Include openai safe credentials
require_once '../includes/config_cURL.php'; //Config cURL
require_once '../Models/database.php'; // Carregar a classe de Banco de Dados (Database)

// Call function for API credentials
$apiKey = GetApiKey();

// Criar a instância da classe Database
$database = new Database();
$db = $database->connect();

//@extends Header
require_once '../layout/header.php';
?>
    <!-- Section -->

    <section class="main">
        <div class="sidebar">
        <h3>Navegação</h3>
            <a href="./app_dashboard.php"><i class="fa-solid fa-chart-simple"></i> AI Dashboard</a>
            <a href="./app_table.php"><i class="fa-solid fa-shop"></i> Produtos OnDisc</a>
            <a href="./app_suply.php"><i class="fa-solid fa-network-wired"></i> Fornecedores</a>
            <a class="sidebar-active" href="./app_upload.php"><i class="fa-solid fa-file-invoice"></i> Upload CSV</a>
            <a href="./app_helpdesk.php"><i class="fa-solid fa-headset"></i> HelpDesk</a>
            <br />
            <!--separador-->
            <div class="separator"></div>
            <a href="#"><i class="fa-solid fa-seedling"></i> Mais opções futuras</a>
            <br />
        </div> <!--sidebar-->
        <div class="content">
            <div class="titulo-secao">
                <h2>Dashboard Stock</h2>
                <br />
                <div class="separator"></div>
                <p><i class="fa-solid fa-house"></i> / Dashboard OnDisc</p>
            </div>

           

            <div class="feed">
                <div class="feed-single">
                    <div class="feed-text">
                        <div class="circle-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <span>Tutorial Novo</span>
                    </div>
                    <div class="feed-time">
                        <h3>30 minutos ago</h3>
                    </div>
                </div>
            </div>

            <!-- datatables-->
            <div class="container d-flex justify-content-center align-items-center">
            <div class="upload_box bg-light p-4 rounded shadow-lg col-lg-6">
                <div class="mt-5 mb-5">
                    <h1 class="text-black text-center">Upload CSV</h1>
                </div>
                <form action="upload_csv.php" id="uploadForm" method="POST" enctype="multipart/form-data">
                    <label for="csv_file">Selecione o arquivo CSV</label>
                    <input type="file" name="csv_file" id="csv_file" accept=".csv" required>
                    <div class="d-flex justify-content-center mt-4">
                        <button type="submit" id="uploadBtn">Importar</button>
                    </div>
                </form>
            </div><!-- datatables-->
            </div><!-- datatables-->
        </div><!--content-->
    </section><!--main -->

    <?php
    if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $maxSize = 5 * 1024 * 1024;
        if ($_FILES['csv_file']['size'] > $maxSize) {
            echo "Erro: arquivo muito grande (máximo 5MB).";
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['csv_file']['tmp_name']);
            if (!in_array($mimeType, ['text/plain', 'text/csv', 'application/csv', 'application/vnd.ms-excel'], true)) {
                echo "Erro: tipo de arquivo inválido. Apenas CSV permitido.";
            } else {
                $arquivoCSV = $_FILES['csv_file']['tmp_name'];

                if (($handle = fopen($arquivoCSV, 'r')) !== false) {
                    fgetcsv($handle);

                    $sql = "INSERT INTO produtos (Referencia, EAN, Descricao, Categoria) VALUES (:referencia, :ean, :descricao, :categoria) ON DUPLICATE KEY UPDATE
                    EAN = VALUES(EAN), Descricao = VALUES(Descricao), Categoria = VALUES(Categoria)";

                    $stmt = $db->prepare($sql);

                    while (($linha = fgetcsv($handle, 1000, ',')) !== false) {
                        if (count($linha) < 4) continue;
                        $stmt->execute([
                            ':referencia' => $linha[0],
                            ':ean' => $linha[1],
                            ':descricao' => $linha[2],
                            ':categoria' => $linha[3],
                        ]);
                    }

                    fclose($handle);
                    echo "Importação concluída com sucesso!";
                } else {
                    echo "Erro ao abrir o arquivo CSV.";
                }
            }
        }
    }
    ?>

    <!-- CDN fontawsome -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/js/all.min.js"></script>
    <!--JS bootstrap-->
    <script src="../assets/javascript/bootstrap.bundle.min.js"></script>
    <!--jQuery-->
    <script src="../assets/javascript/jquery-3.7.1.min.js"></script>
    <!--DataTables-->
    <script src="../assets/javascript/dataTables.min.js"></script>
    <!--Scripts-->
    <script src="../assets/javascript/scripts.js"></script>
</body>

</html>