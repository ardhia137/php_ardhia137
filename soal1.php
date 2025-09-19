<?php
if (!isset($_POST['step'])) {
?>
    <form method="post">
        <label>Inputkan Jumlah Baris: </label>
        <input type="number" name="rows" required> 
        <br><br>
        <label>Inputkan Jumlah Kolom: </label>
        <input type="number" name="cols" required>
        <br><br>
        <input type="hidden" name="step" value="1">
        <button type="submit">SUBMIT</button>
    </form>
<?php
} elseif ($_POST['step'] == 1) {
    $rows = intval($_POST['rows']);
    $cols = intval($_POST['cols']);
?>
    <form method="post">
        <?php for ($i = 1; $i <= $rows; $i++): ?>
            <?php for ($j = 1; $j <= $cols; $j++): ?>
                <?= $i . "." . $j ?>:
                <input type="text" name="cell[<?= $i ?>][<?= $j ?>]"> 
            <?php endfor; ?>
            <br>
        <?php endfor; ?>
        <input type="hidden" name="rows" value="<?= $rows ?>">
        <input type="hidden" name="cols" value="<?= $cols ?>">
        <input type="hidden" name="step" value="2">
        <button type="submit">SUBMIT</button>
    </form>
<?php
} elseif ($_POST['step'] == 2) {
    $rows = intval($_POST['rows']);
    $cols = intval($_POST['cols']);
    $cells = $_POST['cell'];
    echo "<h3>Hasil Input:</h3>";
    echo "<pre>";
    for ($i = 1; $i <= $rows; $i++) {
        for ($j = 1; $j <= $cols; $j++) {
            echo $i . "." . $j . " : " . htmlspecialchars($cells[$i][$j]) . "\n";
        }
    }
    echo "</pre>";
}
?>
