<?php
if (isset($_SESSION["mensaje"])) {
    $clase_mensaje = "mensaje";

    if (isset($_SESSION["tipo_mensaje"]) && $_SESSION["tipo_mensaje"] == "error") {
        $clase_mensaje .= " error";
    }
    ?>
    <div class="<?php echo $clase_mensaje; ?>">
        <?php echo htmlspecialchars($_SESSION["mensaje"], ENT_QUOTES, "UTF-8"); ?>
    </div>
    <?php
    unset($_SESSION["mensaje"]);
    unset($_SESSION["tipo_mensaje"]);
}
?>
