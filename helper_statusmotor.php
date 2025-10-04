<?php
function getStatusMotor($suhu, $getaran, $arus)
{
    $lvlSuhu    = ($suhu     <= 40) ? 1 : (($suhu     <= 75) ? 2 : (($suhu     <= 80) ? 3 : 4));
    $lvlGetaran = ($getaran  <= 1.8) ? 1 : (($getaran <= 2.8) ? 2 : (($getaran <= 7.1) ? 3 : 4));
    $lvlArus    = ($arus     <= 2.36) ? 1 : (($arus   <= 3.54) ? 2 : (($arus   <= 4.72) ? 3 : 4));

    $maxLevel = max($lvlSuhu, $lvlGetaran, $lvlArus);

    switch ($maxLevel) {
        case 1:  return "Baik";
        case 2:  return "Waspada";
        case 3:  return "Bahaya";
        case 4:  return "Kritis";
        default: return "Tidak Diketahui";
    }
}
?>
