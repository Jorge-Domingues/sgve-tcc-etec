<?php
include('../Config/DB_CONFIG.php');

if (isset($_GET['id'])) {
    $sensorID = (int)$_GET['id'];

    // O banco define ON DELETE SET NULL na FK, então o histórico é preservado
    // com sensor_id = NULL ao excluir o sensor
    $stmt = $con->prepare("DELETE FROM sensores WHERE idSensores = ?");
    $stmt->bind_param("i", $sensorID);

    if ($stmt->execute()) {
        header("Location: ../Views/telaConfig.php?msg=deletadoOk");
    } else {
        echo "Erro ao excluir sensor: " . $con->error;
    }
} else {
    header("Location: ../Views/telaConfig.php");
}
?>
