<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consulta RUC Factiliza</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        form { margin-bottom: 20px; }
        input[type="text"] { padding: 5px; width: 250px; }
        input[type="submit"] { padding: 5px 15px; }
        .result { background: #f9f9f9; border: 1px solid #ccc; padding: 15px; margin-top: 20px; }
        .error { color: red; }
        pre { background: #eee; padding: 10px; }
    </style>
</head>
<body>
    <h2>Consulta RUC Factiliza</h2>
    <form method="post">
        <label for="ruc">Número de RUC:</label>
        <input type="text" name="ruc" id="ruc" required pattern="[0-9]{11}" maxlength="11" placeholder="Ingrese RUC">
        <input type="submit" value="Consultar">
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['ruc'])) {
        $ruc = trim($_POST['ruc']);
        $token = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIzOTI1NyIsImh0dHA6Ly9zY2hlbWFzLm1pY3Jvc29mdC5jb20vd3MvMjAwOC8wNi9pZGVudGl0eS9jbGFpbXMvcm9sZSI6ImNvbnN1bHRvciJ9.rgBUSGl2WvQXBHXO1eYZiSBZv_NwFZTVR4D115X4FLY';
        $url = "https://api.factiliza.com/v1/ruc/info/{$ruc}";
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer $token"
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        echo '<div class="result">';
        if ($err) {
            echo '<div class="error">cURL Error #: ' . htmlspecialchars($err) . '</div>';
        } else {
            $json = json_decode($response, true);
            if (isset($json['success']) && $json['success'] && isset($json['data']) && is_array($json['data'])) {
                $data = $json['data'];
                echo '<h3>Datos del RUC</h3>';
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
                echo '<strong>Respuesta JSON:</strong><br>';
                echo '<pre>' . htmlspecialchars($response) . '</pre>';
            }
        }
        echo '</div>';
    }
    ?>
</body>
</html>
