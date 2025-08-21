<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta Domicilio Fiscal por RUC</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { margin-bottom: 20px; }
        input[type="text"] { padding: 5px; width: 250px; }
        input[type="submit"] { padding: 5px 15px; }
        .result { background: #f9f9f9; border: 1px solid #ccc; padding: 15px; margin-top: 20px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Consulta Domicilio Fiscal por RUC</h2>
    <form method="post">
        <label for="ruc">Número de RUC:</label>
        <input type="text" name="ruc" id="ruc" required pattern="[0-9]{11}" maxlength="11" placeholder="Ingrese RUC">
        <input type="submit" value="Consultar">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ruc'])) {
        $ruc = trim($_POST['ruc']);
        $token = '0f38ad836dbfa19811e709f2a13581a28b7d10e4e131dfd3824cb615e9fb6bb1';
        $params = json_encode(['ruc' => $ruc]);
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://apiperu.dev/api/ruc_domicilio_fiscal",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_POSTFIELDS => $params,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'Content-Type: application/json',
                'Authorization: Bearer ' . $token
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if ($err) {
            echo '<div class="error">cURL Error #: ' . htmlspecialchars($err) . '</div>';
        } else {
            $data = json_decode($response, true);
            echo '<div class="result">';
            if (isset($data['success']) && $data['success']) {
                echo '<h3>Datos del Domicilio Fiscal</h3>';
                echo '<ul>';
                foreach ($data as $key => $value) {
                    if (is_array($value)) {
                        echo '<li><strong>' . htmlspecialchars($key) . ':</strong><ul>';
                        foreach ($value as $k => $v) {
                            echo '<li>' . htmlspecialchars($k) . ': ' . htmlspecialchars($v) . '</li>';
                        }
                        echo '</ul></li>';
                    } else {
                        echo '<li><strong>' . htmlspecialchars($key) . ':</strong> ' . htmlspecialchars($value) . '</li>';
                    }
                }
                echo '</ul>';
            } else {
                echo '<strong>No se encontraron datos o hubo un error:</strong><br>';
                echo htmlspecialchars($response);
            }
            echo '</div>';
        }
    }
    ?>
</body>
</html>
